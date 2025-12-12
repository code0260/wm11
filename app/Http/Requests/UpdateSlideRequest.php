<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSlideRequest extends FormRequest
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
        return [
            'id' => 'required|exists:slides,id',
            'tagline_en' => 'nullable|string|max:255',
            'tagline_ar' => 'nullable|string|max:255',
            'title_en' => 'required|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'subtitle_en' => 'required|string|max:255',
            'subtitle_ar' => 'nullable|string|max:255',
            'link' => 'required|string|max:255',
            'status' => 'required',
            'image' => 'mimes:png,jpg,jpeg|max:5120',
        ];
    }
}
