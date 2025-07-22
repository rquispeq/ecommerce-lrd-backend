<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function getGeneralInfo()
    {
        $products = Product::where('status', 1)->get();
        $orders = Order::all();
        $users = User::all();
        $response = [
            'products' => $products->count(),
            'orders' => $orders->count(),
            'users' => $users->count()
        ];

        return response()->json(['data' => $response]);
    }
}
