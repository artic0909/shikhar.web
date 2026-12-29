@extends('admin.layouts.app')

@php
    $currentMeta = $activeType && isset($typesMeta[$activeType]) ? $typesMeta[$activeType] : null;
    $headingTitle = $currentMeta ? $currentMeta['label'] : 'All Testimonials';
    $headingSubtitle = $currentMeta ? $currentMeta['subtitle'] : 'Manage Client Feedback, Video Feedback, Travel Stories & Tripadvisor Reviews';
    $addLabel = $currentMeta ? 'Add ' . $currentMeta['singular'] : 'Add Testimonial';
@endphp

@section('title', $headingTitle . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $headingTitle }} ({{ $testimonials->total() }})</h1>
            <p>{{ $headingSubtitle }}</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.testimonials.create', $activeType ? ['type' => $activeType] : []) }}" class="btn-primary-metis"><i class="fa fa-plus"></i> {{ $addLabel }}</a>
        </div>
    </div>

    <div class="metis-card" style="margin-bottom: 12px;">
        <div class="action-links">
            <a href="{{ route('admin.testimonials.index') }}" class="btn-sm-metis" style="{{ !request('type') ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">All ({{ $typeCounts['all'] }})</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'client_feedback']) }}" class="btn-sm-metis" style="{{ request('type') === 'client_feedback' ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">Client Feedback ({{ $typeCounts['client_feedback'] }})</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'video_feedback']) }}" class="btn-sm-metis" style="{{ request('type') === 'video_feedback' ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">Video Feedback ({{ $typeCounts['video_feedback'] }})</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'travel_story']) }}" class="btn-sm-metis" style="{{ request('type') === 'travel_story' ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">Travel Stories ({{ $typeCounts['travel_story'] }})</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'tripadvisor']) }}" class="btn-sm-metis" style="{{ request('type') === 'tripadvisor' ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">Tripadvisor ({{ $typeCounts['tripadvisor'] }})</a>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.testimonials.index'),
        'resetUrl' => route('admin.testimonials.index', $activeType ? ['type' => $activeType] : []),
        'hiddenParams' => ['type' => $activeType],
        'searchPlaceholder' => 'Search author, title, quote...',
        'bulkRoute' => route('admin.testimonials.bulk-destroy'),
        'bulkTarget' => 'testimonials-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="testimonials-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Photo</th>
                    <th>Type</th>
                    <th>Author</th>
                    <th>Title / Tag</th>
                    <th>Rating</th>
                    <th>Linked Tour</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $item)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $item->id }}"></td>
                        <td class="tt-index-col">{{ ($testimonials->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            @if($item->image)
                                <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset($item->image) }}" alt="{{ $item->author_name }}" style="width: 44px; height: 34px; object-fit: cover; border-radius: 5px;">
                            @else
                                <span style="color: #9ca3af; font-size: 12px;">—</span>
                            @endif
                        </td>
                        <td><span class="pill-badge pill-blue">{{ str_replace('_', ' ', ucfirst($item->type)) }}</span></td>
                        <td><strong>{{ $item->author_name }}</strong><br><span style="font-size: 12px; color: #6b7280;">{{ $item->country }}</span></td>
                        <td>
                            {{ $item->title ?: \Illuminate\Support\Str::limit($item->quote, 45) }}
                            @if(!empty($item->gallery_images) && count($item->gallery_images) > 0)
                                <span class="pill-badge pill-blue" style="margin-left: 4px;">+{{ count($item->gallery_images) }} imgs</span>
                            @endif
                        </td>
                        <td>{{ str_repeat('★', (int) ($item->rating ?? 5)) }}</td>
                        <td>{{ $item->tour?->short_title ?? '—' }}</td>
                        <td><span class="pill-badge {{ $item->is_active ? 'pill-green' : 'pill-red' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.testimonials.edit', $item) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" data-confirm="Delete this testimonial? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" style="text-align: center; color: #6b7280; padding: 24px;">No testimonials found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $testimonials->links('admin.includes.pagination') }}
    </div>
@endsection
