@extends('admin.layouts.app')

@section('title', ($testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial') . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div><h1>{{ $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial' }}</h1></div>
        <div class="head-actions"><a href="{{ route('admin.testimonials.index') }}" class="btn-sm-metis">&larr; Back</a></div>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="metis-card">
        @csrf
        @if($testimonial->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-field">
                <label>Type *</label>
                <select name="type" class="form-control-metis">
                    <option value="client_feedback" @selected(old('type', $testimonial->type) === 'client_feedback')>Client Feedback</option>
                    <option value="video_feedback" @selected(old('type', $testimonial->type) === 'video_feedback')>Video Feedback</option>
                    <option value="travel_story" @selected(old('type', $testimonial->type) === 'travel_story')>Travel Story</option>
                    <option value="tripadvisor" @selected(old('type', $testimonial->type) === 'tripadvisor')>Tripadvisor Review</option>
                </select>
            </div>
            <div class="form-field">
                <label>Linked Tour (Optional)</label>
                <select name="tour_id" class="form-control-metis">
                    <option value="">— None —</option>
                    @foreach($tours as $tour)
                        <option value="{{ $tour->id }}" @selected((string) old('tour_id', $testimonial->tour_id) === (string) $tour->id)>{{ $tour->code }} — {{ $tour->short_title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label>Author Name *</label>
                <input type="text" name="author_name" value="{{ old('author_name', $testimonial->author_name) }}" class="form-control-metis" required>
            </div>
            <div class="form-field">
                <label>Title / Headline</label>
                <input type="text" name="title" value="{{ old('title', $testimonial->title) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Country / Tag</label>
                <input type="text" name="country" value="{{ old('country', $testimonial->country) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Date Label (e.g., October 2026)</label>
                <input type="text" name="date_label" value="{{ old('date_label', $testimonial->date_label) }}" class="form-control-metis">
            </div>
            <div class="form-field full">
                <label>Quote / Story Excerpt *</label>
                <textarea name="quote" rows="4" class="form-control-metis" required>{{ old('quote', $testimonial->quote) }}</textarea>
            </div>
            <div class="form-field">
                <label>Image Path</label>
                <input type="text" name="image" value="{{ old('image', $testimonial->image) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Upload Image</label>
                <input type="file" name="image_file" class="form-control-metis" accept="image/*">
            </div>
            <div class="form-field">
                <label>Video URL (for Video Feedback)</label>
                <input type="text" name="video_url" value="{{ old('video_url', $testimonial->video_url) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Duration / Read Time</label>
                <div style="display: flex; gap: 8px;">
                    <input type="text" name="duration" value="{{ old('duration', $testimonial->duration) }}" placeholder="03:45" class="form-control-metis">
                    <input type="text" name="read_time" value="{{ old('read_time', $testimonial->read_time) }}" placeholder="5 min read" class="form-control-metis">
                </div>
            </div>
            <div class="form-field">
                <label>Rating (1-5)</label>
                <input type="number" name="rating" value="{{ old('rating', $testimonial->rating ?? 5) }}" min="1" max="5" class="form-control-metis">
            </div>
            <div class="form-field" style="display: flex; align-items: center; padding-top: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; margin: 0;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active))> Active
                </label>
            </div>
        </div>
        <button type="submit" class="btn-primary-metis">Save Testimonial</button>
    </form>
@endsection
