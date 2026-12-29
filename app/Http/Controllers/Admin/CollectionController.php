<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesIndexTable;
use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourCollection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollectionController extends Controller
{
    use HandlesIndexTable;

    public function index(Request $request): View
    {
        $activeGroupType = $request->query('group_type');
        if (! in_array($activeGroupType, ['private', 'group'], true)) {
            $activeGroupType = null;
        }

        $query = TourCollection::withCount('tours')->orderByDesc('id');

        $this->applySearchFilter($query, $request, ['title', 'slug', 'intro']);
        $this->applyActiveStatusFilter($query, $request);

        if ($activeGroupType) {
            $query->where('group_type', $activeGroupType);
        }

        return view('admin.collections.index', [
            'collections' => $this->paginateIndex($query, $request, 10),
            'activeGroupType' => $activeGroupType,
        ]);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, TourCollection::class, 'collection(s)');
    }

    public function create(Request $request): View
    {
        $groupType = $request->query('group_type', 'private');
        if (! in_array($groupType, ['private', 'group'], true)) {
            $groupType = 'private';
        }

        return view('admin.collections.form', [
            'collection' => new TourCollection(['group_type' => $groupType, 'is_active' => true, 'sort_order' => 0]),
            'tours' => Tour::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $collection = TourCollection::create($this->validated($request));
        $collection->tours()->sync($request->input('tours', []));

        return redirect()
            ->route('admin.collections.index', ['group_type' => $collection->group_type])
            ->with('success', 'Collection created.');
    }

    public function edit(TourCollection $collection): View
    {
        $collection->load('tours');

        return view('admin.collections.form', [
            'collection' => $collection,
            'tours' => Tour::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, TourCollection $collection): RedirectResponse
    {
        $collection->update($this->validated($request, $collection->id));
        $collection->tours()->sync($request->input('tours', []));

        return redirect()
            ->route('admin.collections.index', ['group_type' => $collection->group_type])
            ->with('success', 'Collection updated.');
    }

    public function destroy(TourCollection $collection): RedirectResponse
    {
        $groupType = $collection->group_type;
        $collection->delete();

        return redirect()
            ->route('admin.collections.index', ['group_type' => $groupType])
            ->with('success', 'Collection deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'group_type' => ['required', 'in:private,group'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($data['slug'] ?: $data['title']);
        $orig = $slug;
        $i = 1;
        while (TourCollection::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $orig.'-'.$i++;
        }

        $data['slug'] = $slug;
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
