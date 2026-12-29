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

        <h2 style="margin: 0 0 14px; font-size: 16px;">Contact Details &amp; Operations Addresses</h2>
        <div class="form-grid" style="margin-bottom: 18px;">
            <div class="form-field">
                <label>Site Name</label>
                <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Tibet Trekking Tour') }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Primary Email (Contact / Enquiries)</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? 'info@tibettrekkingtour.com') }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Phone / Call Us</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '+977 1 555 0198') }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>WhatsApp Helpdesk Number / Link</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '+977 1 555 0198') }}" class="form-control-metis" placeholder="+977 1 555 0198 or https://wa.me/...">
            </div>
            <div class="form-field">
                <label>Lhasa Office Address</label>
                <input type="text" name="lhasa_address" value="{{ old('lhasa_address', $settings['lhasa_address'] ?? 'Barkhor East Road, Lhasa, Tibet') }}" class="form-control-metis">
            </div>
            <div class="form-field">
                <label>Kathmandu Office Address</label>
                <input type="text" name="kathmandu_address" value="{{ old('kathmandu_address', $settings['kathmandu_address'] ?? 'Thamel Marg, Kathmandu, Nepal') }}" class="form-control-metis">
            </div>
        </div>

        <h2 style="margin: 0 0 14px; font-size: 16px; padding-top: 14px; border-top: 1px solid #f1f5f9;">Social &amp; Review Links</h2>
        <div class="form-grid">
            <div class="form-field">
                <label>Facebook URL</label>
                <input type="text" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" class="form-control-metis" placeholder="https://facebook.com/...">
            </div>
            <div class="form-field">
                <label>Instagram URL</label>
                <input type="text" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" class="form-control-metis" placeholder="https://instagram.com/...">
            </div>
            <div class="form-field">
                <label>YouTube URL</label>
                <input type="text" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}" class="form-control-metis" placeholder="https://youtube.com/...">
            </div>
            <div class="form-field">
                <label>Twitter / X URL</label>
                <input type="text" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}" class="form-control-metis" placeholder="https://x.com/...">
            </div>
            <div class="form-field">
                <label>Tripadvisor Review URL</label>
                <input type="text" name="tripadvisor_url" value="{{ old('tripadvisor_url', $settings['tripadvisor_url'] ?? '') }}" class="form-control-metis" placeholder="https://tripadvisor.com/...">
            </div>
            <div class="form-field">
                <label>Trustpilot URL</label>
                <input type="text" name="trustpilot_url" value="{{ old('trustpilot_url', $settings['trustpilot_url'] ?? '') }}" class="form-control-metis" placeholder="https://trustpilot.com/...">
            </div>
            <div class="form-field">
                <label>Google Reviews URL</label>
                <input type="text" name="google_reviews_url" value="{{ old('google_reviews_url', $settings['google_reviews_url'] ?? '') }}" class="form-control-metis" placeholder="https://g.page/...">
            </div>
        </div>

        <button type="submit" class="btn-primary-metis">Save Contact &amp; Social Settings</button>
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
                    <label>New Password (leave blank to keep current)</label>
                    <div class="tt-password-wrap">
                        <input type="password" name="password" class="form-control-metis" minlength="8" placeholder="Minimum 8 characters">
                        <button type="button" class="tt-password-toggle" aria-label="Toggle password visibility"><i class="fa fa-eye"></i></button>
                    </div>
                </div>
                <div class="form-field">
                    <label>Confirm New Password</label>
                    <div class="tt-password-wrap">
                        <input type="password" name="password_confirmation" class="form-control-metis" minlength="8" placeholder="Re-enter new password">
                        <button type="button" class="tt-password-toggle" aria-label="Toggle password visibility"><i class="fa fa-eye"></i></button>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-primary-metis">Update Admin Email &amp; Password</button>
        </form>
    </div>
@endsection
