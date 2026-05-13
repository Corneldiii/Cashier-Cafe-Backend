<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory;
#[Fillable(['inventory_id','qty','created_at'])]
class InventoryUsage extends Model
{
    public function inventory(){
        return $this->belongsTo(Inventory::class);
    }
}
