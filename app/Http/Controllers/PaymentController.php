<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        if (request('order_id') != '') {
            return $this->createOrder(request('order_id'), request('total'));
        }
        return view('payment_index');
    }

    public function createOrder($id, $total)
    {
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');

        $params = array(
            'transaction_details' => array(
                'order_id' => $id,
                'gross_amount' => $total,
            )
        );

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        return response()->json([
            'snapToken' => $snapToken
        ], 200);
    }
}
