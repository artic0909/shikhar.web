@extends('admin.layouts.app')

@section('title', 'Private & Group Collections | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Private &amp; Group Collections ({{ $collections->count() }})</h1>
            <p>Manage Private Tours &amp; Group Tours dropdown categories and assigned packages</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.collections.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Collection</a>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Assigned Tours</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($collections as $col)
                    <tr>
                        <td><span class="pill-badge {{ $col->group_type === 'private' ? 'pill-blue' : 'pill-green' }}">{{ strtoupper($col->group_type) }}</span></td>
                        <td><strong>{{ $col->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $col->slug }}</td>
                        <td>{{ $col->tours_count }}</td>
                        <td><span class="pill-badge {{ $col->is_active ? 'pill-green' : 'pill-red' }}">{{ $col->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.collections.edit', $col) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.collections.destroy', $col) }}" onsubmit="return confirm('Delete this collection?');">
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
