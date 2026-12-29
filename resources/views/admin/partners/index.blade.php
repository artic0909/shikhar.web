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

    <div class="metis-card" style="margin-bottom: 16px; overflow-x: auto;">
        <h2 style="margin: 0 0 12px; font-size: 15px;">Partners ({{ $partners->count() }})</h2>
        <table class="metis-table">
            <thead>
                <tr><th>Logo</th><th>Name</th><th>Path</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach($partners as $partner)
                    <tr>
                        <td><img src="{{ asset($partner->image) }}" alt="{{ $partner->name }}" style="height: 36px; width: auto;"></td>
                        <td><strong>{{ $partner->name }}</strong></td>
                        <td style="color: #6b7280;">{{ $partner->image }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" onsubmit="return confirm('Remove partner?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-sm-metis btn-sm-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="metis-card" style="overflow-x: auto;">
        <h2 style="margin: 0 0 12px; font-size: 15px;">Newsletter Subscribers ({{ $subscribers->count() }})</h2>
        <table class="metis-table">
            <thead><tr><th>Email</th><th>Subscribed At</th><th>Action</th></tr></thead>
            <tbody>
                @foreach($subscribers as $sub)
                    <tr>
                        <td>{{ $sub->email }}</td>
                        <td>{{ $sub->subscribed_at?->format('M d, Y') ?? '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.subscribers.destroy', $sub) }}" onsubmit="return confirm('Remove subscriber?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-sm-metis btn-sm-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
