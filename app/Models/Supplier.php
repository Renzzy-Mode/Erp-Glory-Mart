<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = ['name', 'address', 'phone', 'email'];

    public function supplierPrices(): HasMany
    {
        return $this->hasMany(SupplierPrice::class);
    }
}
