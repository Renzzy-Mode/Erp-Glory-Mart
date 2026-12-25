<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    protected $fillable = [
        'sales_order_item_id',
        'product_id',
        'customer_id',
        'rating',
        'review_text',
        'feedback_category',
        'is_visible',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    public function salesOrderItem(): BelongsTo
    {
        return $this->belongsTo(SalesOrderItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
