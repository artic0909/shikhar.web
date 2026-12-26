@extends('admin.layouts.app')

@section('title', 'Trip Themes | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Trip Themes ({{ $themes->count() }})</h1>
            <p>Create, edit, or remove Tibet trip themes</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.themes.create') }}" class="btn-primary-metis"><i class="fa fa-plus"></i> Add Theme</a>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Theme Name</th>
                    <th>Slug</th>
                    <th>Tours</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($themes as $theme)
                    <tr>
                        <td>{{ $theme->sort_order }}</td>
                        <td><strong>{{ $theme->title }}</strong></td>
                        <td style="color: #6b7280;">{{ $theme->slug }}</td>
                        <td>{{ $theme->tours_count }}</td>
                        <td><span class="pill-badge {{ $theme->is_active ? 'pill-green' : 'pill-red' }}">{{ $theme->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.themes.edit', $theme) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}" onsubmit="return confirm('Delete this theme?');">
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
