<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use App\Services\ImageService;
use App\Traits\HasTranslatableColumns;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Constants\Config;

class ProductController extends Controller
{
    use HasTranslatableColumns;

    public function __construct(
        private ProductService $productService,
        private ImageService $imageService
    ) {
    }

    /**
     * Display a listing of products.
     */
    public function index($locale)
    {
        $products = $this->productService->getAllPaginated(Config::ADMIN_ITEMS_PER_PAGE);

        return view('admin.products', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create($locale)
    {
        $formData = $this->productService->getFormData();

        return view('admin.product-add', [
            'categories' => $formData['categories'],
            'brands' => $formData['brands'],
        ]);
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request, $locale)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');

        $this->productService->create($data, $request);

        return redirect()->route('admin.products', ['locale' => $locale])
            ->with('status', 'Product and its details created successfully!');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit($locale, $id)
    {
        $product = $this->productService->findOrFail($id);
        $formData = $this->productService->getFormData();

        return view('admin.product-edit', [
            'product' => $product,
            'categories' => $formData['categories'],
            'brands' => $formData['brands'],
        ]);
    }

    /**
     * Update the specified product.
     */
    public function update(UpdateProductRequest $request, $locale, $id)
    {
        $product = $this->productService->findOrFail($id);
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');

        $this->productService->update($product, $data, $request);

        return redirect()->route('admin.products', ['locale' => $locale])
            ->with('status', 'Product updated successfully!');
    }

    /**
     * Remove the specified product.
     */
    public function destroy($locale, $id)
    {
        $product = $this->productService->findOrFail($id);

        $this->productService->delete($product);

        return redirect()->route('admin.products', ['locale' => $locale])
            ->with('status', 'Product and all its data deleted successfully!');
    }

    /**
     * Upload temporary file for FilePond
     */
    public function uploadTempFile(Request $request, $locale)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:'.Config::MAX_IMAGE_SIZE,
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('products/temp/'.session()->getId(), 'public');

            return response($path, 200)->header('Content-Type', 'text/plain');
        }

        return response('Error', 400);
    }

    /**
     * Delete temporary file for FilePond
     */
    public function deleteTempFile(Request $request, $locale)
    {
        $path = $request->getContent();
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);

            return response('Deleted', 200);
        }

        return response('Error', 400);
    }

    /**
     * Load product file for FilePond preview
     */
    public function loadProductFile(Request $request, $locale)
    {
        // First check in the main products directory
        $path = public_path('uploads/products/'.$request->query('file'));
        if (File::exists($path)) {
            return response()->file($path);
        }

        // If not found, check in the 360 images subdirectory
        $path360 = public_path('uploads/products/360/'.$request->query('file'));
        if (File::exists($path360)) {
            return response()->file($path360);
        }

        // If still not found, return an error
        return response('File not found.', 404);
    }
}

