@extends('admin.layouts.app')

@section('title', 'Settings | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Site Settings &amp; Security</h1>
            <p>Manage global site details and administrator session</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="metis-card" style="margin-bottom: 16px;">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-field">
                <label>Site Name</label>
                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Tibet Trekking Tour' }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Theme Color</label>
                <input type="text" name="theme_color" value="{{ $settings['theme_color'] ?? '#FAD216' }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Contact Email</label>
                <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Contact Phone</label>
                <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Lhasa Address</label>
                <input type="text" name="lhasa_address" value="{{ $settings['lhasa_address'] ?? '' }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Kathmandu Address</label>
                <input type="text" name="kathmandu_address" value="{{ $settings['kathmandu_address'] ?? '' }}" class="form-control-metis">
            </div>
        </div>
        <button type="submit" class="btn-primary-metis">Save Settings</button>
    </form>

    <div class="metis-card" id="security">
        <h2 style="margin: 0 0 12px; font-size: 16px;">Authenticated Administrator</h2>
        <p style="margin: 0 0 6px; color: #4b5563;"><strong>Name:</strong> {{ auth()->user()->name }}</p>
        <p style="margin: 0 0 16px; color: #4b5563;"><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn-primary-metis" style="background: #dc2626;">
                <i class="fa fa-sign-out"></i> Sign Out
            </button>
        </form>
    </div>
@endsection
