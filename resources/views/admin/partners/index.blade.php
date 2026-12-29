@extends('admin.layouts.app')

@section('title', 'Partners | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Partners ({{ $partners->total() }})</h1>
            <p>Manage accreditation partner logos shown in the website footer</p>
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
        'searchPlaceholder' => 'Search partner name...',
        'bulkRoute' => route('admin.partners.bulk-destroy'),
        'bulkTarget' => 'partners-table',
    ])

    <div class="metis-card" style="overflow-x: auto;">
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
@endsection
