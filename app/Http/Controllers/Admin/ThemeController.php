<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TripTheme;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ThemeController extends Controller
{
    public function index(): View
    {
        return view('admin.themes.index', [
            'themes' => TripTheme::withCount('tours')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.themes.form', [
            'theme' => new TripTheme(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        TripTheme::create($data);

        return redirect()->route('admin.themes.index')->with('success', 'Trip theme created.');
    }

    public function edit(TripTheme $theme): View
    {
        return view('admin.themes.form', ['theme' => $theme]);
    }

    public function update(Request $request, TripTheme $theme): RedirectResponse
    {
        $data = $this->validated($request, $theme->id);
        $theme->update($data);

        return redirect()->route('admin.themes.index')->with('success', 'Trip theme updated.');
    }

    public function destroy(TripTheme $theme): RedirectResponse
    {
        $theme->delete();

        return redirect()->route('admin.themes.index')->with('success', 'Trip theme deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'intro' => ['nullable', 'string'],
            'moretext' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $name = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('img/themes'), $name);
            $data['image'] = 'img/themes/'.$name;
        }

        $slug = Str::slug($data['slug'] ?: $data['title']);
        $orig = $slug;
        $i = 1;
        while (TripTheme::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $orig.'-'.$i++;
        }

        $data['slug'] = $slug;
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
