@extends('admin.layouts.app')

@section('title', 'Testimonials | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Testimonials ({{ $testimonials->count() }})</h1>
            <p>Manage Client Feedback, Video Feedback, Travel Stories &amp; Tripadvisor Reviews</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.testimonials.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Testimonial</a>
        </div>
    </div>

    <div class="metis-card" style="margin-bottom: 16px;">
        <div class="action-links">
            <a href="{{ route('admin.testimonials.index') }}" class="btn-sm-metis">All</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'client_feedback']) }}" class="btn-sm-metis">Client Feedback</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'video_feedback']) }}" class="btn-sm-metis">Video Feedback</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'travel_story']) }}" class="btn-sm-metis">Travel Stories</a>
            <a href="{{ route('admin.testimonials.index', ['type' => 'tripadvisor']) }}" class="btn-sm-metis">Tripadvisor</a>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Author</th>
                    <th>Title / Tag</th>
                    <th>Linked Tour</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($testimonials as $item)
                    <tr>
                        <td><span class="pill-badge pill-blue">{{ str_replace('_', ' ', ucfirst($item->type)) }}</span></td>
                        <td><strong>{{ $item->author_name }}</strong><br><span style="font-size: 12px; color: #6b7280;">{{ $item->country }}</span></td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->tour?->short_title ?? '—' }}</td>
                        <td><span class="pill-badge {{ $item->is_active ? 'pill-green' : 'pill-red' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.testimonials.edit', $item) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('Delete this testimonial?');">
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
