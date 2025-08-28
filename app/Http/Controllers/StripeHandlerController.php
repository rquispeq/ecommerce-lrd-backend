<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class StripeHandlerController extends Controller
{
    public function stripe(Request $request)
    {
        $stripeClient = new StripeClient([
            "api_key" => env("STRIPE_PRIVATE_KEY"),
            "stripe_version" => "2025-03-31.basil"
        ]);

        $session = $stripeClient->checkout->sessions->create([
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => 'T-shirt'],
                        'unit_amount' => 2000,
                    ],
                    'quantity' => 1,
                ],
            ],
            'metadata' => [
                'order_id' => $request->post('order_id')
            ],
            'mode' => 'payment',
            'ui_mode' => 'custom',
            'return_url' => env('REACT_APP_URL') . '/order/confirmation/'.$request->post('order_id').'?session_id={CHECKOUT_SESSION_ID}'
        ]);

        return response()->json($session);
    }

    public function validateCheckoutSession(Request $request){
        $stripe = new StripeClient([
            "api_key" => env("STRIPE_PRIVATE_KEY"),
            "stripe_version" => "2025-03-31.basil"
        ]);

        $session = $stripe->checkout->sessions->retrieve($request->get('session_id'), ['expand' => ['payment_intent']]);

        $data = ['status' => $session->status, 'payment_status' => $session->payment_status, 'payment_intent_id' => $session->payment_intent->id, 'payment_intent_status' => $session->payment_intent->status, 'metadata' => $session->metadata];

        $orderId = $session->metadata->order_id;
        $order = Order::with('order_items', 'order_items.product')->where('user_id', $request->user()->id)
            ->where('id', $orderId)
            ->first();

        if(!$order){
            return response()->json([
                "message" => "Order not found"
            ],404);
        }

        if($session->payment_status == "paid"){
            $order->payment_status = "paid";
            $order->save();
        }

        $data['order'] = $order;

        return response()->json($data);
    }

}
