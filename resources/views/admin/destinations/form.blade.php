@extends('admin.layouts.app')

@section('title', ($destination->exists ? 'Edit Destination' : 'Add Destination') . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div><h1>{{ $destination->exists ? 'Edit Destination: ' . $destination->title : 'Add Destination' }}</h1></div>
        <div class="head-actions"><a href="{{ route('admin.destinations.index') }}" class="btn-sm-metis">&larr; Back</a></div>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $destination->exists ? route('admin.destinations.update', $destination) : route('admin.destinations.store') }}" class="metis-card">
        @csrf
        @if($destination->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-field">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $destination->title) }}" class="form-control-metis" required>
            </div>
            <div class="form-field">
                <label>Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $destination->slug) }}" class="form-control-metis">
            </div>
            <div class="form-field full">
                <label>Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $destination->subtitle) }}" class="form-control-metis">
            </div>
            <div class="form-field full">
                <label>Description</label>
                <textarea name="description" rows="3" class="form-control-metis">{{ old('description', $destination->description) }}</textarea>
            </div>
            <div class="form-field">
                <label>Image Path</label>
                <input type="text" name="image" value="{{ old('image', $destination->image) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Upload Image</label>
                <input type="file" name="image_file" class="form-control-metis" accept="image/*">
            </div>
            <div class="form-field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $destination->sort_order ?? 0) }}" class="form-control-metis">
            </div>
            <div class="form-field" style="display: flex; align-items: center; padding-top: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; margin: 0;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $destination->is_active))> Active
                </label>
            </div>
        </div>
        <button type="submit" class="btn-primary-metis">Save Destination</button>
    </form>
@endsection
