@extends('admin.partials.layout')
@section('title', 'Carrousel Hero')
@section('page-title', 'Carrousel de la page d\'accueil')

@section('content')

@php
    $links = \App\Models\HeroSlide::LINKS;
    $onSite = $slides->filter(fn ($s) => $s->is_active && $s->showsOnHome())->values();
@endphp

<style>
    .hs-row td { vertical-align:middle; }
    .hs-row.is-dragging { opacity:.45; }
    .hs-row.is-off { opacity:.6; }
    .hs-handle { cursor:grab; font-size:18px; color:var(--muted); text-align:center; user-select:none; }
    .hs-thumb { width:132px; height:74px; border-radius:6px; overflow:hidden; border:1px solid var(--line); background:#1a0505 center/cover no-repeat; position:relative; }
    .hs-thumb span { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; color:#fff; font:600 11px Inter,sans-serif; background:rgba(26,5,5,.6); }
    .hs-lines { font:800 15px/1.15 'Hanken Grotesk',Inter,sans-serif; color:var(--green); letter-spacing:-.01em; }
    .hs-meta { font:12px Inter,sans-serif; color:var(--muted); margin-top:4px; }
    .hs-pos { display:inline-flex; align-items:center; justify-content:center; width:30px; height:30px; border-radius:50%; background:var(--sand); font:600 13px Inter,sans-serif; color:var(--green); }
    .hs-prev { position:relative; aspect-ratio:21/8; border-radius:10px; overflow:hidden; background:#1a0505; }
    .hs-prev-slide { position:absolute; inset:0; background:center/cover no-repeat; opacity:0; transition:opacity .9s; }
    .hs-prev-slide.is-on { opacity:1; }
    .hs-prev-slide::after { content:''; position:absolute; inset:0; background:linear-gradient(180deg, rgba(18,4,4,.35), rgba(18,4,4,.05) 45%, rgba(18,4,4,.55)); }
    .hs-prev-title { position:absolute; left:0; right:0; top:8%; padding:0 6%; z-index:1; text-align:center; color:#fff; font:800 clamp(20px,3.2vw,44px)/.98 'Hanken Grotesk',Inter,sans-serif; letter-spacing:-.035em; text-shadow:0 2px 14px rgba(18,4,4,.4); }
    .hs-prev-title span { display:inline-block; padding:0 .05em; }
    .hs-prev-card { position:absolute; right:3%; bottom:7%; z-index:1; max-width:46%; padding:8px 12px; border-radius:10px; background:rgba(58,12,12,.72); border:1px solid rgba(255,194,71,.45); color:#fff; font:500 12px/1.35 Inter,sans-serif; }
    .hs-prev-card b { color:#ffc247; }
    .hs-dots { position:absolute; left:50%; bottom:10px; transform:translateX(-50%); display:flex; gap:6px; z-index:2; }
    .hs-dots button { width:8px; height:8px; border-radius:50%; border:0; padding:0; background:rgba(255,255,255,.45); cursor:pointer; }
    .hs-dots button.is-on { background:#ffc247; }
</style>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <div>
            <h2>Diaporama de la page d'accueil</h2>
            <span class="card-header-sub">{{ $slides->count() }} slide(s) · {{ $onSite->count() }} affichée(s) sur le site</span>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost">Voir l'accueil ↗</a>
            <a href="{{ route('admin.hero.create') }}" class="btn btn-primary">+ Ajouter une slide</a>
        </div>
    </div>
    <div style="padding:14px 20px; background:#faf8f4; font:13px/1.5 Inter,sans-serif; color:var(--muted);">
        Les slides <strong>visibles</strong> s'affichent sur l'accueil dans l'ordre ci-dessous. Glissez une ligne par la poignée ⠿ pour changer l'ordre : il est enregistré tout de suite.
        @if($onSite->isEmpty())
        <br><strong style="color:#991b1b;">Aucune slide n'est visible : l'accueil affiche les 4 slides de secours intégrées au site.</strong>
        @endif
    </div>
</div>

{{-- Preview --}}
@if($onSite->isNotEmpty())
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <h2>Aperçu</h2>
        <span class="card-header-sub">Ce que voient les visiteurs (version française)</span>
    </div>
    <div class="card-body">
        <div class="hs-prev" id="hs-prev">
            @foreach($onSite as $i => $s)
            <div class="hs-prev-slide {{ $i === 0 ? 'is-on' : '' }}" style="background-image:url('{{ $s->display_url }}')">
                @if($s->linesFor(false))
                <div class="hs-prev-title">@foreach($s->linesFor(false) as $line)<span>{{ $line }}</span> @endforeach</div>
                @endif
                @if($s->copyFor(false))
                <div class="hs-prev-card">{{ $s->copyFor(false) }} @if($s->link)<b>→</b>@endif</div>
                @endif
            </div>
            @endforeach
            @if($onSite->count() > 1)
            <div class="hs-dots">
                @foreach($onSite as $i => $s)<button type="button" class="{{ $i === 0 ? 'is-on' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>@endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2>Slides</h2>
        <span id="hs-save" style="font:500 12px Inter,sans-serif; color:var(--muted);"></span>
    </div>
    @if($slides->isEmpty())
    <div class="card-body" style="text-align:center; color:var(--muted);">
        Aucune slide pour le moment. <a href="{{ route('admin.hero.create') }}">Ajouter la première</a>.
    </div>
    @else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th style="width:60px;">Ordre</th>
                    <th style="width:150px;">Photo</th>
                    <th>Grand titre · carte · lien</th>
                    <th style="width:150px;">Statut</th>
                    <th style="width:170px;">Actions</th>
                </tr>
            </thead>
            <tbody id="hs-rows">
                @foreach($slides as $s)
                @php
                    $shows = $s->showsOnHome();
                    $lines = $s->linesFor(false);
                    $linkLabel = $s->link ? ($links[$s->link][0] ?? $s->link) : null;
                @endphp
                <tr class="hs-row {{ ($s->is_active && $shows) ? '' : 'is-off' }}" data-id="{{ $s->id }}">
                    <td class="hs-handle" draggable="true" title="Glisser pour réordonner">⠿</td>
                    <td><span class="hs-pos">{{ $loop->iteration }}</span></td>
                    <td>
                        <div class="hs-thumb" style="{{ $shows ? "background-image:url('".e($s->display_url)."')" : '' }}">
                            @if($s->video_src)<span>🎬 Vidéo</span>@elseif(!$shows)<span>{{ $s->needsPoster() ? '🎬 Sans affiche' : 'Photo introuvable' }}</span>@endif
                        </div>
                    </td>
                    <td>
                        <div class="hs-lines">{{ $lines ? implode(' ', $lines) : '—' }}</div>
                        <div class="hs-meta">
                            {{ $s->copyFor(false) ?: 'Pas de carte' }}
                            @if($linkLabel) · <strong>→ {{ $linkLabel }}</strong>@endif
                        </div>
                        @if($s->title)<div class="hs-meta" style="font-style:italic;">{{ $s->title }}</div>@endif
                        @if(!$s->lines_en && !$s->copy_en && ($s->lines_fr || $s->copy_fr))
                        <div class="hs-meta" style="color:#854d0e;">Pas de texte anglais : le site anglais reprend le français.</div>
                        @endif
                    </td>
                    <td>
                        @if(!$shows)
                        <span class="badge badge-gray" title="Chaque slide a besoin d'une photo">Non affichée</span>
                        <div class="hs-meta">{{ $s->needsPoster() ? 'Vidéo : ajoutez une photo d’affiche' : 'Photo manquante' }}</div>
                        @else
                        <form method="POST" action="{{ route('admin.hero.toggle', $s) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="badge {{ $s->is_active ? 'badge-green' : 'badge-gray' }}" style="border:none; cursor:pointer; padding:5px 12px;"
                                    title="{{ $s->is_active ? 'Cliquer pour masquer' : 'Cliquer pour afficher' }}">
                                {{ $s->is_active ? '● Visible' : '○ Masquée' }}
                            </button>
                        </form>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('admin.hero.edit', $s) }}" class="btn btn-ghost btn-sm">Modifier</a>
                            <form method="POST" action="{{ route('admin.hero.destroy', $s) }}"
                                  onsubmit="return confirm('Supprimer définitivement cette slide et sa photo ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" aria-label="Supprimer">✕</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<script>
(function () {
    // Preview: cycles like the home page
    var slides = document.querySelectorAll('.hs-prev-slide');
    var dots = document.querySelectorAll('.hs-dots button');
    var cur = 0, timer;
    function show(i) {
        cur = i;
        slides.forEach(function (s, k) { s.classList.toggle('is-on', k === i); });
        dots.forEach(function (d, k) { d.classList.toggle('is-on', k === i); });
    }
    function play() { clearInterval(timer); timer = setInterval(function () { show((cur + 1) % slides.length); }, 4000); }
    dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); play(); }); });
    if (slides.length > 1) play();

    // Drag the handle to reorder; the order is saved at once
    var tbody = document.getElementById('hs-rows');
    if (!tbody) return;
    var saveEl = document.getElementById('hs-save');
    var dragged = null, before = '';

    function ids() { return Array.prototype.map.call(tbody.querySelectorAll('tr'), function (tr) { return tr.dataset.id; }).join(','); }

    tbody.addEventListener('dragstart', function (e) {
        dragged = e.target.closest('tr');
        before = ids();
        dragged.classList.add('is-dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setDragImage(dragged, 20, 20);
    });
    tbody.addEventListener('dragover', function (e) {
        if (!dragged) return;
        e.preventDefault();
        var target = e.target.closest('tr');
        if (!target || target === dragged) return;
        var r = target.getBoundingClientRect();
        tbody.insertBefore(dragged, e.clientY < r.top + r.height / 2 ? target : target.nextSibling);
    });
    tbody.addEventListener('dragend', function () {
        if (!dragged) return;
        dragged.classList.remove('is-dragging');
        dragged = null;
        if (ids() !== before) save();
    });

    function save() {
        var order = [];
        tbody.querySelectorAll('tr').forEach(function (tr, i) {
            order.push({ id: parseInt(tr.dataset.id, 10), order: i });
            tr.querySelector('.hs-pos').textContent = i + 1;
        });
        saveEl.textContent = 'Enregistrement…';
        saveEl.style.color = 'var(--muted)';
        fetch(@json(route('admin.hero.reorder')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
            body: JSON.stringify({ order: order })
        }).then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
          .then(function () { saveEl.textContent = '✓ Ordre enregistré — rechargez pour mettre l\'aperçu à jour'; saveEl.style.color = '#166534'; })
          .catch(function () { saveEl.textContent = 'L\'ordre n\'a pas pu être enregistré. Rechargez la page et réessayez.'; saveEl.style.color = '#991b1b'; });
    }
})();
</script>

@endsection
