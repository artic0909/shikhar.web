@extends('admin.layouts.app')

@section('title', 'Pages | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>CMS Pages ({{ $pages->total() }})</h1>
            <p>Manage About Us &amp; Tibet Guide pages</p>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.pages.index'),
        'searchPlaceholder' => 'Search page title or slug...',
        'bulkRoute' => route('admin.pages.bulk-destroy'),
        'bulkTarget' => 'pages-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="pages-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Subtitle</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $page->id }}"></td>
                        <td class="tt-index-col">{{ ($pages->firstItem() ?? 1) + $loop->index }}</td>
                        <td><strong>{{ $page->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $page->slug }}</td>
                        <td style="color: #6b7280;">{{ $page->subtitle }}</td>
                        <td><span class="pill-badge {{ $page->is_active ? 'pill-green' : 'pill-red' }}">{{ $page->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td><a href="{{ route('admin.pages.edit', $page) }}" class="btn-sm-metis">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; color: #6b7280; padding: 24px;">No pages found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $pages->links('admin.includes.pagination') }}
    </div>
@endsection
