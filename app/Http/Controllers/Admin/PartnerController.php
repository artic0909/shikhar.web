<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesIndexTable;
use App\Http\Controllers\Admin\Concerns\HandlesMediaUploads;
use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\Partner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    use HandlesIndexTable;
    use HandlesMediaUploads;

    public function index(Request $request): View
    {
        $partnerQuery = Partner::orderByDesc('id');
        $this->applySearchFilter($partnerQuery, $request, ['name', 'image']);
        $this->applyActiveStatusFilter($partnerQuery, $request);

        return view('admin.partners.index', [
            'partners' => $this->paginateIndex($partnerQuery, $request, 10),
        ]);
    }

    public function subscribers(Request $request): View
    {
        $subscriberQuery = NewsletterSubscriber::orderByDesc('id');
        $this->applySearchFilter($subscriberQuery, $request, ['email']);

        return view('admin.partners.subscribers', [
            'subscribers' => $this->paginateIndex($subscriberQuery, $request, 10),
        ]);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, Partner::class, 'partner(s)');
    }

    public function bulkDestroySubscribers(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, NewsletterSubscriber::class, 'subscriber(s)');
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
