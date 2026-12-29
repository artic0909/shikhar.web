<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesIndexTable;
use App\Http\Controllers\Admin\Concerns\HandlesMediaUploads;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    use HandlesIndexTable;
    use HandlesMediaUploads;

    public function index(Request $request): View
    {
        $query = Destination::withCount('tours')->orderByDesc('id');

        $this->applySearchFilter($query, $request, ['title', 'subtitle', 'slug']);
        $this->applyActiveStatusFilter($query, $request);

        return view('admin.destinations.index', [
            'destinations' => $this->paginateIndex($query, $request, 10),
        ]);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, Destination::class, 'destination(s)');
    }

    public function create(): View
    {
        return view('admin.destinations.form', [
            'destination' => new Destination(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Destination::create($this->validated($request));

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created.');
    }

    public function edit(Destination $destination): View
    {
        return view('admin.destinations.form', ['destination' => $destination]);
    }

    public function update(Request $request, Destination $destination): RedirectResponse
    {
        $destination->update($this->validated($request, $destination->id));

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $destination->delete();

        return redirect()->route('admin.destinations.index')->with('success', 'Destination deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data = $this->resolveMediaFields($request, $data, 'img/uploads', true);

        $slug = Str::slug(($data['slug'] ?? null) ?: $data['title']);
        $orig = $slug;
        $i = 1;
        while (Destination::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $orig.'-'.$i++;
        }

        $data['slug'] = $slug;
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
