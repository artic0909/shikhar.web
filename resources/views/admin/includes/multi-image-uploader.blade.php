@php
    $primaryImage = old('image', $primaryImage ?? '');
    $galleryImages = old('existing_gallery_images', $galleryImages ?? []);
    if (! is_array($galleryImages)) {
        $galleryImages = [];
    }
    $galleryLabel = $galleryLabel ?? 'Gallery Images (Multiple Uploader)';
@endphp

<div class="form-field full tt-uploader-box" data-tt-uploader @if(!empty($wrapperFor)) data-for="{{ $wrapperFor }}" @endif>
    <div class="form-grid" style="margin-bottom: 12px;">
        <div class="form-field" style="margin-bottom: 0;">
            <label>Primary / Cover Image Path</label>
            <input type="text" name="image" value="{{ $primaryImage }}" class="form-control-metis tt-primary-path-input" placeholder="img/Potala.webp">
        </div>
        <div class="form-field" style="margin-bottom: 0;">
            <label>Upload Primary Image</label>
            <input type="file" name="image_file" class="form-control-metis tt-primary-file-input" accept="image/*">
        </div>
    </div>

    <div class="tt-primary-preview-wrap" style="margin-bottom: 14px; {{ $primaryImage ? '' : 'display:none;' }}">
        <span style="font-size: 12px; color: #6b7280; display: block; margin-bottom: 4px;">Cover Preview:</span>
        <img src="{{ $primaryImage ? (str_starts_with($primaryImage, 'http') ? $primaryImage : asset($primaryImage)) : '' }}" alt="Cover preview" class="tt-primary-preview-img" style="height: 76px; width: 120px; object-fit: cover; border-radius: 6px; border: 1px solid #d1d5db;">
    </div>

    <label style="display: block; margin-bottom: 6px;">{{ $galleryLabel }}</label>
    <div class="tt-dropzone" tabindex="0">
        <input type="file" name="gallery_files[]" class="tt-gallery-file-input" accept="image/*" multiple style="display: none;">
        <div style="font-size: 13px; font-weight: 600; color: #1f2937;">
            <i class="fa fa-cloud-upload" style="color: #2563eb; margin-right: 6px;"></i>
            Click or drag &amp; drop multiple images here
        </div>
        <div style="font-size: 12px; color: #6b7280; margin-top: 3px;">
            Supports JPG, PNG, WEBP (max 5 MB each). Selected images will be added to the gallery on Save.
        </div>
    </div>

    <div class="tt-gallery-grid" style="margin-top: 12px;">
        @foreach($galleryImages as $imgPath)
            @if(! empty($imgPath))
                <div class="tt-gallery-card tt-existing-card">
                    <input type="hidden" name="existing_gallery_images[]" value="{{ $imgPath }}">
                    <img src="{{ str_starts_with($imgPath, 'http') ? $imgPath : asset($imgPath) }}" alt="Gallery image">
                    <div class="tt-gallery-actions">
                        <button type="button" class="tt-btn-mini tt-set-cover" data-path="{{ $imgPath }}" title="Use as cover image">Cover</button>
                        <button type="button" class="tt-btn-mini tt-btn-mini-danger tt-remove-existing" title="Remove image">&times;</button>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <div style="margin-top: 10px;">
        <label style="font-size: 12px; color: #6b7280; font-weight: 500;">Or paste extra image paths (one per line, optional)</label>
        <textarea name="gallery_paths_text" rows="2" class="form-control-metis" placeholder="img/Potala.webp&#10;img/Namtsolake.webp">{{ old('gallery_paths_text') }}</textarea>
    </div>
</div>

@once
@push('scripts')
<style>
    .tt-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        padding: 18px 14px;
        text-align: center;
        cursor: pointer;
        transition: border-color .15s ease, background .15s ease;
    }
    .tt-dropzone:hover,
    .tt-dropzone.is-dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .tt-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
    }
    .tt-gallery-card {
        position: relative;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    .tt-gallery-card img {
        width: 100%;
        height: 86px;
        object-fit: cover;
        display: block;
    }
    .tt-gallery-card .tt-new-badge {
        position: absolute;
        top: 5px;
        left: 5px;
        background: #2563eb;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
    }
    .tt-gallery-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 4px;
        padding: 5px 6px;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }
    .tt-btn-mini {
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 5px;
        cursor: pointer;
    }
    .tt-btn-mini:hover {
        background: #f3f4f6;
    }
    .tt-btn-mini-danger {
        color: #dc2626;
        border-color: #fecaca;
    }
    .tt-btn-mini-danger:hover {
        background: #fee2e2;
    }
</style>
<script>
    (function () {
        if (window.__ttMultiUploaderInit) return;
        window.__ttMultiUploaderInit = true;

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-tt-uploader]').forEach(function (box) {
                var dropzone = box.querySelector('.tt-dropzone');
                var fileInput = box.querySelector('.tt-gallery-file-input');
                var grid = box.querySelector('.tt-gallery-grid');
                var primaryPathInput = box.querySelector('.tt-primary-path-input');
                var primaryFileInput = box.querySelector('.tt-primary-file-input');
                var primaryPreviewWrap = box.querySelector('.tt-primary-preview-wrap');
                var primaryPreviewImg = box.querySelector('.tt-primary-preview-img');
                var pendingFiles = [];

                function syncInputFiles() {
                    if (typeof DataTransfer === 'undefined') return;
                    var dt = new DataTransfer();
                    pendingFiles.forEach(function (f) { dt.items.add(f); });
                    fileInput.files = dt.files;
                }

                function renderPendingCards() {
                    grid.querySelectorAll('.tt-pending-card').forEach(function (el) { el.remove(); });
                    pendingFiles.forEach(function (file, index) {
                        var card = document.createElement('div');
                        card.className = 'tt-gallery-card tt-pending-card';
                        var img = document.createElement('img');
                        var badge = document.createElement('span');
                        badge.className = 'tt-new-badge';
                        badge.textContent = 'NEW';
                        var actions = document.createElement('div');
                        actions.className = 'tt-gallery-actions';
                        var nameSpan = document.createElement('span');
                        nameSpan.style.cssText = 'font-size:10px;color:#6b7280;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:74px;';
                        nameSpan.textContent = file.name;
                        var removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'tt-btn-mini tt-btn-mini-danger';
                        removeBtn.innerHTML = '&times;';
                        removeBtn.addEventListener('click', function () {
                            pendingFiles.splice(index, 1);
                            syncInputFiles();
                            renderPendingCards();
                        });
                        actions.appendChild(nameSpan);
                        actions.appendChild(removeBtn);
                        card.appendChild(img);
                        card.appendChild(badge);
                        card.appendChild(actions);
                        grid.appendChild(card);

                        var reader = new FileReader();
                        reader.onload = function (e) { img.src = e.target.result; };
                        reader.readAsDataURL(file);
                    });
                }

                function addFiles(fileList) {
                    Array.prototype.forEach.call(fileList, function (file) {
                        if (file.type && file.type.indexOf('image/') === 0) {
                            pendingFiles.push(file);
                        }
                    });
                    syncInputFiles();
                    renderPendingCards();
                }

                dropzone.addEventListener('click', function () { fileInput.click(); });
                dropzone.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        fileInput.click();
                    }
                });
                fileInput.addEventListener('change', function () {
                    addFiles(this.files);
                });
                dropzone.addEventListener('dragover', function (e) {
                    e.preventDefault();
                    dropzone.classList.add('is-dragover');
                });
                dropzone.addEventListener('dragleave', function () {
                    dropzone.classList.remove('is-dragover');
                });
                dropzone.addEventListener('drop', function (e) {
                    e.preventDefault();
                    dropzone.classList.remove('is-dragover');
                    if (e.dataTransfer && e.dataTransfer.files) {
                        addFiles(e.dataTransfer.files);
                    }
                });

                grid.addEventListener('click', function (e) {
                    if (e.target.classList.contains('tt-remove-existing')) {
                        var card = e.target.closest('.tt-existing-card');
                        if (card) card.remove();
                    } else if (e.target.classList.contains('tt-set-cover')) {
                        var path = e.target.getAttribute('data-path');
                        if (primaryPathInput && path) {
                            primaryPathInput.value = path;
                            if (primaryPreviewImg && primaryPreviewWrap) {
                                primaryPreviewImg.src = path.indexOf('http') === 0 ? path : ('/' + path.replace(/^\/+/, ''));
                                primaryPreviewWrap.style.display = 'block';
                            }
                        }
                    }
                });

                if (primaryFileInput) {
                    primaryFileInput.addEventListener('change', function () {
                        var file = this.files && this.files[0];
                        if (!file || !primaryPreviewImg || !primaryPreviewWrap) return;
                        var reader = new FileReader();
                        reader.onload = function (ev) {
                            primaryPreviewImg.src = ev.target.result;
                            primaryPreviewWrap.style.display = 'block';
                        };
                        reader.readAsDataURL(file);
                    });
                }
            });
        });
    })();
</script>
@endpush
@endonce
