<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('id');

        return [
            'name_en' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,'.$productId,
            'tagline_en' => 'nullable|string|max:255',
            'tagline_ar' => 'nullable|string|max:255',
            'overview_en' => 'nullable|string',
            'overview_ar' => 'nullable|string',
            'key_benefits' => 'nullable|array',
            'key_benefits.*.title' => 'nullable|string|max:255',
            'key_benefits.*.text' => 'nullable|string|max:255',
            'key_benefits.*.icon' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'main_image' => 'nullable|string',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'string',
            'existing_360.*.cabin_name' => 'nullable|string|max:255',
            'existing_360.*.model_number' => 'nullable|string|max:255',
            'delete_360' => 'nullable|array',
            'delete_360.*' => 'string',
            'new_images_360' => 'nullable|array',
            'new_images_360.*.file' => 'required|image|mimes:jpg,jpeg,png|max:10240',
            'new_images_360.*.cabin_name' => 'nullable|string|max:255',
            'new_images_360.*.model_number' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:published,draft',
            'product_type' => 'nullable|string|max:255',
            'product_type_note' => 'nullable|string|max:500',
            'num_people' => 'nullable|string|max:255',
            'num_people_note' => 'nullable|string|max:500',
            'capacity_kg' => 'nullable|string|max:255',
            'capacity_kg_note' => 'nullable|string|max:500',
            'motor_type' => 'nullable|string|max:255',
            'motor_type_note' => 'nullable|string|max:500',
            'max_speed_mps' => 'nullable|string|max:255',
            'max_speed_mps_note' => 'nullable|string|max:500',
            'max_travel_m' => 'nullable|string|max:255',
            'max_travel_m_note' => 'nullable|string|max:500',
            'pit_depth_mm' => 'nullable|string|max:255',
            'pit_depth_mm_note' => 'nullable|string|max:500',
            'headroom_mm' => 'nullable|string|max:255',
            'headroom_mm_note' => 'nullable|string|max:500',
            'room_size' => 'nullable|string|max:255',
            'room_size_note' => 'nullable|string|max:500',
            'existing_documents.*.title' => 'nullable|string|max:255',
            'existing_documents.*.file' => 'nullable|file|mimes:pdf,dwg,rvt,zip,doc,docx',
            'new_documents.*.title' => 'nullable|string|max:255',
            'new_documents.*.file' => 'nullable|file|mimes:pdf,dwg,rvt,zip,doc,docx',
        ];
    }
}

