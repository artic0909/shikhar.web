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
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
            <div>
                <h2 style="margin: 0 0 4px; font-size: 16px;">Admin Account &amp; Security</h2>
                <p style="margin: 0; font-size: 13px; color: #6b7280;">Update administrator name, login email, and password</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-primary-metis" style="background: #dc2626;">
                    <i class="fa fa-sign-out"></i> Sign Out
                </button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.settings.account') }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-field">
                    <label>Admin Name *</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control-metis" required>
                </div>
                <div class="form-field">
                    <label>Login Email *</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control-metis" required>
                </div>
                <div class="form-field">
                    <label>Current Password *</label>
                    <input type="password" name="current_password" class="form-control-metis" required placeholder="Enter current password to confirm">
                </div>
                <div class="form-field">
                    <label>New Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control-metis" minlength="8" placeholder="Minimum 8 characters">
                </div>
                <div class="form-field">
                    <label>Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control-metis" minlength="8" placeholder="Re-enter new password">
                </div>
            </div>
            <button type="submit" class="btn-primary-metis">Update Admin Email &amp; Password</button>
        </form>
    </div>
@endsection
