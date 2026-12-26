<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Tour;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $query = Testimonial::with('tour')->orderBy('type')->orderBy('sort_order');
        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        return view('admin.testimonials.index', [
            'testimonials' => $query->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['type' => 'client_feedback', 'rating' => 5, 'is_active' => true, 'sort_order' => 0]),
            'tours' => Tour::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Testimonial::create($this->validated($request));

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => $testimonial,
            'tours' => Tour::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->validated($request));

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'tour_id' => ['nullable', 'exists:tours,id'],
            'type' => ['required', 'in:client_feedback,video_feedback,travel_story,tripadvisor'],
            'title' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'date_label' => ['nullable', 'string', 'max:60'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'image' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:30'],
            'read_time' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $name = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('img/uploads'), $name);
            $data['image'] = 'img/uploads/'.$name;
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['rating'] = $data['rating'] ?? 5;
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
