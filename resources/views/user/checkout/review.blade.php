@extends('user.layout.layout')
@section('content')
    <!-- Page Content -->

    <div class="page-heading ">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">Review Your Order</h2>

            <div>
                {{-- resources/views/checkout/review.blade.php --}}

                {{-- المنتجات --}}
                <h3>Products</h3>
                @foreach ($cart as $id => $product)
                    <div>
                        <span>{{ $product['product_name'] }}</span>
                        <span>{{ $product['quantityInCart'] }} x {{ $product['price'] }} EGP</span>
                        <span>= {{ $product['quantityInCart'] * $product['price'] }} EGP</span>
                    </div>
                @endforeach
                <hr>
                <strong>Total: {{ $total }} EGP</strong>

                {{-- بيانات الشحن --}}
                <h3>Shipping Details</h3>
                <p>Name: {{ $shipping['name'] }}</p>
                <p>Phone: {{ $shipping['phone'] }}</p>
                <p>Address: {{ $shipping['address'] }}, {{ $shipping['city'] }}</p>
                {{-- طريقة الدفع --}}
                <h3>Payment Method</h3>
                <p>{{ $payment_method == 'cash_on_delivery' ? '🚚 Cash on Delivery' : '💳 Credit Card' }}</p>

                {{-- زرار التأكيد --}}
                @if ($payment_method == 'cash_on_delivery')
                    <form method="POST" action="{{ route('placeOrder') }}">
                        @csrf
                        <button type="submit">✅ Place Order</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('checkout.stripe') }}">
                        @csrf
                        <button type="submit">💳 Pay with Card</button>
                    </form>
                @endif

                <a href="{{ route('payment') }}">← Back</a>
            </div>

        </div>
    </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
@endsection
