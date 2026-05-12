<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id', 'name', 'category', 'price', 'image', 'is_available'])]
class Menu extends Model
{
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
