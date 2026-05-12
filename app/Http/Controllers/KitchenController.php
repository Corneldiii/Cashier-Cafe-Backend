<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class KitchenController extends Controller
{
    public function index()
    {
        $res = Order::with('orderItems.Menu')->whereDate('created_at', today())->get();
        return response()->json($res);
    }
    public function searchOrder(Request $request)
    {
        $res = Order::with('orderItems.menu')->where('order_code', $request->ordercode)->first();
        return response()->json($res);
    }

    public function updateStatus(Request $request, $orderCode)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,finished'
        ]);

        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            return response()->json(['message' => $orderCode], 404);
        }

        $order->status = $validated['status'];
        $order->save();

        return response()->json(['success' => true]);
    }
}
