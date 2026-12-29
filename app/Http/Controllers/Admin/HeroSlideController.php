<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesIndexTable;
use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HeroSlideController extends Controller
{
    use HandlesIndexTable;

    public function index(Request $request): View
    {
        $query = HeroSlide::orderByDesc('id');

        $this->applySearchFilter($query, $request, ['title', 'subtitle', 'highlight_text']);
        $this->applyActiveStatusFilter($query, $request);

        return view('admin.hero-slides.index', [
            'slides' => $this->paginateIndex($query, $request, 10),
        ]);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, HeroSlide::class, 'hero slide(s)');
    }

    public function create(): View
    {
        return view('admin.hero-slides.form', [
            'slide' => new HeroSlide(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        HeroSlide::create($this->validated($request));

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide created.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.form', ['slide' => $heroSlide]);
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->update($this->validated($request));

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide updated.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'highlight_text' => ['nullable', 'string', 'max:255'],
            'button_label' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $name = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('img/uploads'), $name);
            $data['image'] = 'img/uploads/'.$name;
        }

        $data['image'] = $data['image'] ?: 'img/hero1.webp';
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
