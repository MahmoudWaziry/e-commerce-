@extends('user.layout.layout')
@section('content')
    <!-- Page Content -->

    <div class="page-heading ">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">Payment Details</h2>

            <div>
               {{-- resources/views/checkout/payment.blade.php --}}
<h2>Payment Method</h2>

<form method="POST" action="{{ route('paymentStore') }}">
    @csrf

    <div>
        <label>
            <input type="radio" name="payment_method" value="cash_on_delivery" checked>
            Cash on Delivery 🚚
        </label>
    </div>

    <div>
        <label>
            <input type="radio" name="payment_method" value="credit_card">
            Credit Card 💳
        </label>
    </div>

    @error('payment_method')
        <span>{{ $message }}</span>
    @enderror

    <button type="submit">Continue to Review</button>
</form>
            </div>



        </div>
    </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
@endsection
