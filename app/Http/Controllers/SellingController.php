<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class SellingController extends Controller
{
    public function incomeDay()
    {
        $income = Order::whereDate('created_at', today())->sum('total_price');

        return response()->json($income);
    }

    public function totalOrder()
    {
        $orders = Order::whereDate('created_at', today())->count();

        return response()->json($orders);
    }

    public function averageTrans()
    {

        $avergeTrans = Order::whereDate('created_at', today())->avg('total_price');
        return response()->json($avergeTrans);
    }

    public function trafficOrder()
    {
        $traffic = Order::whereDate('created_at', today())
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%H.00') as hour"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
        return response()->json($traffic);
    }
    public function FavMenu()
    {
        $favorites = OrderItem::with('menu')
            ->select('menu_id', DB::raw('COUNT(*) as total'))
            ->groupBy('menu_id')
            ->orderBy('total', 'desc')
            ->take(10)
            ->get();

        return response()->json($favorites);
    }
}
