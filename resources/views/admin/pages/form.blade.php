@extends('admin.layouts.app')

@section('title', 'Edit Page | Tibet Admin')

@section('content')
    <div class="page-head">
        <div><h1>Edit Page: {{ $page->title }}</h1></div>
        <div class="head-actions"><a href="{{ route('admin.pages.home') }}" class="btn-sm-metis">Home Page Sections</a></div>
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="metis-card">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-field">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $page->title) }}" class="form-control-metis" required>
            </div>
            <div class="form-field">
                <label>Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}" class="form-control-metis">
            </div>
            <div class="form-field full">
                <label>Content *</label>
                <textarea name="content" rows="8" class="form-control-metis tt-rich-editor" required>{{ old('content', $page->content) }}</textarea>
            </div>
            <div class="form-field">
                <label>Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Meta Description</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label style="display: flex; align-items: center; gap: 8px; margin: 0;">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active))> Active
                </label>
            </div>
        </div>
        <button type="submit" class="btn-primary-metis">Update Page</button>
    </form>
@endsection
