@extends('admin.layouts.app')

@section('title', 'Hero Slides | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Hero Slides ({{ $slides->count() }})</h1>
            <p>Manage home page hero banner slides</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.hero-slides.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Slide</a>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Preview</th>
                    <th>Title</th>
                    <th>Subtitle</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($slides as $slide)
                    <tr>
                        <td>{{ $slide->sort_order }}</td>
                        <td><img src="{{ asset($slide->image) }}" alt="{{ $slide->title }}" style="width: 72px; height: 42px; object-fit: cover; border-radius: 6px;"></td>
                        <td><strong>{{ $slide->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $slide->subtitle }}</td>
                        <td><span class="pill-badge {{ $slide->is_active ? 'pill-green' : 'pill-red' }}">{{ $slide->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Delete this slide?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
