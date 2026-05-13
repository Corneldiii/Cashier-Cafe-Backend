<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class StorageController extends Controller
{

    public function getAllData(){
        $res = Inventory::all();
        return response()->json($res);
    }

    public function totalItems()
    {
        $res = Inventory::count();
        return response()->json($res);
    }

    public function category(){
        $res = Inventory::distinct('category')->count('category');
        return response()->json($res);
    }

    public function restockNeeded(){
        $count = Inventory::whereColumn('qty', '<=', 'threshold')->where('qty' ,'!=' ,0)->count();
        return response()->json($count);
    }

    public function outOfStock(){
        $count = Inventory::where('qty','=',0)->count();
        return response()->json($count);
    }
}
