<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(["order_id","menu_id","qty","price","subTotal"])]
class OrderItem extends Model
{
    //
}
