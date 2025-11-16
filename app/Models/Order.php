<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'phone', 'email', 'whatsapp', 'event_type',
        'pickup_date', 'pickup_time', 'order_type', 'location',
        'product_type', 'flavour', 'size', 'servings', 'budget',
        'message', 'details',
    ];
}
