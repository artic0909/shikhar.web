@extends('admin.layouts.app')

@section('title', 'Settings | Tibet Admin')

@section('content')
    <div class="page-head">
        <div>
            <h1>Settings &amp; Security</h1>
            <p>Administrator account and site configuration</p>
        </div>
    </div>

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
