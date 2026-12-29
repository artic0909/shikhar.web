@extends('admin.layouts.app')

@section('title', ($slide->exists ? 'Edit Slide' : 'Add Slide') . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div><h1>{{ $slide->exists ? 'Edit Hero Slide' : 'Add Hero Slide' }}</h1></div>
        <div class="head-actions"><a href="{{ route('admin.hero-slides.index') }}" class="btn-sm-metis">&larr; Back</a></div>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}" class="metis-card">
        @csrf
        @if($slide->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-field">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $slide->title) }}" class="form-control-metis" required>
            </div>
            <div class="form-field">
                <label>Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $slide->subtitle) }}" class="form-control-metis">
            </div>
            <div class="form-field full">
                <label>Highlight Text</label>
                <input type="text" name="highlight_text" value="{{ old('highlight_text', $slide->highlight_text) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Button Label</label>
                <input type="text" name="button_label" value="{{ old('button_label', $slide->button_label) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Button URL</label>
                <input type="text" name="button_url" value="{{ old('button_url', $slide->button_url) }}" class="form-control-metis">
            </div>
            <input type="hidden" name="image" value="{{ old('image', $slide->image) }}">
            <div class="form-field">
                <label>Upload Slide Image</label>
                <input type="file" name="image_file" class="form-control-metis" accept="image/*">
                @if($slide->image)
                    <div style="margin-top: 8px;">
                        <img src="{{ str_starts_with($slide->image, 'http') ? $slide->image : asset($slide->image) }}" alt="{{ $slide->title }}" style="height: 64px; width: 112px; object-fit: cover; border-radius: 6px; border: 1px solid #d1d5db;">
                    </div>
                @endif
            </div>
            <div class="form-field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order ?? 0) }}" class="form-control-metis">
            </div>
            <div class="form-field" style="display: flex; align-items: center; padding-top: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; margin: 0;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active))> Active
                </label>
            </div>
        </div>
        <button type="submit" class="btn-primary-metis">Save Hero Slide</button>
    </form>
@endsection
