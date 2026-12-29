<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMediaUploads;
use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    use HandlesMediaUploads;
    public function index(): View
    {
        return view('admin.partners.index', [
            'partners' => Partner::orderBy('sort_order')->orderBy('id')->get(),
            'subscribers' => NewsletterSubscriber::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
            'url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $files = $request->file('image_files', []);
        if (! empty($files)) {
            $order = (int) ($data['sort_order'] ?? 0);
            foreach ($files as $idx => $file) {
                $path = $this->storeUploadedImage($file, 'partner');
                $label = count($files) > 1 ? $data['name'].' '.($idx + 1) : $data['name'];
                Partner::create([
                    'name' => $label,
                    'image' => $path,
                    'url' => $data['url'] ?? null,
                    'sort_order' => $order + $idx,
                    'is_active' => true,
                ]);
            }

            return back()->with('success', count($files).' partner logo(s) added.');
        }

        $data = $this->resolveMediaFields($request, $data, 'partner', false);
        $data['image'] = $data['image'] ?: 'partner/iato.jpg';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = true;

        Partner::create($data);

        return back()->with('success', 'Partner added.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $partner->delete();

        return back()->with('success', 'Partner removed.');
    }

    public function destroySubscriber(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber removed.');
    }
}
