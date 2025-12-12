<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Services\BrandService;
use App\Traits\HasTranslatableColumns;

class BrandController extends Controller
{
    use HasTranslatableColumns;

    public function __construct(
        private BrandService $brandService
    ) {}

    /**
     * Display a listing of brands.
     */
    public function index($locale)
    {
        $brands = $this->brandService->getAllPaginated(10);

        return view('admin.brands', compact('brands'));
    }

    /**
     * Show the form for creating a new brand.
     */
    public function create($locale)
    {
        return view('admin.brand-add');
    }

    /**
     * Store a newly created brand.
     */
    public function store(StoreBrandRequest $request, $locale)
    {
        $brand = $this->brandService->create([
            'name_en' => $request->name_en,
            'name_ar' => $request->name_ar,
            'slug' => $request->slug,
            'image' => $request->file('image'),
        ]);

        return redirect()->route('admin.brands', ['locale' => $locale])
            ->with('status', 'Brand has been added successfully');
    }

    /**
     * Show the form for editing the specified brand.
     */
    public function edit($locale, $id)
    {
        $brand = $this->brandService->findById($id);

        if (! $brand) {
            abort(404);
        }

        return view('admin.brand-edit', compact('brand'));
    }

    /**
     * Update the specified brand.
     */
    public function update(UpdateBrandRequest $request, $locale)
    {
        $brand = $this->brandService->findById($request->id);

        if (! $brand) {
            abort(404);
        }

        $this->brandService->update($brand, [
            'name_en' => $request->name_en,
            'name_ar' => $request->name_ar,
            'slug' => $request->slug,
            'image' => $request->file('image'),
        ]);

        return redirect()->route('admin.brands', ['locale' => $locale])
            ->with('status', 'Brand has been updated successfully');
    }

    /**
     * Remove the specified brand.
     */
    public function destroy($locale, $id)
    {
        $brand = $this->brandService->findById($id);

        if (! $brand) {
            abort(404);
        }

        $this->brandService->delete($brand);

        return redirect()->route('admin.brands', ['locale' => $locale])
            ->with('status', 'Brand has been deleted successfully!');
    }
}
