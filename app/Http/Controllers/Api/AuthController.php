<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // REGISTER METHOD
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:users',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        $user->assignRole('client');

        return $this->apiResponse([
            'token' => $user->createToken('api')->plainTextToken,
            'role' => 'client'
        ], 'User created', true, 201);
    }

    // LOGIN METHOD
    public function login(Request $request)
    {
        $user = User::where('phone', $request->phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->apiResponse(null, 'Invalid credentials', false, 401);
        }

        if (!$user->is_active) {
            return $this->apiResponse(null, 'Account disabled', false, 403);
        }

        return $this->apiResponse([
            'token' => $user->createToken('api')->plainTextToken,
            'role' => $user->getRoleNames()->first()
        ], 'Authenticated');
    }

}
