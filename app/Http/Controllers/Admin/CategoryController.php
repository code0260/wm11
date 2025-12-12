<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\CategoryService;
use App\Traits\HasTranslatableColumns;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use HasTranslatableColumns;

    public function __construct(
        private CategoryService $categoryService
    ) {
    }

    /**
     * Display a listing of categories.
     */
    public function index($locale)
    {
        $categories = $this->categoryService->getAllPaginated(10);

        return view('admin.categories', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create($locale)
    {
        return view('admin.category-add');
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategoryRequest $request, $locale)
    {
        $category = $this->categoryService->create([
            'name_en' => $request->name_en,
            'name_ar' => $request->name_ar,
            'slug' => $request->slug,
            'image' => $request->file('image'),
        ]);

        return redirect()->route('admin.categories', ['locale' => $locale])
            ->with('status', 'Category has been added successfully!');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit($locale, $id)
    {
        $category = $this->categoryService->findById($id);

        if (!$category) {
            abort(404);
        }

        return view('admin.category-edit', compact('category'));
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategoryRequest $request, $locale)
    {
        $category = $this->categoryService->findById($request->id);

        if (!$category) {
            abort(404);
        }

        $this->categoryService->update($category, [
            'name_en' => $request->name_en,
            'name_ar' => $request->name_ar,
            'slug' => $request->slug,
            'image' => $request->file('image'),
        ]);

        return redirect()->route('admin.categories', ['locale' => $locale])
            ->with('status', 'Category has been updated successfully');
    }

    /**
     * Remove the specified category.
     */
    public function destroy($locale, $id)
    {
        $category = $this->categoryService->findById($id);

        if (!$category) {
            abort(404);
        }

        $this->categoryService->delete($category);

        return redirect()->route('admin.categories', ['locale' => $locale])
            ->with('status', 'Category has been deleted successfully!');
    }
}

