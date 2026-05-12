<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['order_code', 'status', 'total_price', 'payment_method', 'created_by','created_at'])]
class Order extends Model
{
    public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
}
