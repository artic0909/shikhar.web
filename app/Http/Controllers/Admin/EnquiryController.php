<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesIndexTable;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    use HandlesIndexTable;

    public const SOURCES = [
        'search' => 'Tour Search',
        'private_tour' => 'Private Tour',
        'group_tour' => 'Group Tour',
        'trip_theme' => 'Trip Theme',
        'destination' => 'Destination',
        'tibet_tour' => 'Tibet Tour',
        'tour_detail' => 'Tour Detail',
        'customise_tour' => 'Custom Tour',
        'quick_enquiry' => 'Quick Enquiry',
        'home' => 'Home Page',
        'contact' => 'Contact Page',
        'about' => 'About Page',
        'testimonial' => 'Testimonials',
    ];

    public function index(Request $request): View
    {
        $query = Enquiry::with('tour')->orderByDesc('id');

        $this->applySearchFilter($query, $request, ['full_name', 'email', 'phone', 'country', 'origin_detail', 'message']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($source = $request->query('source')) {
            if ($source === 'quick_enquiry') {
                $query->whereIn('source', ['quick_enquiry', 'quick']);
            } elseif ($source === 'customise_tour') {
                $query->whereIn('source', ['customise_tour', 'custom_tour']);
            } else {
                $query->where('source', $source);
            }
        }

        $sourceCounts = ['all' => Enquiry::count()];
        foreach (array_keys(self::SOURCES) as $key) {
            if ($key === 'quick_enquiry') {
                $sourceCounts[$key] = Enquiry::whereIn('source', ['quick_enquiry', 'quick'])->count();
            } elseif ($key === 'customise_tour') {
                $sourceCounts[$key] = Enquiry::whereIn('source', ['customise_tour', 'custom_tour'])->count();
            } else {
                $sourceCounts[$key] = Enquiry::where('source', $key)->count();
            }
        }

        return view('admin.enquiries.index', [
            'enquiries' => $this->paginateIndex($query, $request, 10),
            'sources' => self::SOURCES,
            'sourceCounts' => $sourceCounts,
            'activeSource' => $request->query('source'),
        ]);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, Enquiry::class, 'enquiry(ies)');
    }

    public function updateStatus(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,confirmed,closed'],
        ]);

        $enquiry->update($validated);

        return back()->with('success', 'Enquiry status updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return back()->with('success', 'Enquiry deleted.');
    }
}
