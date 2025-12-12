<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContractRequest extends FormRequest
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
            'contract_type' => 'required|in:warranty,maintenance',
            'user_id' => 'required|exists:users,id',
            'product_id' => 'nullable|exists:products,id',
            'external_product_name' => 'nullable|string|max:255|required_if:product_id,null',
            'contract_number' => 'required|string|max:255|unique:contracts,contract_number',

            // Warranty fields are now always optional
            'warranty_start_date' => 'nullable|date',
            'warranty_end_date' => 'nullable|date|after_or_equal:warranty_start_date',
            'warranty_type' => 'nullable|in:Full,Limited,Extended',

            'number_of_scheduled_maintenances' => 'required|integer|min:0',

            // Scheduled maintenance fields
            'maintenance_frequency_value' => 'nullable|integer|min:1',
            'maintenance_frequency_unit' => 'nullable|string|in:day,week,month,quarter,year',

            'motor_type' => 'nullable|string|max:255',
            'control_panel' => 'nullable|string|max:255',
            'elevator_condition' => 'nullable|string|max:255',
        ];
    }
}
