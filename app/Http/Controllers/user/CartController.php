<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request, $id)
    {
        $quantity = $request->quantity;
        if ($quantity <= 0) {
            $quantity = 1;
        }
        $product = Product::find($id);

        $cart_item = [
            'product_id' => $id,
            'product_name'=>$product->name,
            'price'=>$product->price,
            'quantityInCart' => $quantity
        ];
        if (session('cart')) {
            $cart = session('cart');
            if (array_key_exists($id, $cart)) {
                $cart[$id]['quantityInCart'] += $quantity;
            } else {
                $cart[$id] = $cart_item;
            }
        } else {
            $cart[$id] = $cart_item;
        }
        //  dd($cart[$id]['quantity']);
        session()->put('cart', $cart);
        return back();
        // dd(session('cart'));
    }
    public function editCartButton($product_id)
    {
        $product = Product::find($product_id);
        $quantityInCart = session('cart')[$product_id]['quantityInCart'];
        $cartButtonStatues = 'editCart';
        return view('user.show', compact('quantityInCart', 'product', 'cartButtonStatues'));
    }
    public function editCart(Request $request, $id)
    {
        $quantityInCart = $request->quantity;
        if ($quantityInCart <= 0) {
            $quantityInCart = 1;
        }
        if (session('cart')) {
            $cart = session('cart');

            if (array_key_exists($id, $cart)) {
                $cart[$id]['quantityInCart'] = $quantityInCart;
            }
        }
        session()->put('cart', $cart);
        return redirect()->route('myCart');
    }

    public function cart()
    {
        if (session('cart')) {
            $cart = session('cart');
            $products = [];
            $total = 0;
            foreach ($cart as $cart_item) {
                $product = Product::find($cart_item['product_id']);
                $quantityInCart = $cart_item['quantityInCart'];
                $product->quantityInCart = $quantityInCart;
                $total += $product->price * $quantityInCart;
                $products[] = $product;
            }
            session(['total' => $total]);
            return view('user.cart', compact('products', 'total'));
        } else {
            return view('user.cart', ['msg' => 'the cart is empty']);
        }
    }
    public function deleteFromCart($id)
    {
        if (session('cart')) {
            $cart = session('cart');
            if (array_key_exists($id, $cart)) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        return back();
    }
}
