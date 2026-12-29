@extends('admin.layouts.app')

@php
    $pageLabel = match ($activeGroupType ?? null) {
        'private' => 'Private Tours',
        'group' => 'Group Tours',
        default => 'Private & Group Collections',
    };
    $addBtnLabel = match ($activeGroupType ?? null) {
        'private' => 'Add Private Tour',
        'group' => 'Add Group Tour',
        default => 'Add Collection',
    };
@endphp

@section('title', $pageLabel . ' | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $pageLabel }} ({{ $collections->total() }})</h1>
            <p>Manage Private Tours &amp; Group Tours dropdown categories and assigned packages</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.collections.create', $activeGroupType ? ['group_type' => $activeGroupType] : []) }}" class="btn-primary-metis"><i class="fa fa-plus"></i> {{ $addBtnLabel }}</a>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.collections.index'),
        'resetUrl' => route('admin.collections.index', $activeGroupType ? ['group_type' => $activeGroupType] : []),
        'hiddenParams' => ['group_type' => $activeGroupType],
        'searchPlaceholder' => 'Search title or slug...',
        'bulkRoute' => route('admin.collections.bulk-destroy'),
        'bulkTarget' => 'collections-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="collections-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Assigned Tours</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($collections as $col)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $col->id }}"></td>
                        <td class="tt-index-col">{{ ($collections->firstItem() ?? 1) + $loop->index }}</td>
                        <td><span class="pill-badge {{ $col->group_type === 'private' ? 'pill-blue' : 'pill-green' }}">{{ strtoupper($col->group_type) }}</span></td>
                        <td><strong>{{ $col->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $col->slug }}</td>
                        <td>{{ $col->tours_count }}</td>
                        <td><span class="pill-badge {{ $col->is_active ? 'pill-green' : 'pill-red' }}">{{ $col->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.collections.edit', $col) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.collections.destroy', $col) }}" data-confirm="Delete this collection? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">No collections found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $collections->links('admin.includes.pagination') }}
    </div>
@endsection
