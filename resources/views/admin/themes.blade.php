@extends('admin.layouts.app')

@section('title', 'Trip Themes | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Trip Themes ({{ count($themes) }})</h1>
            <p>Manage Tibet trip theme categories</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('themes.index') }}" target="_blank" class="btn-primary-metis">
                <i class="fa fa-external-link"></i> View Public Themes
            </a>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Theme Name</th>
                    <th>Slug</th>
                    <th>Tours</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($themes as $theme)
                    <tr>
                        <td><strong>{{ $theme['title'] }}</strong></td>
                        <td style="color: #6b7280;">{{ $theme['slug'] }}</td>
                        <td>{{ $theme['tour_count'] ?? 0 }}</td>
                        <td>
                            <a href="{{ route('themes.show', $theme['slug']) }}" target="_blank" style="color: #2563eb; text-decoration: none;">Open Page</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
