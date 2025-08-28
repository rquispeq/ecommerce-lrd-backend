<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        if (empty($request->cart)) {
            return response()->json([
                'message' => 'Your cart is empty'
            ], 400);
        }

        $order = new Order();
        $order->name = $request->name;
        $order->email = $request->email;
        $order->address = $request->address;
        $order->mobile = $request->mobile;
        $order->state = $request->state;
        $order->city = $request->city;
        $order->zip = $request->zip;
        $order->grand_total = $request->grand_total;
        $order->subtotal = $request->subtotal;
        $order->discount = $request->discount;
        $order->shipping = $request->shipping;
        $order->payment_status = $request->payment_status;
        $order->status = $request->status;
        $order->user_id = $request->user()->id;
        $order->payment_method = $request->payment_method;
        $order->save();

        // foreach ($request->cart as $key => $item) {
        //     $orderItem = new OrderItem();
        //     $orderItem->product_id = $item['product_id'];
        //     $orderItem->order_id = $order->id;
        //     $orderItem->name = $item['title'];
        //     $orderItem->size = $item['size'];
        //     $orderItem->price = $item['quantity'] * $item['price'];
        //     $orderItem->unit_price = $item['price'];
        //     $orderItem->quantity = $item['quantity'];
        //     $orderItem->save();
        // }

        return response()->json([
            'message' => 'You have successfully placed your order.',
            'id' => $order->id
        ], 201);
    }

    public function getOrderDetail($id, Request $request)
    {
        $order = Order::with('order_items', 'order_items.product')->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'data' => $order
        ], 200);
    }

    public function getOrders(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)->get();

        if ($orders->isEmpty()) {
            return response()->json(['message' => 'Orders not found'], 404);
        }

        return response()->json(['data' => $orders]);
    }

    public function checkOrderStripe(Request $request)
    {
        $stripeClient = new StripeClient([
            "api_key" => env("STRIPE_PRIVATE_KEY"),
            "stripe_version" => "2025-03-31.basil"
        ]);

        $session = $stripeClient->checkout->sessions->retrieve($request['session_id'], ['expand' => ['payment_intent']]);

        return response()->json($session, 200);
    }

    public function update($id, Request $request)
    {
        $order = Order::find($id);
        if (empty($request->cart)) {
            return response()->json([
                'message' => 'Your cart is empty'
            ], 400);
        }

        if(!$order){
            return response()->json([
                'message' => "Order doesn't exist."
            ], 400);
        }

        $order->name = $request->name;
        $order->email = $request->email;
        $order->address = $request->address;
        $order->mobile = $request->mobile;
        $order->state = $request->state;
        $order->city = $request->city;
        $order->zip = $request->zip;
        $order->grand_total = $request->grand_total;
        $order->subtotal = $request->subtotal;
        $order->discount = $request->discount;
        $order->shipping = $request->shipping;
        $order->payment_status = $request->payment_status;
        $order->status = $request->status;
        $order->user_id = $request->user()->id;
        $order->payment_method = $request->payment_method;
        $order->save();

        foreach ($request->cart as $key => $item) {
            $orderItem = new OrderItem();
            $orderItem->product_id = $item['product_id'];
            $orderItem->order_id = $order->id;
            $orderItem->name = $item['title'];
            $orderItem->size = $item['size'];
            $orderItem->price = $item['quantity'] * $item['price'];
            $orderItem->unit_price = $item['price'];
            $orderItem->quantity = $item['quantity'];
            $orderItem->save();
        }

        return response()->json([
            'message' => 'Order updated',
            'id' => $order->id
        ], 200);
    }

}
