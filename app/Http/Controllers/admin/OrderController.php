<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request){
        $orders = Order::orderBy('created_at','desc')
        ->get();

        if($orders->isEmpty()){
            return response()->json([
                'message' => 'Not Orders'
            ], 404);
        }

        return response()->json([
            'data' => $orders
        ]);
    }

    public function show($id){
        $order = Order::with('order_items', 'order_items.product')->find($id);

        if(!$order){
            return response()->json(['message'=> 'Order not found'], 404);
        }

        return response()->json(['data' => $order]);
    }

    public function update($id, Request $request){
        $order = Order::find($id);

        if(!$order){
            return response()->json([
                'message' => 'Order not found.'
            ],404);
        }

        $order->status = $request->status;
        $order->payment_status = $request->payment_status;
        $order->save();

        return response()->json([
            'data' => $order,
            'message' => 'Order updated successfully'
        ]);

    }

}
