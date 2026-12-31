@extends('admin.layouts.app')

@section('title', 'Destinations | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Destinations ({{ $destinations->total() }})</h1>
            <p>Manage Tibet regions — top 3 active destinations by Sort Order appear in &ldquo;Discover Tibet&rsquo;s Sacred Regions&rdquo; on Home Page</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.destinations.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Destination</a>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.destinations.index'),
        'searchPlaceholder' => 'Search destination title or subtitle...',
        'bulkRoute' => route('admin.destinations.bulk-destroy'),
        'bulkTarget' => 'destinations-table',
    ])

    @php
        $homeDestIds = \App\Models\Destination::where('is_active', true)->orderBy('sort_order')->orderBy('id')->take(3)->pluck('id')->all();
    @endphp
    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="destinations-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Order</th>
                    <th>Title</th>
                    <th>Subtitle</th>
                    <th>Tours</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinations as $dest)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $dest->id }}"></td>
                        <td class="tt-index-col">{{ ($destinations->firstItem() ?? 1) + $loop->index }}</td>
                        <td>{{ $dest->sort_order }}</td>
                        <td>
                            <strong>{{ $dest->title }}</strong>
                            @if(in_array($dest->id, $homeDestIds, true))
                                <span class="pill-badge pill-blue" style="margin-left: 6px;">Home Top 3</span>
                            @endif
                        </td>
                        <td style="color: #6b7280;">{{ $dest->subtitle }}</td>
                        <td>{{ $dest->tours_count }}</td>
                        <td><span class="pill-badge {{ $dest->is_active ? 'pill-green' : 'pill-red' }}">{{ $dest->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.destinations.edit', $dest) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.destinations.destroy', $dest) }}" data-confirm="Delete this destination? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">No destinations found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $destinations->links('admin.includes.pagination') }}
    </div>
@endsection
