<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::instance(Auth::user()->id)->content();

        $total = 0;
        $has_carriage_cost = false;
        $carriage_cost = 0;

        foreach ($cart as $c) {
            $total += $c->qty * $c->price;
            if ($c->options->carriage) {
                $has_carriage_cost = true;
            }
        }

        if ($has_carriage_cost) {
            $total += env('CARRIAGE');
            $carriage_cost = env('CARRIAGE');
        }

        return view('carts.index', compact('cart', 'total', 'carriage_cost'));
    }

    public function store(Request $request)
    {
        Cart::instance(Auth::user()->id)->add([
            'id' => $request->id,
            'name' => $request->name,
            'qty' => $request->qty,
            'price' => $request->price,
            'weight' => $request->weight,
            'options' => [
                'image' => $request->image,
                'carriage' => $request->carriage,
            ]
        ]);

        return to_route('products.show', $request->get('id'));
    }

    

    // 注文履歴一覧
    public function cart_history_index()
    {
        $billings = DB::table('shoppingcart')
            ->where('instance', Auth::user()->id)
            ->where('buy_flag', true)
            ->get();

        return view('users.cart_history_index', compact('billings'));
    }

    // ⭐ 注文履歴詳細（最重要）
    public function cart_history_show($code)
    {
        $cart_info = DB::table('shoppingcart')
            ->where('code', $code)
            ->first();

        if (!$cart_info) {
            abort(404);
        }

        // ⭐ JOINしない（これがポイント）
        $cart_contents = DB::table('shoppingcart')
            ->where('code', $code)
            ->get();

        return view('users.cart_history_show', compact('cart_info', 'cart_contents'));
    }
}