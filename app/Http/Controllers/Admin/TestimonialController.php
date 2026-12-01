<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $data = [
            'name' => $request->name,
            'location' => $request->location,
            'content' => $request->content,
            'rating' => $request->rating,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('photo') && Schema::hasColumn('testimonials', 'photo_path')) {
            $path = public_path('uploads/testimonials');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $name = time() . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move($path, $name);
            $data['photo_path'] = 'uploads/testimonials/' . $name;
        }

        Testimonial::create($data);
        Cache::forget('home_testimonials');

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $data = [
            'name' => $request->name,
            'location' => $request->location,
            'content' => $request->content,
            'rating' => $request->rating,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('photo') && Schema::hasColumn('testimonials', 'photo_path')) {
            $path = public_path('uploads/testimonials');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $name = time() . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move($path, $name);
            $data['photo_path'] = 'uploads/testimonials/' . $name;
        }

        $testimonial->update($data);
        Cache::forget('home_testimonials');

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        Cache::forget('home_testimonials');
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
