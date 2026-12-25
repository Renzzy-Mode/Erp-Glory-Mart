<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerBranch extends Model
{
    protected $fillable = ['customer_id', 'address', 'phone_wa', 'email'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
