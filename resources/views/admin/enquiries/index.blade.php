@extends('admin.layouts.app')

@section('title', 'Enquiries | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Enquiries ({{ $enquiries->total() }})</h1>
            <p>Manage traveler permit &amp; tour requests</p>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.enquiries.index'),
        'searchPlaceholder' => 'Search name, email, phone, message...',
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
                    <th>Tour / Source</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enq)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $enq->id }}"></td>
                        <td class="tt-index-col">{{ ($enquiries->firstItem() ?? 1) + $loop->index }}</td>
                        <td><strong>{{ $enq->full_name }}</strong><br><span style="font-size: 12px; color: #6b7280;">{{ $enq->country }}</span></td>
                        <td>{{ $enq->email }}<br><span style="font-size: 12px; color: #6b7280;">{{ $enq->phone }}</span></td>
                        <td>{{ $enq->tour?->short_title ?? 'General' }}<br><span style="font-size: 11px; color: #6b7280;">{{ $enq->source }}</span></td>
                        <td style="max-width: 280px;">{{ $enq->message }}</td>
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
                    <tr><td colspan="8" style="text-align: center; color: #6b7280; padding: 24px;">No enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $enquiries->links('admin.includes.pagination') }}
    </div>
@endsection
