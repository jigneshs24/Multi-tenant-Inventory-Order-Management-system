<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function create(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "name" => "required",
            "email" => "required",
            "password" => "required",
        ]);
        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }

        $user = User::where("id", Auth::user()->id)->first();
        if (User::where("email", $request->email)->where("shop_id", $user->shop_id)->exists()) {
            return ApiResponse::error("Email already exists");
        }
        $staff = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "shop_id" => $user->shop_id,
            "role" => "staff",
        ]);

        return ApiResponse::success($staff, "Staff created successfully");
    }

    public function index(Request $request)
    {
        $user = User::where("id", Auth::user()->id)->first();
        $staff = User::where("shop_id", $user->shop_id)->where("role", "staff")->get();
        if ($staff->isEmpty()) {
            return ApiResponse::error("No staff found", [], 200);
        }
        return ApiResponse::success($staff, "Staff fetched successfully");
    }

    public function show(Request $request)
    {
        $user = User::where("id", Auth::user()->id)->first();
        $staff = User::where("shop_id", $user->shop_id)->where("role", "staff")->get();
        if ($staff->isEmpty()) {
            return ApiResponse::error("No staff found", [], 404);
        }
        return ApiResponse::success($staff, "Staff fetched successfully");
    }

    public function update(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "id" => "required",
            "name" => "required",
            // "password" => "required",
        ]);
        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }
        $staff = User::where("id", $request->id)->first();
        if (!$staff) {
            return ApiResponse::error("No staff found");
        }
        $staff->update($request->all());
        return ApiResponse::success($staff, "Staff updated successfully");
    }

    public function delete(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "id" => "required",
        ]);
        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }
        $staff = User::where("id", $request->id)->first();
        if (!$staff) {
            return ApiResponse::error("No staff found");
        }
        $staff->delete();
        return ApiResponse::success($staff, "Staff deleted successfully");
    }
}
