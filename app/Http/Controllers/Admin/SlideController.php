<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSlideRequest;
use App\Http\Requests\UpdateSlideRequest;
use App\Services\SlideService;

class SlideController extends Controller
{
    public function __construct(
        private SlideService $slideService
    ) {}

    /**
     * Display a listing of slides.
     */
    public function index($locale)
    {
        $slides = $this->slideService->getAllPaginated(12);

        return view('admin.slides', compact('slides'));
    }

    /**
     * Show the form for creating a new slide.
     */
    public function create($locale)
    {
        return view('admin.slide-add');
    }

    /**
     * Store a newly created slide.
     */
    public function store(StoreSlideRequest $request, $locale)
    {
        $slide = $this->slideService->create([
            'tagline_en' => $request->tagline_en,
            'tagline_ar' => $request->tagline_ar,
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'subtitle_en' => $request->subtitle_en,
            'subtitle_ar' => $request->subtitle_ar,
            'link' => $request->link,
            'status' => $request->status,
            'image' => $request->file('image'),
        ]);

        return redirect()->route('admin.slides', ['locale' => $locale])
            ->with('status', 'Slide added successfully!');
    }

    /**
     * Show the form for editing the specified slide.
     */
    public function edit($locale, $id)
    {
        $slide = $this->slideService->findById($id);

        if (! $slide) {
            abort(404);
        }

        return view('admin.slide-edit', compact('slide'));
    }

    /**
     * Update the specified slide.
     */
    public function update(UpdateSlideRequest $request, $locale)
    {
        $slide = $this->slideService->findById($request->id);

        if (! $slide) {
            abort(404);
        }

        $this->slideService->update($slide, [
            'tagline_en' => $request->tagline_en,
            'tagline_ar' => $request->tagline_ar,
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'subtitle_en' => $request->subtitle_en,
            'subtitle_ar' => $request->subtitle_ar,
            'link' => $request->link,
            'status' => $request->status,
            'image' => $request->file('image'),
        ]);

        return redirect()->route('admin.slides', ['locale' => $locale])
            ->with('status', 'Slide updated successfully!');
    }

    /**
     * Remove the specified slide.
     */
    public function destroy($locale, $id)
    {
        $slide = $this->slideService->findById($id);

        if (! $slide) {
            abort(404);
        }

        $this->slideService->delete($slide);

        return redirect()->route('admin.slides', ['locale' => $locale])
            ->with('status', 'Slide deleted successfully!');
    }
}
