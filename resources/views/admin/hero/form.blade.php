@extends('admin.partials.layout')
@section('title', $slide->exists ? 'Modifier la slide' : 'Nouvelle slide')
@section('page-title', $slide->exists ? 'Modifier la slide du carrousel' : 'Ajouter une slide au carrousel')

@section('content')

@php
    $links = \App\Models\HeroSlide::LINKS;
    $savedLink = old('link_choice') !== null ? null : $slide->link;
    $linkChoice = old('link_choice', $savedLink === null ? '' : (isset($links[$savedLink]) ? $savedLink : 'custom'));
    $linkCustom = old('link_custom', ($savedLink && !isset($links[$savedLink])) ? $savedLink : '');
    $hasPhoto = $slide->exists && $slide->showsOnHome();
    $photoUrl = $hasPhoto ? $slide->display_url : '';
@endphp

<style>
    .hs-grid { display:grid; grid-template-columns:minmax(0,1fr) 420px; gap:20px; align-items:start; }
    @media (max-width:1100px) { .hs-grid { grid-template-columns:1fr; } .hs-side { position:static !important; } }
    .hs-langs { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    @media (max-width:700px) { .hs-langs { grid-template-columns:1fr; } }
    .hs-lang { font:700 10px Inter,sans-serif; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:6px; display:block; }
    .hs-count { float:right; font:500 11px Inter,sans-serif; color:var(--muted); }
    .hs-drop { border:2px dashed var(--line); border-radius:10px; padding:22px; text-align:center; cursor:pointer; transition:border-color .2s, background .2s; }
    .hs-drop:hover, .hs-drop.is-over { border-color:var(--gold); background:var(--sand); }
    .hs-drop strong { display:block; font:600 14px Inter,sans-serif; color:var(--green); }
    .hs-drop span { display:block; font:12px Inter,sans-serif; color:var(--muted); margin-top:4px; }
    /* Live preview: same layout as the home page hero */
    .hs-prev { position:relative; aspect-ratio:16/10; border-radius:10px; overflow:hidden; background:#1a0505 center/cover no-repeat; }
    .hs-prev::after { content:''; position:absolute; inset:0; background:linear-gradient(180deg, rgba(18,4,4,.35), rgba(18,4,4,.05) 45%, rgba(18,4,4,.55)); }
    .hs-prev-empty { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,.45); font:13px Inter,sans-serif; z-index:1; }
    .hs-prev-title { position:absolute; left:0; right:0; top:7%; padding:0 6%; z-index:1; text-align:center; color:#fff; font:800 26px/0.98 'Hanken Grotesk',Inter,sans-serif; letter-spacing:-.035em; text-shadow:0 2px 14px rgba(18,4,4,.4); }
    .hs-prev-title span { display:inline-block; padding:0 .05em; }
    .hs-prev-card { position:absolute; right:4%; bottom:5%; z-index:1; max-width:62%; display:flex; align-items:center; gap:8px; padding:7px 10px 7px 7px; border-radius:10px; background:rgba(58,12,12,.72); border:1px solid rgba(255,194,71,.45); color:#fff; font:500 10.5px/1.35 Inter,sans-serif; }
    .hs-prev-card i { flex:none; width:26px; height:26px; border-radius:50%; background:#3a0c0c center/cover; border:1px solid rgba(255,194,71,.6); }
    .hs-prev-card b { color:#ffc247; font-weight:600; }
    .hs-prev-tabs { display:flex; gap:6px; }
    .hs-prev-tabs button { border:1px solid var(--line); background:#fff; border-radius:6px; padding:4px 10px; font:600 11px Inter,sans-serif; color:var(--muted); cursor:pointer; }
    .hs-prev-tabs button.is-on { background:var(--green); border-color:var(--green); color:#fff; }
</style>

@if($slide->exists && $slide->needsPoster())
<div class="alert alert-error" style="margin-bottom:16px;">
    Cette vidéo n'a pas encore de photo d'affiche, elle n'apparaît donc pas sur le site.
    Choisissez une photo ci-dessous : la vidéo sera conservée et jouée par-dessus.
</div>
@endif

<form method="POST"
      action="{{ $slide->exists ? route('admin.hero.update', $slide) : route('admin.hero.store') }}"
      enctype="multipart/form-data" id="hero-form">
    @csrf
    @if($slide->exists) @method('PUT') @endif

    <div class="hs-grid">
        <div>
            {{-- Photo --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header">
                    <h2>Photo{{ $slide->video_src ? ' (affiche de la vidéo)' : '' }}</h2>
                    <a href="{{ route('admin.hero.index') }}" class="btn btn-ghost btn-sm">← Retour à la liste</a>
                </div>
                <div class="card-body">
                    <div class="hs-drop" id="hs-drop" role="button" tabindex="0" aria-controls="image-input">
                        <strong id="hs-drop-title">{{ $hasPhoto ? 'Remplacer la photo' : 'Choisir une photo' }}</strong>
                        <span id="hs-drop-info">Cliquez ou glissez une image ici · JPG, PNG ou WebP · 15 Mo max · idéalement 1920 × 1080 px ou plus, en paysage</span>
                    </div>
                    <input type="file" id="image-input" name="image" accept="image/jpeg,image/png,image/webp" style="display:none;">
                    <span class="form-hint" style="display:block; margin-top:8px;">La photo est automatiquement allégée (WebP) pour que la page d'accueil se charge vite.</span>
                    @error('image')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Video (optional) --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><h2>Vidéo <span style="font-weight:400;color:var(--muted);font-size:13px;">(facultatif)</span></h2></div>
                <div class="card-body">
                    @if($slide->video_src)
                    <video src="{{ $slide->video_src }}" muted loop playsinline autoplay preload="metadata"
                           style="width:100%;max-width:420px;border-radius:8px;display:block;margin-bottom:10px;background:#1a0505;"></video>
                    <label style="display:flex;align-items:center;gap:8px;text-transform:none;font-size:14px;font-weight:500;color:var(--ink);margin-bottom:12px;">
                        <input type="checkbox" name="remove_video" value="1" @checked(old('remove_video'))> Retirer la vidéo (seule la photo sera affichée)
                    </label>
                    @endif
                    <input type="file" name="video" accept="video/mp4,video/webm">
                    <span class="form-hint" style="display:block;margin-top:8px;">
                        MP4 ou WebM, 80 Mo maximum, idéalement moins de 10 Mo et de 30 secondes, en paysage 1920 × 1080.
                        La vidéo est jouée sans le son, en boucle ; la slide reste affichée le temps de la vidéo.
                        La photo ci-dessus sert d'affiche pendant le chargement et pour les visiteurs en mode économie de données.
                    </span>
                    @error('video')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Texts --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><h2>Textes affichés sur la slide</h2></div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Grand titre</label>
                        <span class="form-hint" style="display:block; margin-bottom:8px;">Affiché en haut, au centre, en très grand. Une ligne du titre par ligne. Laissez vide pour n'afficher que la photo.</span>
                        <div class="hs-langs">
                            <div>
                                <span class="hs-lang">Français <span class="hs-count" data-count-for="lines_fr"></span></span>
                                <textarea id="lines_fr" name="lines_fr" rows="2" maxlength="160" data-preview
                                          placeholder="Riverstone&#10;Karma">{{ old('lines_fr', $slide->lines_fr) }}</textarea>
                                @error('lines_fr')<div class="form-error">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <span class="hs-lang">English <span class="hs-count" data-count-for="lines_en"></span></span>
                                <textarea id="lines_en" name="lines_en" rows="2" maxlength="160" data-preview
                                          placeholder="Vide = titre français">{{ old('lines_en', $slide->lines_en) }}</textarea>
                                @error('lines_en')<div class="form-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:18px;">
                        <label>Texte de la carte</label>
                        <span class="form-hint" style="display:block; margin-bottom:8px;">Petite carte en bas à droite. Une phrase courte. Laissez vide pour ne pas afficher de carte.</span>
                        <div class="hs-langs">
                            <div>
                                <span class="hs-lang">Français <span class="hs-count" data-count-for="copy_fr"></span></span>
                                <input id="copy_fr" type="text" name="copy_fr" maxlength="200" data-preview
                                       value="{{ old('copy_fr', $slide->copy_fr) }}" placeholder="Une mine en exploitation : Riverstone Karma">
                                @error('copy_fr')<div class="form-error">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <span class="hs-lang">English <span class="hs-count" data-count-for="copy_en"></span></span>
                                <input id="copy_en" type="text" name="copy_en" maxlength="200" data-preview
                                       value="{{ old('copy_en', $slide->copy_en) }}" placeholder="Vide = texte français">
                                @error('copy_en')<div class="form-error">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-grid" style="margin-top:18px;">
                        <div class="form-group">
                            <label for="link_choice">La carte mène vers</label>
                            <select id="link_choice" name="link_choice" data-preview>
                                <option value="" @selected($linkChoice === '')>Aucun lien</option>
                                @foreach($links as $key => $info)
                                <option value="{{ $key }}" @selected($linkChoice === $key)>{{ $info[0] }}</option>
                                @endforeach
                                <option value="custom" @selected($linkChoice === 'custom')>Autre adresse…</option>
                            </select>
                            <span class="form-hint">La page s'ouvre dans la langue du visiteur.</span>
                            @error('link_choice')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group" id="link-custom-wrap" style="{{ $linkChoice === 'custom' ? '' : 'display:none;' }}">
                            <label for="link_custom">Adresse</label>
                            <input id="link_custom" type="text" name="link_custom" maxlength="255"
                                   value="{{ $linkCustom }}" placeholder="/actualites/mon-article ou https://…">
                            @error('link_custom')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Settings --}}
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><h2>Réglages</h2></div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="title">Nom interne <span style="font-weight:400; text-transform:none; letter-spacing:0;">(optionnel)</span></label>
                            <input id="title" type="text" name="title" maxlength="160"
                                   value="{{ old('title', $slide->title) }}" placeholder="Ex : JMS 2026 – basket">
                            <span class="form-hint">Sert seulement à reconnaître la slide dans l'admin.</span>
                        </div>
                        <div class="form-group" style="align-self:center;">
                            <div class="toggle-wrap">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" id="is_active" name="is_active" value="1"
                                       {{ old('is_active', $slide->is_active ?? true) ? 'checked' : '' }}>
                                <label for="is_active" style="text-transform:none; letter-spacing:0; font-size:14px; font-weight:500; color:var(--ink);">
                                    Visible sur le site
                                </label>
                            </div>
                        </div>
                        <div class="form-group full">
                            <div class="toggle-wrap">
                                <input type="hidden" name="show_whole" value="0">
                                <input type="checkbox" id="show_whole" name="show_whole" value="1"
                                       {{ old('show_whole', $slide->show_whole) ? 'checked' : '' }}>
                                <label for="show_whole" style="text-transform:none; letter-spacing:0; font-size:14px; font-weight:500; color:var(--ink);">
                                    Visuel avec texte intégré (affiche, carte de vœux…)
                                </label>
                            </div>
                            <span class="form-hint">Sur téléphone, l'image est alors montrée en entier, sur un fond flou, au lieu d'être recadrée : le texte du visuel reste lisible.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">{{ $slide->exists ? 'Enregistrer' : 'Ajouter au carrousel' }}</button>
                    <a href="{{ route('admin.hero.index') }}" class="btn btn-ghost">Annuler</a>
                    @if($slide->exists)
                    <button type="submit" form="hero-delete" class="btn btn-danger" style="margin-left:auto;">Supprimer la slide</button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Live preview --}}
        <div class="hs-side" style="position:sticky; top:76px;">
            <div class="card">
                <div class="card-header">
                    <h2>Aperçu</h2>
                    <div class="hs-prev-tabs" role="group" aria-label="Langue de l'aperçu">
                        <button type="button" class="is-on" data-lang="fr">FR</button>
                        <button type="button" data-lang="en">EN</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="hs-prev" id="hs-prev" style="{{ $photoUrl ? "background-image:url('".e($photoUrl)."')" : '' }}">
                        <div class="hs-prev-empty" id="hs-prev-empty" style="{{ $photoUrl ? 'display:none;' : '' }}">Choisissez une photo</div>
                        <div class="hs-prev-title" id="hs-prev-title"></div>
                        <div class="hs-prev-card" id="hs-prev-card" style="display:none;"><i id="hs-prev-thumb"></i><span><span id="hs-prev-copy"></span> <b id="hs-prev-arrow">→</b></span></div>
                    </div>
                    <p class="form-hint" style="margin-top:10px;">Rendu proche de la page d'accueil sur ordinateur. Sur téléphone, le titre passe sur plus de lignes.</p>
                </div>
            </div>
        </div>
    </div>
</form>

@if($slide->exists)
<form id="hero-delete" method="POST" action="{{ route('admin.hero.destroy', $slide) }}"
      onsubmit="return confirm('Supprimer définitivement cette slide et sa photo ?')">
    @csrf @method('DELETE')
</form>
@endif

<script>
(function () {
    var input = document.getElementById('image-input');
    var drop = document.getElementById('hs-drop');
    var prev = document.getElementById('hs-prev');
    var photo = @json($photoUrl);
    var lang = 'fr';

    function val(id) { return (document.getElementById(id).value || '').trim(); }

    function setPhoto(url) {
        photo = url;
        prev.style.backgroundImage = url ? 'url("' + url + '")' : '';
        document.getElementById('hs-prev-empty').style.display = url ? 'none' : '';
        render();
    }

    function render() {
        var lines = (lang === 'en' && val('lines_en')) ? val('lines_en') : val('lines_fr');
        var copy = (lang === 'en' && val('copy_en')) ? val('copy_en') : val('copy_fr');
        var title = document.getElementById('hs-prev-title');
        title.textContent = '';
        lines.split(/\n/).map(function (l) { return l.trim(); }).filter(Boolean).forEach(function (l) {
            var s = document.createElement('span'); s.textContent = l; title.appendChild(s); title.appendChild(document.createTextNode(' '));
        });
        var card = document.getElementById('hs-prev-card');
        card.style.display = copy ? '' : 'none';
        document.getElementById('hs-prev-copy').textContent = copy;
        document.getElementById('hs-prev-thumb').style.backgroundImage = photo ? 'url("' + photo + '")' : '';
        document.getElementById('hs-prev-arrow').style.display = val('link_choice') ? '' : 'none';
        document.getElementById('link-custom-wrap').style.display = val('link_choice') === 'custom' ? '' : 'none';
        document.querySelectorAll('[data-count-for]').forEach(function (el) {
            var f = document.getElementById(el.dataset.countFor);
            el.textContent = f.value.length + ' / ' + f.maxLength;
        });
    }

    function pick(file) {
        if (!file) return;
        if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
            alert('Choisissez une image JPG, PNG ou WebP.');
            input.value = '';
            return;
        }
        if (file.size > 15 * 1024 * 1024) {
            alert('Cette image fait ' + (file.size / 1048576).toFixed(1) + ' Mo : la limite est 15 Mo.');
            input.value = '';
            return;
        }
        document.getElementById('hs-drop-title').textContent = '✓ ' + file.name;
        document.getElementById('hs-drop-info').textContent = (file.size / 1048576).toFixed(1) + ' Mo · cliquez pour en choisir une autre';
        setPhoto(URL.createObjectURL(file));
    }

    input.addEventListener('change', function () { pick(input.files[0]); });
    drop.addEventListener('click', function () { input.click(); });
    drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
    drop.addEventListener('dragover', function (e) { e.preventDefault(); drop.classList.add('is-over'); });
    drop.addEventListener('dragleave', function () { drop.classList.remove('is-over'); });
    drop.addEventListener('drop', function (e) {
        e.preventDefault(); drop.classList.remove('is-over');
        if (!e.dataTransfer.files.length) return;
        var dt = new DataTransfer(); dt.items.add(e.dataTransfer.files[0]); input.files = dt.files;
        pick(input.files[0]);
    });

    document.querySelectorAll('[data-preview]').forEach(function (el) {
        el.addEventListener('input', render);
        el.addEventListener('change', render);
    });
    document.querySelectorAll('.hs-prev-tabs button').forEach(function (b) {
        b.addEventListener('click', function () {
            lang = b.dataset.lang;
            document.querySelectorAll('.hs-prev-tabs button').forEach(function (o) { o.classList.toggle('is-on', o === b); });
            render();
        });
    });

    render();
})();
</script>

@endsection
