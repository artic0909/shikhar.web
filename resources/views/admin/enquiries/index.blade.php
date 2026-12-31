@extends('admin.layouts.app')

@section('title', 'Enquiries | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>
                {{ $activeSource && isset($sources[$activeSource]) ? $sources[$activeSource] . ' Enquiries' : 'All Enquiries' }}
                ({{ $enquiries->total() }})
            </h1>
            <p>Track traveler enquiries separately by origin (Private Tour, Group Tour, Trip Theme, Destination, Quick Enquiry &amp; more)</p>
        </div>
    </div>

    <div class="metis-card" style="margin-bottom: 12px;">
        <div class="action-links" style="flex-wrap: wrap;">
            <a href="{{ route('admin.enquiries.index') }}" class="btn-sm-metis" style="{{ !$activeSource ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">
                All ({{ $sourceCounts['all'] ?? 0 }})
            </a>
            @foreach($sources as $sKey => $sLabel)
                <a href="{{ route('admin.enquiries.index', ['source' => $sKey]) }}" class="btn-sm-metis" style="{{ $activeSource === $sKey ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : '' }}">
                    {{ $sLabel }} ({{ $sourceCounts[$sKey] ?? 0 }})
                </a>
            @endforeach
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.enquiries.index'),
        'resetUrl' => route('admin.enquiries.index', $activeSource ? ['source' => $activeSource] : []),
        'hiddenParams' => ['source' => $activeSource],
        'searchPlaceholder' => 'Search name, email, phone, origin, message...',
        'bulkRoute' => route('admin.enquiries.bulk-destroy'),
        'bulkTarget' => 'enquiries-table',
        'showStatusFilter' => false,
        'extraSelects' => [
            [
                'name' => 'status',
                'placeholder' => 'All Statuses',
                'options' => [
                    'new' => 'New',
                    'in_progress' => 'In Progress',
                    'confirmed' => 'Confirmed',
                    'closed' => 'Closed',
                ],
            ],
        ],
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="enquiries-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Traveler</th>
                    <th>Contact</th>
                    <th>Source &amp; Origin</th>
                    <th>Selected Tour</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enq)
                    @php
                        $srcKey = $enq->source === 'quick' ? 'quick_enquiry' : ($enq->source === 'custom_tour' ? 'customise_tour' : $enq->source);
                        $srcLabel = $sources[$srcKey] ?? ucfirst(str_replace('_', ' ', (string) $enq->source));
                    @endphp
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $enq->id }}"></td>
                        <td class="tt-index-col">{{ ($enquiries->firstItem() ?? 1) + $loop->index }}</td>
                        <td><strong>{{ $enq->full_name }}</strong><br><span style="font-size: 12px; color: #6b7280;">{{ $enq->country }}</span></td>
                        <td>{{ $enq->email }}<br><span style="font-size: 12px; color: #6b7280;">{{ $enq->phone }}</span></td>
                        <td>
                            <span class="pill-badge pill-blue">{{ $srcLabel }}</span>
                            @if($enq->origin_detail)
                                <div style="font-size: 11.5px; color: #4b5563; margin-top: 4px;">{{ $enq->origin_detail }}</div>
                            @endif
                        </td>
                        <td>
                            @if($enq->tour)
                                <strong>{{ $enq->tour->code }}</strong><br>
                                <span style="font-size: 12px; color: #6b7280;">{{ $enq->tour->short_title }}</span>
                            @else
                                <span style="color: #9ca3af;">General</span>
                            @endif
                        </td>
                        <td style="max-width: 260px;">{{ $enq->message }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.enquiries.status', $enq) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-control-metis" style="padding: 4px 8px; font-size: 12px;">
                                    @foreach(['new', 'in_progress', 'confirmed', 'closed'] as $st)
                                        <option value="{{ $st }}" @selected($enq->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.enquiries.destroy', $enq) }}" data-confirm="Delete this enquiry? This cannot be undone.">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align: center; color: #6b7280; padding: 24px;">No enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $enquiries->links('admin.includes.pagination') }}
    </div>
@endsection
