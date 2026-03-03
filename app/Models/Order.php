<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'service',
        'weight',
        'price',
        'status',
    ];

 public function customer()
{
    return $this->belongsTo(Customer::class);
}

}
