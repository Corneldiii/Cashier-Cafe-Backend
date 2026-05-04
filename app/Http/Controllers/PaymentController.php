<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function createPayment(Request $request){
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $orderId = uniqid();
        $grossAmount = $request -> gross_amount;
        $transaction =[
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount
            ],
            'customer_details' =>[
                'first_name' => $request->name ?? 'Customer'
            ]
        ];

        $snapToken = Snap::getSnapToken($transaction);

        return response() -> json([
            'token' => $snapToken,
            'order_id' => $orderId
        ]);

    }

    public function webhook(Request $request){
        $data = $request->all();
        Log::info('Midtrans webhook :', $data);

        return response()->json([
            'message'=>'OK'
        ]);

    }
}
