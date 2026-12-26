@extends('admin.layouts.app')

@section('title', 'Tour Packages | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tour Packages ({{ count($tours) }})</h1>
            <p>All Tibet itineraries synced from theme dossiers</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('tours.index') }}" target="_blank" class="btn-primary-metis">
                <i class="fa fa-external-link"></i> View Public List
            </a>
        </div>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Package Title</th>
                    <th>Theme</th>
                    <th>Duration</th>
                    <th>Route</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tours as $tour)
                    <tr>
                        <td><strong>{{ $tour['code'] }}</strong></td>
                        <td>
                            <a href="{{ route('tours.show', $tour['slug']) }}" target="_blank" style="color: #2563eb; text-decoration: none; font-weight: 500;">
                                {{ $tour['title'] }}
                            </a>
                        </td>
                        <td>{{ $tour['theme'] }}</td>
                        <td>{{ $tour['duration'] }}</td>
                        <td style="color: #6b7280;">{{ $tour['route'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
