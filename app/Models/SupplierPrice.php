<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierPrice extends Model
{
    protected $fillable = [
        'supplier_id',
        'product_id',
        'purchase_price',
        'lead_time_days',
        'effective_from',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'effective_from' => 'date',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
