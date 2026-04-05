<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    // Login
    // public function login(Request $request)
    // {
    //     $this->validate($request, [
    //         'email'    => 'required|email',
    //         'password' => 'required|string',
    //     ]);

    //     $admin = Admin::where('email', $request->email)->first();

    //     if (!$admin || !Hash::check($request->password, $admin->password)) {
    //         return response()->json([
    //             'message' => 'Invalid email or password!'
    //         ], 401);
    //     }

    //     try {
    //         $token = JWTAuth::fromUser($admin);
    //     } catch (JWTException $e) {
    //         return response()->json([
    //             'message' => 'Could not create token!'
    //         ], 500);
    //     }

    //     return response()->json([
    //         'message' => 'Login successful!',
    //         'token'   => $token,
    //         'admin'   => [
    //             'id'    => $admin->id,
    //             'name'  => $admin->name,
    //             'email' => $admin->email,
    //         ]
    //     ]);
    // }
    public function login(Request $request)
{
    try {
        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin not found'], 404);
        }

        if (!Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Wrong password'], 401);
        }

        $token = JWTAuth::fromUser($admin);

        return response()->json([
            'message' => 'Login successful!',
            'token' => $token,
            'admin' => $admin
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ]);
    }
}

    // Logout
    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json(['message' => 'Logged out successfully!']);
        } catch (JWTException $e) {
            return response()->json(['message' => 'Failed to logout!'], 500);
        }
    }

    // Get logged in admin
    public function me()
    {
        try {
            $admin = JWTAuth::parseToken()->authenticate();
            return response()->json($admin);
        } catch (JWTException $e) {
            return response()->json(['message' => 'Unauthorized!'], 401);
        }
    }
}