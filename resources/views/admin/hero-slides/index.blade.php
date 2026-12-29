@extends('admin.layouts.app')

@section('title', 'Hero Slides | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Hero Slides ({{ $slides->total() }})</h1>
            <p>Manage home page hero banner slides</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.hero-slides.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Slide</a>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.hero-slides.index'),
        'searchPlaceholder' => 'Search slide title or subtitle...',
        'bulkRoute' => route('admin.hero-slides.bulk-destroy'),
        'bulkTarget' => 'hero-slides-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="hero-slides-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Order</th>
                    <th>Preview</th>
                    <th>Title</th>
                    <th>Subtitle</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slides as $slide)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $slide->id }}"></td>
                        <td class="tt-index-col">{{ ($slides->firstItem() ?? 1) + $loop->index }}</td>
                        <td>{{ $slide->sort_order }}</td>
                        <td><img src="{{ asset($slide->image) }}" alt="{{ $slide->title }}" style="width: 72px; height: 42px; object-fit: cover; border-radius: 6px;"></td>
                        <td><strong>{{ $slide->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $slide->subtitle }}</td>
                        <td><span class="pill-badge {{ $slide->is_active ? 'pill-green' : 'pill-red' }}">{{ $slide->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" data-confirm="Delete this hero slide? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">No hero slides found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $slides->links('admin.includes.pagination') }}
    </div>
@endsection
