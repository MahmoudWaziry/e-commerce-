<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $fillable = [
        'name',
        'phone',
        'address',
        'city',
        'payment_method',
        'status',
        'total',
        'user_id'
    ];
    public function products()
    {
        return $this->belongsTo(Product::class)->withPivot('quantity','price');
    }
}
