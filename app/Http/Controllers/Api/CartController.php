<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use Auth;
use Illuminate\Http\Request;
use Validator;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors()->first());
        }

        $user = Auth::user();

        $cart = Cart::firstOrCreate([
            'shop_id' => $user->shop_id
        ]);

        $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            $cart->items()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }

        return ApiResponse::success([], 'Product added to cart');
    }

    public function getCart()
    {
        $user = Auth::user();
        $cart = Cart::with('items.product')->where('shop_id', $user->shop_id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return ApiResponse::error('Cart is empty', [], 200);
        }

        return ApiResponse::success($cart, 'Cart fetched successfully');
    }

    public function updateCartItem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors()->first());
        }

        $user = Auth::user();
        $cart = Cart::where('shop_id', $user->shop_id)->first();

        if (!$cart) {
            return ApiResponse::error('Cart not found', [], 404);
        }

        $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

        if (!$cartItem) {
            return ApiResponse::error('Item not found in cart', [], 404);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return ApiResponse::success([], 'Cart item updated');
    }

    public function removeCartItem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors()->first());
        }

        $user = Auth::user();
        $cart = Cart::where('shop_id', $user->shop_id)->first();

        if (!$cart) {
            return ApiResponse::error('Cart not found', [], 404);
        }

        $cart->items()->where('product_id', $request->product_id)->delete();

        return ApiResponse::success([], 'Item removed from cart');
    }


    public function isAddToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
        ]);

        if ($validator->fails()) {
            return ApiResponse::error($validator->errors()->first());
        }

        $user = Auth::user();
        $cart = Cart::where('shop_id', $user->shop_id)->first();

        if (!$cart) {
            return ApiResponse::error('Cart not found', [], 404);
        }

        $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

        if ($cartItem) {
            return ApiResponse::success(true, 'Item found in cart');
        }

        return ApiResponse::success(false, 'Item not found in cart');
    }
}
