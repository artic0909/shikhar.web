@extends('admin.layouts.app')

@section('title', 'Pages | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>CMS Pages ({{ $pages->count() }})</h1>
            <p>Manage About Us &amp; Tibet Guide pages</p>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Subtitle</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pages as $page)
                    <tr>
                        <td><strong>{{ $page->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $page->slug }}</td>
                        <td style="color: #6b7280;">{{ $page->subtitle }}</td>
                        <td><span class="pill-badge {{ $page->is_active ? 'pill-green' : 'pill-red' }}">{{ $page->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td><a href="{{ route('admin.pages.edit', $page) }}" class="btn-sm-metis">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
