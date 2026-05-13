<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\InventoryBatch;
use App\Models\InventoryUsage;

#[Fillable(['item_name', 'category', 'unit', 'qty', 'threshold', 'max_qty', 'type', 'storage_location'])]

class Inventory extends Model
{
    protected $table = 'inventory';
    public function inventoryBatch(){
        return $this->hasMany(InventoryBatch::class);
    }

    public function inventoryUsage(){
        return $this->hasMany(InventoryUsage::class);
    }
}
