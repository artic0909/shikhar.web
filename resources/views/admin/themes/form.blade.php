@extends('admin.layouts.app')

@section('title', ($theme->exists ? 'Edit Theme' : 'Add Theme') . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $theme->exists ? 'Edit Theme: ' . $theme->title : 'Add Trip Theme' }}</h1>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.themes.index') }}" class="btn-sm-metis">&larr; Back</a>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $theme->exists ? route('admin.themes.update', $theme) : route('admin.themes.store') }}" class="metis-card">
        @csrf
        @if($theme->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-field">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $theme->title) }}" class="form-control-metis" required>
            </div>
            <div class="form-field">
                <label>Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $theme->slug) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Image Path</label>
                <input type="text" name="image" value="{{ old('image', $theme->image) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Upload Image</label>
                <input type="file" name="image_file" class="form-control-metis" accept="image/*">
            </div>
            <div class="form-field full">
                <label>Short Description</label>
                <textarea name="description" rows="2" class="form-control-metis">{{ old('description', $theme->description) }}</textarea>
            </div>
            <div class="form-field full">
                <label>Introduction</label>
                <textarea name="intro" rows="3" class="form-control-metis">{{ old('intro', $theme->intro) }}</textarea>
            </div>
            <div class="form-field full">
                <label>Read More Text (HTML allowed)</label>
                <textarea name="moretext" rows="4" class="form-control-metis">{{ old('moretext', $theme->moretext) }}</textarea>
            </div>
            <div class="form-field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $theme->sort_order ?? 0) }}" class="form-control-metis">
            </div>
            <div class="form-field" style="display: flex; align-items: center; padding-top: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; margin: 0;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $theme->is_active))> Active
                </label>
            </div>
        </div>
        <button type="submit" class="btn-primary-metis">Save Theme</button>
    </form>
@endsection
