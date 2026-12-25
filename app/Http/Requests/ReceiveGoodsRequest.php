<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReceiveGoodsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'purchase_order_item_id' => ['required', 'integer', 'exists:purchase_order_items,id'],
            'qty_received' => ['required', 'integer', 'min:1'],
            'delivery_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
