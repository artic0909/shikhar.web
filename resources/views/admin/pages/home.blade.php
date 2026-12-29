@extends('admin.layouts.app')

@section('title', 'Home Page Sections | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Home Page Sections</h1>
            <p>Customize each Home Page section&rsquo;s title, subtitle, and background image</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('home') }}" target="_blank" class="btn-sm-metis">Preview Home Page &nearr;</a>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.pages.home.update') }}">
        @csrf
        @method('PUT')

        @foreach($sections as $key => $sec)
            <div class="metis-card" style="margin-bottom: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                    <h2 style="margin: 0; font-size: 15px; font-weight: 700; color: #111827;">
                        {{ $loop->iteration }}. {{ $sec['label'] }}
                    </h2>
                    <span class="pill-badge pill-blue">{{ $key }}</span>
                </div>

                <div class="form-grid">
                    <div class="form-field">
                        <label>Section Title *</label>
                        <input type="text" name="sections[{{ $key }}][title]" value="{{ old('sections.'.$key.'.title', $sec['title']) }}" class="form-control-metis" required>
                    </div>

                    <div class="form-field">
                        <label>Background Image Upload</label>
                        <input type="hidden" name="sections[{{ $key }}][existing_bg]" value="{{ $sec['bg_image'] }}">
                        <input type="file" name="sections_bg_files[{{ $key }}]" class="form-control-metis tt-home-bg-input" data-preview="bgPreview_{{ $key }}" accept="image/*">
                    </div>

                    <div class="form-field full">
                        <label>Section Subtitle / Description</label>
                        <input type="text" name="sections[{{ $key }}][subtitle]" value="{{ old('sections.'.$key.'.subtitle', $sec['subtitle']) }}" class="form-control-metis" placeholder="Optional subtitle shown below section heading">
                    </div>

                    <div class="form-field full" style="margin-bottom: {{ is_array($sec['items'] ?? null) ? '14px' : '0' }};">
                        <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                            <img id="bgPreview_{{ $key }}"
                                 src="{{ !empty($sec['bg_image']) ? (str_starts_with($sec['bg_image'], 'http') ? $sec['bg_image'] : asset($sec['bg_image'])) : '' }}"
                                 alt="{{ $sec['label'] }} background"
                                 style="{{ !empty($sec['bg_image']) ? 'display:block;' : 'display:none;' }} height: 68px; width: 132px; object-fit: cover; border-radius: 8px; border: 1px solid #d1d5db;">
                            @if(!empty($sec['bg_image']))
                                <label style="display: inline-flex; align-items: center; gap: 6px; margin: 0; font-weight: 500; color: #dc2626; cursor: pointer;">
                                    <input type="checkbox" name="sections[{{ $key }}][remove_bg]" value="1"> Remove current background image
                                </label>
                            @endif
                        </div>
                    </div>

                    @if(is_array($sec['items'] ?? null))
                        <div class="form-field full" style="margin-bottom: 0; padding-top: 14px; border-top: 1px solid #f1f5f9;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <label style="margin: 0;">Feature Items (Multiple Title &amp; Content)</label>
                                <button type="button" class="btn-sm-metis tt-add-section-item" data-target="itemsWrap_{{ $key }}" data-key="{{ $key }}">+ Add Item</button>
                            </div>
                            <div id="itemsWrap_{{ $key }}" data-next-idx="{{ count($sec['items']) }}">
                                @foreach($sec['items'] as $idx => $item)
                                    <div class="tt-section-item-row" style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; margin-bottom: 10px; background: #f9fafb;">
                                        <div class="form-grid" style="align-items: start;">
                                            <div class="form-field" style="margin-bottom: 0;">
                                                <label>Item Title</label>
                                                <input type="text" name="sections[{{ $key }}][items][{{ $idx }}][title]" value="{{ $item['title'] ?? '' }}" class="form-control-metis" placeholder="e.g., Direct Local Lhasa Operator">
                                            </div>
                                            <div class="form-field" style="margin-bottom: 0;">
                                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                                    <label>Item Content</label>
                                                    <button type="button" class="btn-sm-metis btn-sm-danger tt-remove-section-item" style="padding: 2px 8px; font-size: 11px;">Remove</button>
                                                </div>
                                                <input type="text" name="sections[{{ $key }}][items][{{ $idx }}][content]" value="{{ $item['content'] ?? '' }}" class="form-control-metis" placeholder="Short description...">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        <button type="submit" class="btn-primary-metis">Save All Home Page Sections</button>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.tt-home-bg-input').forEach(function (input) {
            input.addEventListener('change', function () {
                var file = this.files && this.files[0];
                var previewId = this.getAttribute('data-preview');
                var img = previewId ? document.getElementById(previewId) : null;
                if (!file || !img) return;
                var reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                };
                reader.readAsDataURL(file);
            });
        });

        document.querySelectorAll('.tt-add-section-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var wrap = document.getElementById(this.getAttribute('data-target'));
                var secKey = this.getAttribute('data-key');
                if (!wrap || !secKey) return;
                var idx = parseInt(wrap.getAttribute('data-next-idx') || '0', 10);
                wrap.setAttribute('data-next-idx', String(idx + 1));

                var row = document.createElement('div');
                row.className = 'tt-section-item-row';
                row.style.cssText = 'border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; margin-bottom: 10px; background: #f9fafb;';
                row.innerHTML =
                    '<div class="form-grid" style="align-items: start;">' +
                        '<div class="form-field" style="margin-bottom: 0;">' +
                            '<label>Item Title</label>' +
                            '<input type="text" name="sections[' + secKey + '][items][' + idx + '][title]" class="form-control-metis" placeholder="Item title">' +
                        '</div>' +
                        '<div class="form-field" style="margin-bottom: 0;">' +
                            '<div style="display: flex; justify-content: space-between; align-items: center;">' +
                                '<label>Item Content</label>' +
                                '<button type="button" class="btn-sm-metis btn-sm-danger tt-remove-section-item" style="padding: 2px 8px; font-size: 11px;">Remove</button>' +
                            '</div>' +
                            '<input type="text" name="sections[' + secKey + '][items][' + idx + '][content]" class="form-control-metis" placeholder="Short description...">' +
                        '</div>' +
                    '</div>';
                wrap.appendChild(row);
            });
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('tt-remove-section-item')) {
                var row = e.target.closest('.tt-section-item-row');
                if (row) row.remove();
            }
        });
    });
</script>
@endpush
