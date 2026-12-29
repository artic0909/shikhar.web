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

                    <div class="form-field full" style="margin-bottom: 0;">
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
    });
</script>
@endpush
