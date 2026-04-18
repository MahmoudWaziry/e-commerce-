<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Product;


class ProductController extends Controller
{
     public function homeUserSide()
  {
    $products = Product::orderBy('id', 'desc')->limit(6)->get();
    return view('user.home', ['latest_products' => $products]);
  }
  public function userSideProducts($status)
  {
    if ($status == 'all') {
      $products = Product::paginate(5);
    } else {
      $products = Product::where('status', $status)->get();
    }
    return view('user.products', ['products' => $products]);
  }
  public function showProductUserSide($id)
  {
    $product = Product::findOrFail($id);
  $product->quantityInCart=session('cart') && array_key_exists($id, session('cart')) ? session('cart')[$id]['quantityInCart'] : "";
  $cartButtonStatues='addToCart';
    return view('user.show', ['product' => $product, 'cartButtonStatues'=>$cartButtonStatues]);
  }
}
