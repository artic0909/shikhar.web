@extends('admin.layouts.app')

@section('title', 'Trip Themes | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Trip Themes ({{ $themes->total() }})</h1>
            <p>Create, edit, or remove Tibet trip themes</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.themes.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Theme</a>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.themes.index'),
        'searchPlaceholder' => 'Search theme name or slug...',
        'bulkRoute' => route('admin.themes.bulk-destroy'),
        'bulkTarget' => 'themes-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="themes-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Order</th>
                    <th>Theme Name</th>
                    <th>Slug</th>
                    <th>Tours</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($themes as $theme)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $theme->id }}"></td>
                        <td class="tt-index-col">{{ ($themes->firstItem() ?? 1) + $loop->index }}</td>
                        <td>{{ $theme->sort_order }}</td>
                        <td><strong>{{ $theme->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $theme->slug }}</td>
                        <td>{{ $theme->tours_count }}</td>
                        <td><span class="pill-badge {{ $theme->is_active ? 'pill-green' : 'pill-red' }}">{{ $theme->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.themes.edit', $theme) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}" data-confirm="Delete this trip theme? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">No trip themes found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $themes->links('admin.includes.pagination') }}
    </div>
@endsection
