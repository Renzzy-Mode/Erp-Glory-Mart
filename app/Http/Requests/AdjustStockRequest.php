<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdjustStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'type' => ['required', 'in:adjustment,return'],
            'qty_delta' => ['required', 'integer', 'not_in:0'],
            'reference_no' => ['required', 'string', 'max:100'],
            'notes' => ['required', 'string'],
        ];
    }
}
