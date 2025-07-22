<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'customer')->get();
        if ($users->count() == 0) {
            return response()->json([
                'message' => 'Users not found'
            ], 404);
        }

        return response()->json([
            'data' => $users
        ]);
    }
}
