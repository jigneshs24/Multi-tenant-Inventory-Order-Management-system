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
use Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        $user = Auth::user();

        $cart = Cart::with(['items'])->where('shop_id', $user->shop_id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return ApiResponse::error("Your cart is empty.");
        }

        DB::beginTransaction();

        try {
            // Calculate total
            $totalAmount = 0;
            foreach ($cart->items as $item) {
                $totalAmount += $item->product->price * $item->quantity;
            }

            // Create order
            $order = Order::create([
                'shop_id' => $user->shop_id,
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => 1, // default to "pending"
            ]);

            // Create order items
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price, // snapshot price
                ]);

                $product = Product::find($item->product_id);
                $product->stock -= $item->quantity;
                $product->save();
            }

            // Clear the cart
            $cart->items()->delete(); // or $cart->clear() depending on your cart structure

            Mail::to($order->user->email)->queue(new OrderPlacedMail($order));

            DB::commit();

            return ApiResponse::success($order, "Order placed successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error("Failed to place order. " . $e->getMessage());
        }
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


}
