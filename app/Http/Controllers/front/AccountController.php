<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        $rules = [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(
                [
                    'errors' => $validator->errors()
                ],
                400
            );
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'customer';
        $user->save();

        return response()->json(
            ['message' => 'registered completed'],
            201
        );
    }

    public function login(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'email' => 'required|email',
                'password' => 'required'
            ]
        );

        if ($validator->fails()) {
            return response()->json(
                [
                    'errors' => $validator->errors()
                ],
                400
            );
        }

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return response()->json(
                [
                    'status' => 400,
                    'message' => 'Either email/password is incorrect.'
                ],
                400
            );
        }

        $user = User::find(Auth::user()->id);

        if ($user->role == 'customer') {
            $token = $user->createToken('token')->plainTextToken;
            return response()->json(
                [
                    'status' => 200,
                    'token' => $token,
                    'id' => $user->id,
                    'name' => $user->name
                ],
                200
            );
        } else {
            return response()->json(
                [
                    'status' => 400,
                    'message' => 'User not found'
                ],
                400
            );
        }
    }

    public function changePassword(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $oldPassword = $request->post("old_password");
        $newPassword = $request->post("new_password");

        if (!Hash::check($oldPassword, $user->password)) {
            return response()->json(['message' => "Old Password it's not correct", "email" => $user->email], 400);
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        return response()->json(['message' => "Password updated"], 200);
    }
}
