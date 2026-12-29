<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings', [
            'settings' => SiteSetting::pluck('value', 'key')->all(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = [
            'site_name',
            'contact_email',
            'contact_phone',
            'whatsapp_number',
            'lhasa_address',
            'kathmandu_address',
            'facebook_url',
            'instagram_url',
            'youtube_url',
            'twitter_url',
            'tripadvisor_url',
            'trustpilot_url',
            'google_reviews_url',
        ];
        foreach ($keys as $key) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => trim((string) $request->input($key, ''))]);
        }

        return back()->with('success', 'Site settings updated.');
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.settings')->with('success', 'Admin email & password updated successfully.');
    }
}
