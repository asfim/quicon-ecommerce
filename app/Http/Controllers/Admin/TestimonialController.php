<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestimonialController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view-testimonials,admin', only: ['index']),
            new Middleware('permission:create-testimonials,admin', only: ['create', 'store']),
            new Middleware('permission:edit-testimonials,admin', only: ['edit', 'update']),
            new Middleware('permission:delete-testimonials,admin', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $testimonials = Testimonial::query()->latest()->latest('id')->paginate(15);

        return view('backend.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('backend.testimonials.form', ['testimonial' => new Testimonial(['rating' => 5, 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->save($request, new Testimonial, 'Testimonial added.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('backend.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        return $this->save($request, $testimonial, 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();
        $this->deleteImage($testimonial->image);
        ActivityLog::log('testimonial_deleted', "Deleted testimonial from {$testimonial->name}");

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    private function save(Request $request, Testimonial $testimonial, string $message): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'description' => 'required|string|max:250',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($validated['image']);

        $oldImage = $testimonial->image;
        $testimonial->fill($validated + ['is_active' => $request->boolean('is_active')]);

        if ($request->hasFile('image')) {
            $testimonial->image = $request->file('image')->store('testimonials', 'public');
        } elseif ($request->boolean('remove_image')) {
            $testimonial->image = null;
        }

        $testimonial->save();

        if ($oldImage !== $testimonial->image) {
            $this->deleteImage($oldImage);
        }

        ActivityLog::log('testimonial_saved', "Saved testimonial from {$testimonial->name}");

        return redirect()->route('admin.testimonials.index')->with('success', $message);
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
