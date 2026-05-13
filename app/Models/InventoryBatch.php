<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory;

#[Fillable(['inventory_id','qty','price','expiration_date','created_at'])]
class InventoryBatch extends Model
{
    protected $table = 'inventory_batches';
    public function inventory(){
        return $this->belongsTo(Inventory::class);
    }
}
