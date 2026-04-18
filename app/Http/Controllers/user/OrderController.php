<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        $shipping = session('shipping');
        $payment_method = session('payment_method');
        $cart = session('cart');
        $total = session('total');

        Order::create([
            'user_id' => Auth::user()->id,
            'name' => $shipping['name'],
            'phone' => $shipping['phone'],
            'address' => $shipping['address'],
            'city' => $shipping['city'],
            'payment_method' => $payment_method,
            'total' => $total,
            'status' => 'pending',
        ]);
        foreach ($cart as $id => $product) {
            OrderDetails::create([
                'order_id' => Order::latest()->first()->id,
                'product_id' => $product['product_id'],
                'product_name' => $product['product_name'],
                'quantity' => $product['quantityInCart'],
                'price' => $product['price'],
            ]);
        }
        session()->forget(['shipping', 'payment_method', 'cart', 'total']);

        return redirect()->route('userHome')->with('success', 'Your order has been placed successfully!');
    }
}
