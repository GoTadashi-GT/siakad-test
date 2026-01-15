<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required', // username or email
            'password' => 'required',
            'role'     => 'required'
        ]);

        $user = User::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        } else if ($user->role != $request->role) {
            return response()->json([
                'message' => 'Invalid role'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login success',
            'token'   => $token,
            'user'    => [
                'username' => $user->username,
                'email'    => $user->email,
                'role'     => $user->role,
            ],
            'redirect_url' => '/' . $user->role . '/dashboard'
        ]);
    }

    public function logout(Request $request)
    {
        // return response()->json([
        //     'message' => 'Logout success'
        // ]);

        // $request->user()->tokens()->delete();
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout success'
        ]);
    }
}
