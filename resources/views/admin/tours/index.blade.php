@extends('admin.layouts.app')

@section('title', 'Tour Packages | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tour Packages ({{ $tours->total() }})</h1>
            <p>Manage tours, daily itineraries, destinations, and collections</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('admin.tours.create') }}" class="btn-primary-metis">
                <i class="fa fa-plus"></i> Add Tour
            </a>
        </div>
    </div>

    <div class="metis-card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.tours.index') }}" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, title, or route..." class="form-control-metis" style="max-width: 260px;">
            <select name="theme_id" class="form-control-metis" style="max-width: 220px;">
                <option value="">All Trip Themes</option>
                @foreach($themes as $theme)
                    <option value="{{ $theme->id }}" @selected((string) request('theme_id') === (string) $theme->id)>{{ $theme->title }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary-metis">Filter</button>
            <a href="{{ route('admin.tours.index') }}" class="btn-sm-metis">Reset</a>
        </form>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Package Title</th>
                    <th>Theme</th>
                    <th>Duration</th>
                    <th>Days</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tours as $tour)
                    <tr>
                        <td><strong>{{ $tour->code }}</strong></td>
                        <td>{{ $tour->title }}</td>
                        <td>{{ $tour->tripTheme?->title ?? '—' }}</td>
                        <td>{{ $tour->duration }}</td>
                        <td>{{ $tour->itineraries_count }}</td>
                        <td>
                            <span class="pill-badge {{ $tour->is_active ? 'pill-green' : 'pill-red' }}">
                                {{ $tour->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" onsubmit="return confirm('Delete this tour?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $tours->links('admin.includes.pagination') }}
    </div>
@endsection
