@extends('admin.layouts.app')

@php
    $selectedType = old('type', $testimonial->type ?: 'client_feedback');
    $currentMeta = $typesMeta[$selectedType] ?? ['label' => 'Client Feedback', 'singular' => 'Client Feedback'];
@endphp

@section('title', ($testimonial->exists ? 'Edit ' : 'Add ') . $currentMeta['singular'] . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1 id="formPageTitle">{{ $testimonial->exists ? 'Edit ' . $currentMeta['singular'] : 'Create ' . $currentMeta['singular'] }}</h1>
            <p>Form fields and live card preview match how this section appears on the website</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.testimonials.index', ['type' => $selectedType]) }}" class="btn-sm-metis">&larr; Back to {{ $currentMeta['label'] }}</a>
        </div>
    </div>

    {{-- Website-style 4-Tab Type Selector --}}
    <div class="metis-card" style="margin-bottom: 16px;">
        <div class="tt-type-tabs" id="testimonialTypeTabs">
            <button type="button" class="tt-type-tab {{ $selectedType === 'client_feedback' ? 'active' : '' }}" data-type="client_feedback">
                <i class="fa fa-comments-o"></i> Client Feedback
            </button>
            <button type="button" class="tt-type-tab {{ $selectedType === 'video_feedback' ? 'active' : '' }}" data-type="video_feedback">
                <i class="fa fa-play-circle-o"></i> Video Feedback
            </button>
            <button type="button" class="tt-type-tab {{ $selectedType === 'travel_story' ? 'active' : '' }}" data-type="travel_story">
                <i class="fa fa-book"></i> Travel Stories
            </button>
            <button type="button" class="tt-type-tab {{ $selectedType === 'tripadvisor' ? 'active' : '' }}" data-type="tripadvisor">
                <i class="fa fa-star"></i> Tripadvisor Review
            </button>
        </div>
    </div>

    <div class="tt-testi-layout">
        <form method="POST" enctype="multipart/form-data" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="metis-card">
            @csrf
            @if($testimonial->exists) @method('PUT') @endif
            <input type="hidden" name="type" id="testimonialTypeInput" value="{{ $selectedType }}">

            <div class="form-grid">
                <div class="form-field">
                    <label id="labelTitle">Tour Badge / Headline *</label>
                    <input type="text" name="title" id="inputTitle" value="{{ old('title', $testimonial->title) }}" class="form-control-metis" placeholder="e.g., Everest Base Camp">
                </div>

                <div class="form-field">
                    <label id="labelAuthor">Guest / Author Name *</label>
                    <input type="text" name="author_name" id="inputAuthor" value="{{ old('author_name', $testimonial->author_name) }}" class="form-control-metis" required placeholder="e.g., Elena Rostova">
                </div>

                <div class="form-field">
                    <label id="labelCountry">Country / Tag / Trip Name</label>
                    <input type="text" name="country" id="inputCountry" value="{{ old('country', $testimonial->country) }}" class="form-control-metis" placeholder="e.g., Germany">
                </div>

                <div class="form-field" data-for="client_feedback,tripadvisor">
                    <label>Date Label (e.g., October 2026)</label>
                    <input type="text" name="date_label" id="inputDate" value="{{ old('date_label', $testimonial->date_label) }}" class="form-control-metis" placeholder="October 2026">
                </div>

                <div class="form-field" data-for="client_feedback,video_feedback,travel_story">
                    <label>Linked Tour (Optional)</label>
                    <select name="tour_id" id="inputTour" class="form-control-metis">
                        <option value="">— None —</option>
                        @foreach($tours as $tour)
                            <option value="{{ $tour->id }}" @selected((string) old('tour_id', $testimonial->tour_id) === (string) $tour->id)>{{ $tour->code }} — {{ $tour->short_title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field" data-for="client_feedback,tripadvisor">
                    <label id="labelRating">Rating (1-5)</label>
                    <input type="number" name="rating" id="inputRating" value="{{ old('rating', $testimonial->rating ?? 5) }}" min="1" max="5" class="form-control-metis">
                </div>

                <div class="form-field" data-for="video_feedback">
                    <label>Video URL (YouTube / Vimeo / MP4)</label>
                    <input type="text" name="video_url" id="inputVideoUrl" value="{{ old('video_url', $testimonial->video_url) }}" class="form-control-metis" placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <div class="form-field" data-for="video_feedback">
                    <label>Video Duration (e.g., 03:45)</label>
                    <input type="text" name="duration" id="inputDuration" value="{{ old('duration', $testimonial->duration) }}" class="form-control-metis" placeholder="03:45">
                </div>

                <div class="form-field" data-for="travel_story">
                    <label>Read Time (e.g., 5 min read)</label>
                    <input type="text" name="read_time" id="inputReadTime" value="{{ old('read_time', $testimonial->read_time) }}" class="form-control-metis" placeholder="5 min read">
                </div>

                <div class="form-field full">
                    <label id="labelQuote">Quote / Story Excerpt *</label>
                    <textarea name="quote" id="inputQuote" rows="4" class="form-control-metis tt-rich-editor" required placeholder="Write the guest quote, video summary, or travel story excerpt...">{{ old('quote', $testimonial->quote) }}</textarea>
                </div>

                @include('admin.includes.multi-image-uploader', [
                    'primaryImage' => $testimonial->image,
                    'galleryImages' => $testimonial->gallery_images ?? [],
                    'galleryLabel' => 'Photos / Thumbnail Gallery (Multiple Uploader)',
                    'wrapperFor' => 'video_feedback,travel_story',
                ])

                <div class="form-field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" min="0" class="form-control-metis">
                </div>

                <div class="form-field" style="display: flex; align-items: center; padding-top: 24px;">
                    <label style="display: flex; align-items: center; gap: 8px; margin: 0;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active))> Active (Visible on website)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-primary-metis" id="submitBtn">Save {{ $currentMeta['singular'] }}</button>
        </form>

        {{-- Live Website Card Preview --}}
        <div class="metis-card" style="position: sticky; top: 76px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; margin-bottom: 12px;">
                Live Website Card Preview
            </div>
            <div id="liveCardPreview" class="tt-preview-shell"></div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .tt-type-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .tt-type-tab {
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #1f2937;
        font-size: 13.5px;
        font-weight: 600;
        padding: 9px 16px;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.15s ease;
    }
    .tt-type-tab:hover {
        border-color: #FAD216;
        background: #fefce8;
    }
    .tt-type-tab.active {
        background: #FAD216;
        border-color: #eab308;
        color: #111827;
    }
    .tt-testi-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(290px, 1fr);
        gap: 18px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .tt-testi-layout {
            grid-template-columns: 1fr;
        }
    }
    .tt-preview-shell {
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        background: #ffffff;
        padding: 18px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }
    .tt-prev-badge {
        display: inline-block;
        background: #fef3c7;
        color: #92400e;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
    }
    .tt-prev-stars {
        color: #f59e0b;
        font-size: 14px;
        letter-spacing: 2px;
    }
    .tt-prev-bubbles {
        display: inline-flex;
        gap: 4px;
    }
    .tt-prev-bubbles span {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #00aa6c;
        display: inline-block;
    }
    .tt-prev-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #FAD216;
        color: #111827;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var typeInput = document.getElementById('testimonialTypeInput');
        var tabs = document.querySelectorAll('#testimonialTypeTabs .tt-type-tab');
        var submitBtn = document.getElementById('submitBtn');
        var previewEl = document.getElementById('liveCardPreview');

        var fieldLabels = {
            client_feedback: {
                heading: '{{ $testimonial->exists ? "Edit" : "Create" }} Client Feedback',
                title: 'Tour Badge (e.g., Everest Base Camp)',
                author: 'Guest Name *',
                country: 'Country (e.g., Germany)',
                quote: 'Client Quote *',
                rating: 'Star Rating (1-5)',
                btn: 'Save Client Feedback'
            },
            video_feedback: {
                heading: '{{ $testimonial->exists ? "Edit" : "Create" }} Video Feedback',
                title: 'Video Title *',
                author: 'Guest Name *',
                country: 'Country (e.g., United Kingdom)',
                quote: 'Video Summary *',
                rating: 'Rating (1-5)',
                btn: 'Save Video Feedback'
            },
            travel_story: {
                heading: '{{ $testimonial->exists ? "Edit" : "Create" }} Travel Story',
                title: 'Story Title *',
                author: 'Author Name *',
                country: 'Story Tag (e.g., Culture & Heritage)',
                quote: 'Story Excerpt *',
                rating: 'Rating (1-5)',
                btn: 'Save Travel Story'
            },
            tripadvisor: {
                heading: '{{ $testimonial->exists ? "Edit" : "Create" }} Tripadvisor Review',
                title: 'Review Headline *',
                author: 'Reviewer Name *',
                country: 'Trip Name (e.g., Lhasa – EBC 7 Days)',
                quote: 'Review Body *',
                rating: 'Bubble Rating (1-5)',
                btn: 'Save Tripadvisor Review'
            }
        };

        function esc(str) {
            var d = document.createElement('div');
            d.textContent = str || '';
            return d.innerHTML;
        }

        function getPreviewImg() {
            var previewImg = document.querySelector('.tt-primary-preview-img');
            if (previewImg && previewImg.getAttribute('src')) {
                return previewImg.getAttribute('src');
            }
            return '/img/Potala.webp';
        }

        function syncVisibility(type) {
            document.querySelectorAll('[data-for]').forEach(function (el) {
                var list = (el.getAttribute('data-for') || '').split(',');
                el.style.display = list.indexOf(type) !== -1 ? '' : 'none';
            });

            var labels = fieldLabels[type] || fieldLabels.client_feedback;
            var pageHeading = document.getElementById('formPageTitle');
            if (pageHeading) pageHeading.textContent = labels.heading;
            document.getElementById('labelTitle').textContent = labels.title;
            document.getElementById('labelAuthor').textContent = labels.author;
            document.getElementById('labelCountry').textContent = labels.country;
            document.getElementById('labelQuote').textContent = labels.quote;
            document.getElementById('labelRating').textContent = labels.rating;
            submitBtn.textContent = labels.btn;
        }

        function renderPreview() {
            var type = typeInput.value;
            var title = document.getElementById('inputTitle').value.trim();
            var author = document.getElementById('inputAuthor').value.trim() || 'Guest Traveler';
            var country = document.getElementById('inputCountry').value.trim() || 'International';
            var dateLbl = document.getElementById('inputDate').value.trim() || 'October 2026';
            var rawQuote = document.getElementById('inputQuote').value.trim();
            var tmpDiv = document.createElement('div');
            tmpDiv.innerHTML = rawQuote;
            var quote = (tmpDiv.textContent || tmpDiv.innerText || '').trim() || 'Your testimonial preview will appear here as you type...';
            var duration = document.getElementById('inputDuration').value.trim() || '03:45';
            var readTime = document.getElementById('inputReadTime').value.trim() || '5 min read';
            var rating = Math.max(1, Math.min(5, parseInt(document.getElementById('inputRating').value || '5', 10)));
            var imgSrc = getPreviewImg();

            if (type === 'client_feedback') {
                var stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
                previewEl.innerHTML =
                    '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">' +
                        '<span class="tt-prev-stars">' + stars + '</span>' +
                        '<span class="tt-prev-badge">' + esc(title || 'Tibet Tour') + '</span>' +
                    '</div>' +
                    '<p style="font-size:13.5px;line-height:1.6;color:#374151;margin:0 0 14px;">&ldquo;' + esc(quote) + '&rdquo;</p>' +
                    '<div style="display:flex;align-items:center;gap:10px;padding-top:12px;border-top:1px solid #f1f5f9;">' +
                        '<div class="tt-prev-avatar">' + esc(author.charAt(0).toUpperCase()) + '</div>' +
                        '<div><div style="font-weight:700;font-size:13.5px;color:#111827;">' + esc(author) + '</div>' +
                        '<div style="font-size:12px;color:#6b7280;">' + esc(country) + ' &bull; ' + esc(dateLbl) + '</div></div>' +
                    '</div>';
            } else if (type === 'video_feedback') {
                previewEl.innerHTML =
                    '<div style="position:relative;border-radius:10px;overflow:hidden;margin-bottom:12px;">' +
                        '<img src="' + esc(imgSrc) + '" style="width:100%;height:155px;object-fit:cover;display:block;">' +
                        '<span style="position:absolute;top:10px;left:10px;background:rgba(15,23,42,.82);color:#fff;font-size:11px;font-weight:600;padding:3px 8px;border-radius:6px;"><i class="fa fa-video-camera"></i> ' + esc(duration) + '</span>' +
                        '<span style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;"><span style="width:42px;height:42px;border-radius:50%;background:#FAD216;color:#111827;display:inline-flex;align-items:center;justify-content:center;font-size:15px;"><i class="fa fa-play"></i></span></span>' +
                    '</div>' +
                    '<span class="tt-prev-badge" style="margin-bottom:8px;">Video Review</span>' +
                    '<div style="font-weight:700;font-size:14.5px;color:#111827;margin-bottom:6px;">' + esc(title || 'Guest Video Reflection') + '</div>' +
                    '<p style="font-size:13px;color:#6b7280;line-height:1.5;margin:0 0 10px;">' + esc(quote) + '</p>' +
                    '<div style="font-size:12.5px;font-weight:700;color:#111827;padding-top:10px;border-top:1px solid #f1f5f9;">' + esc(author) + ' &bull; ' + esc(country) + '</div>';
            } else if (type === 'travel_story') {
                previewEl.innerHTML =
                    '<div style="border-radius:10px;overflow:hidden;margin-bottom:12px;">' +
                        '<img src="' + esc(imgSrc) + '" style="width:100%;height:150px;object-fit:cover;display:block;">' +
                    '</div>' +
                    '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">' +
                        '<span class="tt-prev-badge">' + esc(country) + '</span>' +
                        '<span style="font-size:12px;color:#6b7280;">' + esc(readTime) + '</span>' +
                    '</div>' +
                    '<div style="font-weight:700;font-size:15px;color:#111827;margin-bottom:6px;">' + esc(title || 'Tibet Travel Story') + '</div>' +
                    '<p style="font-size:13px;color:#6b7280;line-height:1.5;margin:0 0 12px;">' + esc(quote) + '</p>' +
                    '<div style="display:flex;justify-content:space-between;align-items:center;padding-top:10px;border-top:1px solid #f1f5f9;">' +
                        '<span style="font-size:12.5px;font-weight:700;color:#111827;">By ' + esc(author) + '</span>' +
                        '<span style="background:#FAD216;color:#111827;font-size:11.5px;font-weight:700;padding:4px 10px;border-radius:6px;">Explore Route</span>' +
                    '</div>';
            } else {
                var bubbles = '';
                for (var i = 0; i < rating; i++) bubbles += '<span></span>';
                previewEl.innerHTML =
                    '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">' +
                        '<div class="tt-prev-bubbles">' + bubbles + '</div>' +
                        '<span style="font-size:12px;color:#6b7280;">' + esc(dateLbl) + '</span>' +
                    '</div>' +
                    '<div style="font-weight:700;font-size:15px;color:#111827;margin-bottom:8px;">' + esc(title || 'Tripadvisor Verified Review') + '</div>' +
                    '<p style="font-size:13.5px;color:#374151;line-height:1.55;margin:0 0 12px;">&ldquo;' + esc(quote) + '&rdquo;</p>' +
                    '<div style="font-size:12.5px;font-weight:700;color:#111827;">' + esc(author) + ' &bull; <span style="font-weight:400;color:#6b7280;">' + esc(country) + '</span></div>';
            }
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                tabs.forEach(function (t) { t.classList.remove('active'); });
                this.classList.add('active');
                typeInput.value = this.getAttribute('data-type');
                syncVisibility(typeInput.value);
                renderPreview();
            });
        });

        ['inputTitle', 'inputAuthor', 'inputCountry', 'inputDate', 'inputQuote', 'inputDuration', 'inputReadTime', 'inputRating'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('input', renderPreview);
        });

        syncVisibility(typeInput.value);
        renderPreview();
    });
</script>
@endpush
