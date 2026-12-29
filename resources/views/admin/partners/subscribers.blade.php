@extends('admin.layouts.app')

@section('title', 'Newsletter Subscribers | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Newsletter Subscribers ({{ $subscribers->total() }})</h1>
            <p>Manage newsletter email subscriptions from the website</p>
        </div>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.subscribers.index'),
        'showStatusFilter' => false,
        'searchPlaceholder' => 'Search subscriber email...',
        'bulkRoute' => route('admin.subscribers.bulk-destroy'),
        'bulkTarget' => 'subscribers-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <table class="metis-table" data-bulk-table="subscribers-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Email</th>
                    <th>Subscribed At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscribers as $sub)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $sub->id }}"></td>
                        <td class="tt-index-col">{{ ($subscribers->firstItem() ?? 1) + $loop->index }}</td>
                        <td><strong>{{ $sub->email }}</strong></td>
                        <td>{{ $sub->subscribed_at?->format('M d, Y') ?? '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.subscribers.destroy', $sub) }}" data-confirm="Remove this newsletter subscriber?" data-confirm-ok="Yes, Remove">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; color: #6b7280; padding: 24px;">No subscribers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $subscribers->links('admin.includes.pagination') }}
    </div>
@endsection
