<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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
        $keys = ['site_name', 'contact_email', 'contact_phone', 'lhasa_address', 'kathmandu_address', 'theme_color'];
        foreach ($keys as $key) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => (string) $request->input($key, '')]);
        }

        return back()->with('success', 'Site settings updated.');
    }
}
