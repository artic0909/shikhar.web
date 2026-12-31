@extends('admin.layouts.app')

@section('title', ($tour->exists ? 'Edit Tour' : 'Add Tour') . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $tour->exists ? 'Edit Tour: ' . $tour->title : 'Create New Tour Package' }}</h1>
            <p>Update tour details, theme, destinations, collections, and daily itinerary</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.tours.index') }}" class="btn-sm-metis">&larr; Back to Tours</a>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $tour->exists ? route('admin.tours.update', $tour) : route('admin.tours.store') }}">
        @csrf
        @if($tour->exists)
            @method('PUT')
        @endif

        <div class="metis-card" style="margin-bottom: 16px;">
            <div class="form-grid">
                <div class="form-field">
                    <label>Title *</label>
                    <input type="text" name="title" value="{{ old('title', $tour->title) }}" class="form-control-metis" required>
                </div>
                <div class="form-field">
                    <label>Short Title</label>
                    <input type="text" name="short_title" value="{{ old('short_title', $tour->short_title) }}" class="form-control-metis">
                </div>
                <div class="form-field">
                    <label>Tour Code (e.g., T-001)</label>
                    <input type="text" name="code" value="{{ old('code', $tour->code) }}" class="form-control-metis">
                </div>
                <div class="form-field">
                    <label>Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $tour->slug) }}" class="form-control-metis" placeholder="auto-generated-from-title">
                </div>
                <div class="form-field">
                    <label>Trip Theme</label>
                    <select name="trip_theme_id" class="form-control-metis">
                        <option value="">— Select Theme —</option>
                        @foreach($themes as $theme)
                            <option value="{{ $theme->id }}" @selected((string) old('trip_theme_id', $tour->trip_theme_id) === (string) $theme->id)>{{ $theme->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label>Duration (e.g., 5 Days / 4 Nights)</label>
                    <input type="text" name="duration" value="{{ old('duration', $tour->duration) }}" class="form-control-metis">
                </div>
                <div class="form-field">
                    <label>Days Count</label>
                    <input type="number" name="days_count" value="{{ old('days_count', $tour->days_count) }}" class="form-control-metis" min="1">
                </div>
                <div class="form-field">
                    <label>Tour Type</label>
                    <select name="tour_type" class="form-control-metis">
                        <option value="both" @selected(old('tour_type', $tour->tour_type) === 'both')>Both Private &amp; Group</option>
                        <option value="private" @selected(old('tour_type', $tour->tour_type) === 'private')>Private Only</option>
                        <option value="group" @selected(old('tour_type', $tour->tour_type) === 'group')>Group Only</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>Home Page Section</label>
                    <select name="featured_section" class="form-control-metis">
                        <option value="">— None (Not on Home Page) —</option>
                        <option value="featured" @selected(old('featured_section', $tour->featured_section) === 'featured')>Featured Tibet &amp; Himalayan Tours</option>
                        <option value="kailash" @selected(old('featured_section', $tour->featured_section) === 'kailash')>Kailash Yatra &amp; High-Altitude Treks</option>
                        <option value="signature" @selected(old('featured_section', $tour->featured_section) === 'signature')>Signature Cultural &amp; Overland Tours</option>
                    </select>
                </div>
                <div class="form-field full">
                    <label>Route</label>
                    <input type="text" name="route" value="{{ old('route', $tour->route) }}" class="form-control-metis">
                </div>
                <div class="form-field full">
                    <label>Overview</label>
                    <textarea name="overview" rows="3" class="form-control-metis tt-rich-editor">{{ old('overview', $tour->overview) }}</textarea>
                </div>
                @include('admin.includes.multi-image-uploader', [
                    'primaryImage' => $tour->image,
                    'galleryImages' => $tour->gallery_images ?? [],
                    'galleryLabel' => 'Tour Slider / Gallery Images (Multiple Uploader)',
                ])
                <div class="form-field">
                    <label>Highlights</label>
                    <input type="text" name="highlights" value="{{ old('highlights', $tour->highlights) }}" class="form-control-metis">
                </div>
                <div class="form-field">
                    <label>Best For</label>
                    <input type="text" name="best_for" value="{{ old('best_for', $tour->best_for) }}" class="form-control-metis">
                </div>
                <div class="form-field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $tour->sort_order ?? 0) }}" class="form-control-metis">
                </div>
                <div class="form-field" style="display: flex; align-items: center; padding-top: 24px;">
                    <label style="display: flex; align-items: center; gap: 8px; margin: 0; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tour->is_active))> Active (Visible on website)
                    </label>
                </div>
            </div>
        </div>

        <div class="metis-card" style="margin-bottom: 16px;">
            <h3 style="margin: 0 0 12px; font-size: 15px;">Destinations &amp; Collections</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label>Destinations</label>
                    @php $selectedDest = old('destinations', $tour->destinations->pluck('id')->all()); @endphp
                    @foreach($destinations as $dest)
                        <label style="font-weight: 400; display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                            <input type="checkbox" name="destinations[]" value="{{ $dest->id }}" @checked(in_array($dest->id, $selectedDest))> {{ $dest->title }}
                        </label>
                    @endforeach
                </div>
                <div class="form-field">
                    <label>Private &amp; Group Collections</label>
                    @php $selectedCols = old('collections', $tour->collections->pluck('id')->all()); @endphp
                    <div id="collectionsList" style="max-height: 220px; overflow-y: auto; border: 1px solid #e5e7eb; padding: 10px; border-radius: 8px;">
                        @foreach($collections as $col)
                            <label class="collection-item" data-group-type="{{ $col->group_type }}" style="font-weight: 400; display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                                <input type="checkbox" name="collections[]" value="{{ $col->id }}" @checked(in_array($col->id, $selectedCols))>
                                [{{ strtoupper($col->group_type) }}] {{ $col->title }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="metis-card" style="margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h3 style="margin: 0; font-size: 15px;">Daily Itinerary</h3>
                <button type="button" class="btn-sm-metis" id="addDayBtn">+ Add Day</button>
            </div>
            <div id="itineraryRows">
                @php
                    $days = old('itineraries', $tour->itineraries->map(fn ($d) => [
                        'day_title' => $d->day_title,
                        'description' => $d->description,
                        'accommodation' => $d->accommodation,
                        'meals' => $d->meals,
                    ])->all());
                    if (empty($days)) {
                        $days = [['day_title' => 'Day 1: Arrival in Lhasa', 'description' => '', 'accommodation' => 'Lhasa', 'meals' => 'None']];
                    }
                @endphp
                @foreach($days as $idx => $day)
                    <div class="itinerary-row" style="position: relative; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 36px 12px 12px; margin-bottom: 10px; background: #f9fafb;">
                        <button type="button" class="remove-day-btn" title="Remove Day" style="position: absolute; top: 8px; right: 8px; width: 24px; height: 24px; border-radius: 50%; border: none; background: #ef4444; color: #ffffff; font-size: 16px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">&times;</button>
                        <div class="form-grid">
                            <div class="form-field">
                                <label>Day Title</label>
                                <input type="text" name="itineraries[{{ $idx }}][day_title]" value="{{ $day['day_title'] ?? '' }}" class="form-control-metis">
                            </div>
                            <div class="form-field">
                                <label>Accommodation / Meals</label>
                                <div style="display: flex; gap: 8px;">
                                    <input type="text" name="itineraries[{{ $idx }}][accommodation]" value="{{ $day['accommodation'] ?? '' }}" placeholder="Accommodation" class="form-control-metis">
                                    <input type="text" name="itineraries[{{ $idx }}][meals]" value="{{ $day['meals'] ?? '' }}" placeholder="Meals" class="form-control-metis">
                                </div>
                            </div>
                            <div class="form-field full" style="margin-bottom: 0;">
                                <label>Description</label>
                                <textarea name="itineraries[{{ $idx }}][description]" rows="2" class="form-control-metis tt-rich-editor">{{ $day['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="metis-card" style="margin-bottom: 16px;">
            <div class="form-grid">
                <div class="form-field">
                    <label>What's Included (one per line)</label>
                    <textarea name="included_text" rows="5" class="form-control-metis">{{ old('included_text', implode("\n", $tour->included ?? config('tibet_tours.included', []))) }}</textarea>
                </div>
                <div class="form-field">
                    <label>What's Excluded (one per line)</label>
                    <textarea name="excluded_text" rows="5" class="form-control-metis">{{ old('excluded_text', implode("\n", $tour->excluded ?? config('tibet_tours.excluded', []))) }}</textarea>
                </div>
                <div class="form-field full">
                    <label>Important Remarks (one per line)</label>
                    <textarea name="remarks_text" rows="4" class="form-control-metis">{{ old('remarks_text', implode("\n", $tour->remarks ?? config('tibet_tours.remarks', []))) }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary-metis">Save Tour Package</button>
    </form>
@endsection

@push('scripts')
    <script>
        (function() {
            var typeSelect = document.querySelector('select[name="tour_type"]');
            var collectionItems = document.querySelectorAll('#collectionsList .collection-item');

            function filterCollections(clearHidden) {
                if (!typeSelect) return;
                var val = typeSelect.value || 'both';
                collectionItems.forEach(function(item) {
                    var matches = val === 'both' || item.getAttribute('data-group-type') === val;
                    item.style.display = matches ? 'flex' : 'none';
                    if (clearHidden && !matches) {
                        var cb = item.querySelector('input[type="checkbox"]');
                        if (cb) cb.checked = false;
                    }
                });
            }

            if (typeSelect) {
                filterCollections(false);
                typeSelect.addEventListener('change', function() {
                    filterCollections(true);
                });
            }
        })();

        var dayIdx = {{ count($days) }};
        document.getElementById('addDayBtn').addEventListener('click', function() {
            var wrap = document.getElementById('itineraryRows');
            var div = document.createElement('div');
            div.className = 'itinerary-row';
            div.style.cssText = 'position: relative; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 36px 12px 12px; margin-bottom: 10px; background: #f9fafb;';
            div.innerHTML = '<button type="button" class="remove-day-btn" title="Remove Day" style="position: absolute; top: 8px; right: 8px; width: 24px; height: 24px; border-radius: 50%; border: none; background: #ef4444; color: #ffffff; font-size: 16px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">&times;</button>'
                + '<div class="form-grid">'
                + '<div class="form-field"><label>Day Title</label><input type="text" name="itineraries[' + dayIdx + '][day_title]" class="form-control-metis" placeholder="Day ' + (dayIdx + 1) + ': ..."></div>'
                + '<div class="form-field"><label>Accommodation / Meals</label><div style="display:flex;gap:8px;"><input type="text" name="itineraries[' + dayIdx + '][accommodation]" placeholder="Accommodation" class="form-control-metis"><input type="text" name="itineraries[' + dayIdx + '][meals]" placeholder="Meals" class="form-control-metis"></div></div>'
                + '<div class="form-field full" style="margin-bottom:0;"><label>Description</label><textarea name="itineraries[' + dayIdx + '][description]" rows="2" class="form-control-metis tt-rich-editor"></textarea></div>'
                + '</div>';
            wrap.appendChild(div);
            if (window.ttInitRichEditors) window.ttInitRichEditors(div);
            dayIdx++;
        });

        document.getElementById('itineraryRows').addEventListener('click', function(e) {
            var btn = e.target.closest('.remove-day-btn');
            if (!btn) return;
            var row = btn.closest('.itinerary-row');
            if (row) row.remove();
        });
    </script>
@endpush
