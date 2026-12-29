@extends('admin.layouts.app')

@section('title', 'Partners & Newsletter | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Partners &amp; Newsletter</h1>
            <p>Manage accreditation partner logos and newsletter subscribers</p>
        </div>
    </div>

    <div class="metis-card" style="margin-bottom: 16px;">
        <h2 style="margin: 0 0 12px; font-size: 15px;">Add Partner Logo</h2>
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.partners.store') }}" class="form-grid">
            @csrf
            <div class="form-field">
                <label>Partner Name *</label>
                <input type="text" name="name" class="form-control-metis" required>
            </div>
            <div class="form-field">
                <label>Upload Logo(s) — Multiple Supported</label>
                <input type="file" name="image_files[]" class="form-control-metis" accept="image/*" multiple>
            </div>
            <div class="form-field">
                <button type="submit" class="btn-primary-metis">Add Partner</button>
            </div>
        </form>
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.partners.index'),
        'searchParam' => 'partner_search',
        'statusParam' => 'partner_status',
        'perPageParam' => 'partner_per_page',
        'searchPlaceholder' => 'Search partner name...',
        'bulkRoute' => route('admin.partners.bulk-destroy'),
        'bulkTarget' => 'partners-table',
    ])

    <div class="metis-card" style="margin-bottom: 16px; overflow-x: auto;">
        <h2 style="margin: 0 0 12px; font-size: 15px;">Partners ({{ $partners->total() }})</h2>
        <table class="metis-table" data-bulk-table="partners-table">
            <thead>
                <tr>
                    <th class="tt-check-col"><input type="checkbox" class="tt-select-all"></th>
                    <th class="tt-index-col">#</th>
                    <th>Logo</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($partners as $partner)
                    <tr>
                        <td class="tt-check-col"><input type="checkbox" class="tt-row-check" value="{{ $partner->id }}"></td>
                        <td class="tt-index-col">{{ ($partners->firstItem() ?? 1) + $loop->index }}</td>
                        <td><img src="{{ asset($partner->image) }}" alt="{{ $partner->name }}" style="height: 36px; width: auto;"></td>
                        <td><strong>{{ $partner->name }}</strong></td>
                        <td><span class="pill-badge {{ $partner->is_active ? 'pill-green' : 'pill-red' }}">{{ $partner->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" data-confirm="Remove this partner logo?" data-confirm-ok="Yes, Remove">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-sm-metis btn-sm-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align: center; color: #6b7280; padding: 24px;">No partners found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $partners->links('admin.includes.pagination') }}
    </div>

    @include('admin.includes.table-toolbar', [
        'action' => route('admin.partners.index'),
        'searchParam' => 'sub_search',
        'perPageParam' => 'sub_per_page',
        'showStatusFilter' => false,
        'searchPlaceholder' => 'Search subscriber email...',
        'bulkRoute' => route('admin.subscribers.bulk-destroy'),
        'bulkTarget' => 'subscribers-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
        <h2 style="margin: 0 0 12px; font-size: 15px;">Newsletter Subscribers ({{ $subscribers->total() }})</h2>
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
                        <td>{{ $sub->email }}</td>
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
