<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\InventoryUsage;
use Illuminate\Support\Facades\DB;

class StorageController extends Controller
{

    public function getAllData()
    {
        $res = Inventory::all();
        return response()->json($res);
    }

    public function totalItems()
    {
        $res = Inventory::count();
        return response()->json($res);
    }

    public function category()
    {
        $res = Inventory::distinct('category')->count('category');
        return response()->json($res);
    }

    public function restockNeeded()
    {
        $count = Inventory::whereColumn('qty', '<=', 'threshold')->where('qty', '!=', 0)->count();
        return response()->json($count);
    }

    public function outOfStock()
    {
        $count = Inventory::where('qty', '=', 0)->count();
        return response()->json($count);
    }
    public function addStock(Request $request, $id)
    {
        $request->validate([
            'qty'             => 'required|numeric|min:1',
            'price'           => 'required|numeric|min:0',
            'expiration_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request, $id) {
            $inventory = Inventory::findOrFail($id);

            InventoryBatch::create([
                'inventory_id'    => $inventory->id,
                'qty'             => $request->qty,
                'price'           => $request->price,
                'expiration_date' => $request->expiration_date,
                'created_at'      => now(),
            ]);

            $inventory->increment('qty', $request->qty);
        });

        return response()->json(['message' => 'Stock added successfully']);
    }

    public function useStock(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {
            $inventory = Inventory::lockForUpdate()->findOrFail($id);

            if ($inventory->qty < $request->qty) {
                throw new \Exception('Insufficient stock. Available: ' . $inventory->qty);
            }

            InventoryUsage::create([
                'inventory_id' => $inventory->id,
                'qty'          => $request->qty,
                'created_at'   => now(),
            ]);

            $inventory->decrement('qty', $request->qty);
        });

        return response()->json(['message' => 'Stock used successfully']);
    }

    public function history($id)
    {
        $batches = InventoryBatch::where('inventory_id', $id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($b) => [
                'type'            => 'in',
                'qty'             => $b->qty,
                'price'           => $b->price,
                'expiration_date' => $b->expiration_date,
                'created_at'      => $b->created_at,
            ]);

        $usages = InventoryUsage::where('inventory_id', $id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($u) => [
                'type'            => 'out',
                'qty'             => $u->qty,
                'price'           => null,
                'expiration_date' => null,
                'created_at'      => $u->created_at,
            ]);

        $history = $batches->concat($usages)
            ->sortByDesc('created_at')
            ->values();

        return response()->json($history);
    }
}
