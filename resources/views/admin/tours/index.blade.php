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

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.tours.index'),
        'searchPlaceholder' => 'Search code, title, or route...',
        'bulkRoute' => route('admin.tours.bulk-destroy'),
        'bulkTarget' => 'tours-table',
        'extraSelects' => [
            [
                'name' => 'theme_id',
                'placeholder' => 'All Trip Themes',
                'options' => $themes->pluck('title', 'id')->all(),
            ],
            [
                'name' => 'tour_type',
                'placeholder' => 'All Tour Types',
                'options' => ['both' => 'Both Private & Group', 'private' => 'Private Only', 'group' => 'Group Only'],
            ],
            [
                'name' => 'featured_section',
                'placeholder' => 'All Home Sections',
                'options' => [
                    'featured' => 'Featured Tours',
                    'kailash' => 'Kailash & Treks',
                    'signature' => 'Signature Tours',
                ],
            ],
        ],
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="tours-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Code</th>
                    <th>Package Title</th>
                    <th>Theme</th>
                    <th>Duration</th>
                    <th>Days</th>
                    <th>Home Section</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tours as $tour)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $tour->id }}"></td>
                        <td class="tt-index-col">{{ ($tours->firstItem() ?? 1) + $loop->index }}</td>
                        <td><strong>{{ $tour->code }}</strong></td>
                        <td>{{ $tour->title }}</td>
                        <td>{{ $tour->tripTheme?->title ?? '—' }}</td>
                        <td>{{ $tour->duration }}</td>
                        <td>{{ $tour->itineraries_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.tours.featured-section', $tour) }}">
                                @csrf @method('PATCH')
                                <select name="featured_section" onchange="this.form.submit()" class="form-control-metis" style="padding: 4px 8px; font-size: 12px; min-width: 145px;">
                                    <option value="">— None —</option>
                                    <option value="featured" @selected($tour->featured_section === 'featured')>Featured Tours</option>
                                    <option value="kailash" @selected($tour->featured_section === 'kailash')>Kailash &amp; Treks</option>
                                    <option value="signature" @selected($tour->featured_section === 'signature')>Signature Tours</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <span class="pill-badge {{ $tour->is_active ? 'pill-green' : 'pill-red' }}">
                                {{ $tour->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="btn-sm-metis">Edit</a>
                                <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" data-confirm="Delete this tour package? This cannot be undone.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" style="text-align: center; color: #6b7280; padding: 24px;">No tour packages found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $tours->links('admin.includes.pagination') }}
    </div>
@endsection
