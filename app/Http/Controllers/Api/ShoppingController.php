<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Auth;
use DB;
use Illuminate\Http\Request;

class ShoppingController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where("status", '==', 1)->get();

        if ($products->isEmpty()) {
            return ApiResponse::error("No products found", [], 200);
        }

        return ApiResponse::success($products, "Products fetched successfully");
    }

    public function placeOrder()
    {
        $user = Auth::user();
        $cart = Cart::with('items.product')->where('shop_id', $user->shop_id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return ApiResponse::error('Your cart is empty', [], 422);
        }

        DB::beginTransaction();

        try {
            $total = 0;

            // Create order
            $order = Order::create([
                'shop_id' => $user->shop_id,
                'user_id' => $user->id,
                'total_amount' => 0, // will update later
                'status' => 1
            ]);

            // Create order items
            foreach ($cart->items as $item) {
                $subtotal = $item->product->price * $item->quantity;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            // Update total amount
            $order->update(['total_amount' => $total]);

            // Clear cart
            $cart->items()->delete();

            DB::commit();

            return ApiResponse::success($order, 'Order placed successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error('Something went wrong. Try again later.', [], 500);
        }
    }
}
