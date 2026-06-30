<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'quantity',
        'total_amount',
        'status',
        'message',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}