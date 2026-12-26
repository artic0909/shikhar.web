@extends('admin.layouts.app')

@section('title', 'Destinations | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Destinations ({{ $destinations->count() }})</h1>
            <p>Manage Tibet regions shown on the Destinations page and header</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.destinations.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Destination</a>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Title</th>
                    <th>Subtitle</th>
                    <th>Tours</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($destinations as $dest)
                    <tr>
                        <td>{{ $dest->sort_order }}</td>
                        <td><strong>{{ $dest->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $dest->subtitle }}</td>
                        <td>{{ $dest->tours_count }}</td>
                        <td><span class="pill-badge {{ $dest->is_active ? 'pill-green' : 'pill-red' }}">{{ $dest->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.destinations.edit', $dest) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.destinations.destroy', $dest) }}" onsubmit="return confirm('Delete this destination?');">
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
