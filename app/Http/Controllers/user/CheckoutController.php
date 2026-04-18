<?php
namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
   public function shippingForm()
   {
      return view('user.checkout.shipping');
   }
   public function shippingStore(Request $request)
   {
      $shipping = $request->validate([
         'name'    => 'required|string|max:255',
         'phone'   => 'required|string|max:20',
         'address' => 'required|string|max:255',
         'city'    => 'required|string|max:100',
      ]);
      session(['shipping' => $shipping]);
      $shipping = session('shipping');
      return redirect()->route('payment');
   }

   public function paymentForm()
   {
      return view('user.checkout.payment');
   }
   public function paymentStore(Request $request)
   {
      $payment_method = $request->validate([
         'payment_method' => 'required |in:cash_on_delivery,credit_card'
      ]);
    //  session()->put('payment_method', $payment_method['payment_method']);
      session(['payment_method' => $payment_method['payment_method']]);
      return redirect()->route('checkoutReview');
   }

   public function checkoutReview()
   {
      $cart = session('cart');
      $shipping = session('shipping');
      $payment_method = session('payment_method');
      $total = session('total');
      return view('user.checkout.review', compact('cart', 'payment_method', 'shipping', 'total'));
   }
}
