@extends('admin.partials.layout')
@section('title', 'Upload Multiple d\'Images')
@section('page-title', 'Upload Multiple')

@section('content')
<style>
    .upload-zone {
        border: 3px dashed var(--line);
        border-radius: 12px;
        padding: 60px 40px;
        text-align: center;
        background: var(--sand);
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }
    .upload-zone:hover,
    .upload-zone.drag-over {
        border-color: var(--gold);
        background: rgba(255, 194, 71, 0.1);
    }
    .upload-zone.drag-over {
        transform: scale(1.02);
    }
    .upload-icon {
        font-size: 64px;
        margin-bottom: 16px;
        opacity: 0.6;
    }
    .upload-text {
        font-size: 18px;
        font-weight: 600;
        color: var(--green);
        margin-bottom: 8px;
    }
    .upload-hint {
        font-size: 13px;
        color: var(--muted);
    }
    .preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
        margin-top: 32px;
    }
    .preview-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        background: white;
        border: 2px solid var(--line);
    }
    .preview-img {
        width: 100%;
        aspect-ratio: 1;
        object-fit: cover;
        display: block;
    }
    .preview-remove {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(215, 47, 47, 0.95);
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s;
    }
    .preview-remove:hover {
        transform: scale(1.1);
        background: var(--red);
    }
    .preview-name {
        padding: 8px;
        font-size: 11px;
        color: var(--muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        background: var(--light);
    }
    .upload-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: white;
        border-radius: 8px;
        border: 1px solid var(--line);
        margin-top: 24px;
    }
    .summary-stat {
        font-size: 14px;
        color: var(--muted);
    }
    .summary-stat strong {
        font-size: 24px;
        color: var(--green);
        display: block;
        margin-bottom: 4px;
    }
    .progress-bar {
        width: 100%;
        height: 4px;
        background: var(--line);
        border-radius: 2px;
        overflow: hidden;
        margin-top: 16px;
        display: none;
    }
    .progress-fill {
        height: 100%;
        background: var(--gold);
        width: 0%;
        transition: width 0.3s ease;
    }
    .upload-zone.uploading {
        pointer-events: none;
        opacity: 0.6;
    }
</style>

<form method="POST" action="{{ route('admin.media.bulk.store') }}" enctype="multipart/form-data" id="bulk-upload-form" data-no-upload-progress>
    @csrf
    
    <div class="card">
        <div class="card-header">
            <h2>Upload Multiple d'Images</h2>
            <a href="{{ route('admin.media.index') }}" class="btn btn-ghost btn-sm">← Retour</a>
        </div>
        
        <div class="card-body">
            <!-- Upload Zone -->
            <div class="upload-zone" id="upload-zone">
                <input type="file" 
                       name="files[]" 
                       id="file-input" 
                       multiple 
                       accept="image/jpeg,image/jpg,image/png,image/webp"
                       style="display: none;">
                
                <div class="upload-icon">📸</div>
                <div class="upload-text">Glissez vos images ici</div>
                <div class="upload-hint">ou cliquez pour sélectionner (JPG, PNG, WebP • Max 10 Mo par image • Jusqu’à 250 images, envoyées par lots de 10)</div>
            </div>

            <!-- Preview Grid -->
            <div class="preview-grid" id="preview-grid" style="display: none;"></div>

            <!-- Upload Summary -->
            <div class="upload-summary" id="upload-summary" style="display: none;">
                <div class="summary-stat">
                    <strong id="file-count">0</strong>
                    Images sélectionnées
                </div>
                <div class="summary-stat">
                    <strong id="total-size">0 MB</strong>
                    Taille totale
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-bar" id="progress-bar">
                <div class="progress-fill" id="progress-fill"></div>
            </div>
            <p id="upload-status" role="status" aria-live="polite" style="margin:10px 0 0;font-size:14px;color:var(--muted);"></p>
            <div id="upload-report" class="alert alert-error" style="display:none;margin-top:12px;"></div>

            <!-- Options -->
            <div class="form-grid" style="margin-top: 32px;">
                <div class="form-group">
                    <label>Emplacement *</label>
                    <select name="placement" required>
                        <option value="gallery">Médiathèque</option>
                        <option value="homepage_slideshow">Diaporama de l'accueil</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Album (optionnel)</label>
                    @if($albums->isNotEmpty())
                    <select name="album_id">
                        <option value="">Aucun album</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}">{{ $album->title }}</option>
                        @endforeach
                    </select>
                    @else
                    <p style="padding:12px;background:var(--sand);border-radius:6px;font-size:13px;color:var(--muted);">
                        ℹ️ Aucun album créé. <a href="{{ route('admin.albums.create') }}" style="color:var(--green);text-decoration:underline;">Créer un album</a>
                    </p>
                    @endif
                </div>

                <div class="form-group">
                    <div class="toggle-wrap">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" id="is_published" name="is_published" value="1" checked>
                        <label for="is_published" style="text-transform:none;font-size:14px;font-weight:500;color:var(--ink);">
                            Publier les images sur le site
                        </label>
                    </div>
                </div>

                <div class="form-actions full">
                    <button type="submit" class="btn btn-primary" id="submit-btn" disabled>
                        ⬆️ <span id="btn-label">Uploader</span> <span id="btn-count"></span>
                    </button>
                    <a href="{{ route('admin.media.index') }}" class="btn btn-ghost">Annuler</a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// Images are sent in batches of BATCH_SIZE, one request after the other, so hundreds
// of images stay under the server's per-request limits and one refused image never
// blocks the rest. The server answers each batch in JSON (AdminMediaController@storeBulk).
(function() {
    'use strict';

    const MAX_FILES = 250;
    const BATCH_SIZE = 10;
    const MAX_BYTES = 10 * 1024 * 1024;
    const TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

    const uploadZone = document.getElementById('upload-zone');
    const fileInput = document.getElementById('file-input');
    const previewGrid = document.getElementById('preview-grid');
    const uploadSummary = document.getElementById('upload-summary');
    const fileCountEl = document.getElementById('file-count');
    const totalSizeEl = document.getElementById('total-size');
    const submitBtn = document.getElementById('submit-btn');
    const btnCount = document.getElementById('btn-count');
    const btnLabel = document.getElementById('btn-label');
    const form = document.getElementById('bulk-upload-form');
    const progressBar = document.getElementById('progress-bar');
    const progressFill = document.getElementById('progress-fill');
    const statusEl = document.getElementById('upload-status');
    const reportEl = document.getElementById('upload-report');

    let selectedFiles = [];
    let busy = false;

    uploadZone.addEventListener('click', () => { if (!busy) fileInput.click(); });
    fileInput.addEventListener('change', (e) => {
        handleFiles(Array.from(e.target.files));
        fileInput.value = '';
    });
    uploadZone.addEventListener('dragover', (e) => { e.preventDefault(); uploadZone.classList.add('drag-over'); });
    uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('drag-over'));
    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('drag-over');
        if (!busy) handleFiles(Array.from(e.dataTransfer.files));
    });

    function handleFiles(files) {
        if (!files.length) return;
        const refused = [];
        files.forEach(file => {
            if (selectedFiles.length >= MAX_FILES) { refused.push(`${file.name} : limite de ${MAX_FILES} images atteinte`); return; }
            if (!TYPES.includes(file.type)) { refused.push(`${file.name} : format non supporté (JPG, PNG ou WebP)`); return; }
            if (file.size > MAX_BYTES) { refused.push(`${file.name} : plus de 10 Mo`); return; }
            if (selectedFiles.some(f => f.name === file.name && f.size === file.size)) return;
            selectedFiles.push(file);
            addPreview(file);
        });
        if (refused.length) {
            alert('Images ignorées :\n' + refused.slice(0, 15).join('\n') + (refused.length > 15 ? `\n… et ${refused.length - 15} autre(s)` : ''));
        }
        refresh();
    }

    // Object URLs instead of base64 copies: hundreds of photos stay light in memory
    function addPreview(file) {
        const div = document.createElement('div');
        div.className = 'preview-item';
        const img = document.createElement('img');
        img.className = 'preview-img';
        img.alt = file.name;
        img.loading = 'lazy';
        img.src = URL.createObjectURL(file);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'preview-remove';
        remove.textContent = '×';
        remove.setAttribute('aria-label', 'Retirer ' + file.name);
        remove.addEventListener('click', (e) => { e.stopPropagation(); if (!busy) removeFile(file); });
        const name = document.createElement('div');
        name.className = 'preview-name';
        name.title = file.name;
        name.textContent = file.name;
        div.append(img, remove, name);
        file._preview = div;
        previewGrid.appendChild(div);
        previewGrid.style.display = 'grid';
    }

    function removeFile(file) {
        selectedFiles = selectedFiles.filter(f => f !== file);
        if (file._preview) {
            URL.revokeObjectURL(file._preview.querySelector('img').src);
            file._preview.remove();
        }
        refresh();
    }

    function refresh() {
        const total = selectedFiles.reduce((sum, f) => sum + f.size, 0);
        fileCountEl.textContent = selectedFiles.length;
        totalSizeEl.textContent = (total / (1024 * 1024)).toFixed(2) + ' MB';
        uploadSummary.style.display = selectedFiles.length ? 'flex' : 'none';
        previewGrid.style.display = selectedFiles.length ? 'grid' : 'none';
        submitBtn.disabled = busy || !selectedFiles.length;
        btnCount.textContent = selectedFiles.length ? `(${selectedFiles.length})` : '';
    }

    function sendBatch(files, onProgress) {
        return new Promise((resolve) => {
            const data = new FormData();
            data.append('_token', form.querySelector('[name=_token]').value);
            data.append('placement', form.querySelector('[name=placement]').value);
            const album = form.querySelector('[name=album_id]');
            if (album) data.append('album_id', album.value);
            data.append('is_published', form.querySelector('#is_published').checked ? '1' : '0');
            files.forEach(f => data.append('files[]', f, f.name));

            const xhr = new XMLHttpRequest();
            xhr.open('POST', form.action);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.upload.addEventListener('progress', (e) => { if (e.lengthComputable) onProgress(e.loaded / e.total); });
            xhr.addEventListener('load', () => {
                let body = null;
                try { body = JSON.parse(xhr.responseText); } catch (e) {}
                if (xhr.status >= 200 && xhr.status < 300 && body) { resolve({ ok: true, body }); return; }
                const why = xhr.status === 419 ? 'session expirée, rechargez la page'
                    : xhr.status === 413 ? 'lot trop volumineux pour le serveur'
                    : (body && body.errors && body.errors.length ? body.errors.join(' ') : 'erreur serveur ' + xhr.status);
                resolve({ ok: false, why, fatal: xhr.status === 419 || xhr.status === 401 || xhr.status === 403 });
            });
            xhr.addEventListener('error', () => resolve({ ok: false, why: 'erreur réseau' }));
            xhr.send(data);
        });
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (busy || !selectedFiles.length) return;
        busy = true;
        refresh();
        uploadZone.classList.add('uploading');
        reportEl.style.display = 'none';
        reportEl.innerHTML = '';
        progressBar.style.display = 'block';
        btnLabel.textContent = 'Upload en cours…';

        const queue = selectedFiles.slice();
        const totalBytes = queue.reduce((s, f) => s + f.size, 0) || 1;
        let doneBytes = 0, added = 0;
        const problems = [];

        for (let i = 0; i < queue.length; i += BATCH_SIZE) {
            const batch = queue.slice(i, i + BATCH_SIZE);
            const batchBytes = batch.reduce((s, f) => s + f.size, 0);
            const label = `Lot ${Math.floor(i / BATCH_SIZE) + 1} / ${Math.ceil(queue.length / BATCH_SIZE)} — ${added} image(s) ajoutée(s)`;
            statusEl.textContent = label;
            const show = (ratio) => {
                const pct = Math.min(100, Math.round((doneBytes + batchBytes * ratio) / totalBytes * 100));
                progressFill.style.width = pct + '%';
                statusEl.textContent = `${label} — ${pct} %`;
            };

            let result = await sendBatch(batch, show);
            if (!result.ok && !result.fatal) result = await sendBatch(batch, show); // one retry
            doneBytes += batchBytes;
            show(0);

            if (result.ok) {
                added += result.body.uploaded;
                const refused = new Set(result.body.rejected || []);
                (result.body.errors || []).forEach(msg => problems.push(msg));
                batch.forEach(f => { if (!refused.has(f.name)) removeFile(f); });
            } else {
                problems.push(`Lot ${Math.floor(i / BATCH_SIZE) + 1} (${batch.map(f => f.name).join(', ')}) : ${result.why}`);
                if (result.fatal) break;
            }
        }

        busy = false;
        uploadZone.classList.remove('uploading');
        btnLabel.textContent = 'Uploader';
        refresh();

        if (!problems.length) {
            statusEl.textContent = `✓ ${added} image(s) ajoutée(s). Ouverture de la médiathèque…`;
            window.location.href = @json(route('admin.media.index'));
            return;
        }

        statusEl.textContent = `${added} image(s) ajoutée(s), ${problems.length} problème(s). Les images restantes ci-dessous peuvent être renvoyées.`;
        const list = document.createElement('ul');
        problems.forEach(p => { const li = document.createElement('li'); li.textContent = p; list.appendChild(li); });
        reportEl.appendChild(list);
        if (added) {
            const link = document.createElement('a');
            link.href = @json(route('admin.media.index'));
            link.textContent = 'Voir la médiathèque →';
            reportEl.appendChild(link);
        }
        reportEl.style.display = 'block';
    });

})();
</script>
@endsection
