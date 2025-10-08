<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;
use App\Helpers\ApiResponse;

class ProductController extends Controller
{
    // Create Product
    public function create(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "name" => "required|string",
            "sku" => "required|string|unique:products,sku",
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "status" => "sometimes|in:1,2",
        ]);

        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }

        $user = Auth::user();

        $product = Product::create([
            "shop_id" => $user->shop_id,
            "name" => $request->name,
            "sku" => $request->sku,
            "price" => $request->price,
            "stock" => $request->stock,
            "status" => $request->status ?? 1,
        ]);

        return ApiResponse::success($product, "Product created successfully");
    }

    // List Products
    public function index(Request $request)
    {
        $user = Auth::user();
        $products = Product::where("shop_id", $user->shop_id)->get();

        if ($products->isEmpty()) {
            return ApiResponse::error("No products found", [], 200);
        }

        return ApiResponse::success($products, "Products fetched successfully");
    }

    // Show single Product
    public function show(Request $request, $id)
    {
        $user = Auth::user();
        $product = Product::where("shop_id", $user->shop_id)->where("id", $id)->first();

        if (!$product) {
            return ApiResponse::error("Product not found", [], 404);
        }

        return ApiResponse::success($product, "Product fetched successfully");
    }

    // Update Product
    public function update(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "id" => "required|exists:products,id",
            "name" => "required|string",
            "sku" => "required|string|unique:products,sku," . $request->id,
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "status" => "sometimes|in:1,2",
        ]);

        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }

        $user = Auth::user();
        $product = Product::where("shop_id", $user->shop_id)->where("id", $request->id)->first();

        if (!$product) {
            return ApiResponse::error("Product not found");
        }

        $product->update([
            "name" => $request->name,
            "sku" => $request->sku,
            "price" => $request->price,
            "stock" => $request->stock,
            "status" => $request->status ?? $product->status,
        ]);

        return ApiResponse::success($product, "Product updated successfully");
    }

    // Delete Product
    public function delete(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "id" => "required|exists:products,id",
        ]);

        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }

        $user = Auth::user();
        $product = Product::where("shop_id", $user->shop_id)->where("id", $request->id)->first();

        if (!$product) {
            return ApiResponse::error("Product not found");
        }

        $product->delete();

        return ApiResponse::success($product, "Product deleted successfully");
    }
}
