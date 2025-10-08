<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Product, User};

use Illuminate\Support\Facades\Auth;
class PageController extends Controller
{
    public function login(Request $request)
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        return view('auth.register');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();

        $data = [
            'userCount' => User::where('shop_id', $user->shop_id)->count(),
            'orderCount' => \App\Models\Order::where('shop_id', $user->shop_id)->count(),
            'productCount' => \App\Models\Product::where('shop_id', $user->shop_id)->count(),
        ];

        return view('dashboard', compact('data'));
    }


    public function shop(Request $request)
    {
        $user = User::with('shop')->where('id', Auth::user()->id)->first();
        return view('shop', compact('user'));
    }

    public function staff(Request $request)
    {
        return view('staff.index');
    }
    public function staffCreate(Request $request)
    {
        return view('staff.create');
    }
    public function staffEdit(Request $request)
    {
        $user = User::find($request->id);
        return view('staff.update', compact('user'));
    }
    public function product(Request $request)
    {
        return view('product.index');
    }
    public function productCreate(Request $request)
    {
        return view('product.create');
    }
    public function productEdit(Request $request)
    {
        $product = Product::find($request->id);
        return view('product.update', compact('product'));
    }
    public function shopping(Request $request)
    {
        return view('shopping.index');
    }
}
