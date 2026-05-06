<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\OrderItem;
use App\Events\OrderCreated;
use App\Models\Payment;

use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function createPayment(Request $request)
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $orderId = uniqid();
        $grossAmount = $request->gross_amount;
        $transaction = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount
            ],
            'customer_details' => [
                'first_name' => $request->name ?? 'Customer'
            ]
        ];

        $snapToken = Snap::getSnapToken($transaction);

        return response()->json([
            'token' => $snapToken,
            'order_id' => $orderId
        ]);
    }

    public function webhook(Request $request)
    {
        $data = $request->all();
        Log::info('Midtrans webhook :', $data);

        return response()->json([
            'message' => 'OK'
        ]);
    }

    public function addOrder(Request $request)
    {
        $payment = Order::create([
            'order_code' => $request->orderCode,
            'total_price' => $request->totalPrice,
            'payment_method' => $request->paymentMethod,
            'created_by' => $request->cashierId
        ]);

        $items = $request->input('orderList');

        if ($payment) {
            foreach ($items as $item) {
                $orderan = OrderItem::create([
                    'order_id' => $payment->id,
                    'menu_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subTotal' => $item['sumPrice']
                ]);
            }
        };
        event(new OrderCreated($payment));

        return response()->json([
            'message' => 'OK'
        ]);
    }
}
