<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request){
        $validation = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        } 

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;
        Auth::login($user);
        return ApiResponse::success([
            'token' => $token,
        ], 'User registered successfully');
    }

    public function login(Request $request){
        $validation = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
            'password' => 'required',
        ]);

        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }

        $user = User::where('email', $request->email)->first();
        if(!$user){
            return ApiResponse::error('User not found');
        }

        if(!Hash::check($request->password, $user->password)){
            return ApiResponse::error('Invalid credentials');
        }

        Auth::login($user);
        $token = $user->createToken('auth-token')->plainTextToken;

        return ApiResponse::success([
            'token' => $token,
        ], 'User logged in successfully');
    }

    public function logout()
    {
        $user = Auth::user();
    
        // Delete token if it exists (for API requests)
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }
    
        // Log out the session (for web login)
        Auth::logout();
    
        return ApiResponse::success('User logged out successfully');
    }
    
}
