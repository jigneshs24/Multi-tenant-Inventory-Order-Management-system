<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
class ShopController extends Controller
{
    public function createOrUpdate(Request $request){
        $validation = Validator::make($request->all(), [
            "name" => "required",
            "status" => "required",
        ]);
        if ($validation->fails()) {
            return ApiResponse::error($validation->errors()->first());
        }
        
        $user = User::with('shop')->where('id', Auth::user()->id)->first();
        if($user->shop){
            $user->shop->update([
                "name" => $request->name,
                "status" => $request->status,
            ]);
        }else{
           $shop = $user->shop()->create([
                "name" => $request->name,
                "status" => $request->status,
            ]);
            $user->shop_id = $shop->id;
            $user->save();
            
        }
       ApiResponse::success("Shop created successfully");
    }


    // public function index(){
    //     $shop = Shop::where("user_id", Auth::user()->id)->first();
    //     ApiResponse::success($shop);
    // }
}
