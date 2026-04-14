<?php

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class CashierController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $cart = session()->get('cart', []);

        return view('petugas.kasir', compact('products', 'cart'));
    }

    // tambah ke cart
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1,
                'image' => $product->image
            ];
        }

        session()->put('cart', $cart);
        return back();
    }

    // update qty (+ / -)
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart');

        if($request->action == 'plus') {
            $cart[$id]['qty']++;
        } else {
            $cart[$id]['qty']--;

            if($cart[$id]['qty'] <= 0) {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);
        return back();
    }

    public function remove($id)
    {
        $cart = session()->get('cart');
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back();
    }
}
