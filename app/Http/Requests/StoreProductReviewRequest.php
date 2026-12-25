<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sales_order_item_id' => ['required', 'integer', 'exists:sales_order_items,id', 'unique:product_reviews,sales_order_item_id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback_category' => ['required', 'in:kualitas,harga,kemasan,pelayanan'],
            'review_text' => ['nullable', 'string'],
        ];
    }
}
