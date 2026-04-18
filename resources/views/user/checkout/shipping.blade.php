@extends('user.layout.layout')
@section('content')
    <!-- Page Content -->

      <div class="page-heading ">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">Shipping Details</h2>
           
             <div>
                    <form method="POST" class="" action="{{ route('shippingStore') }} ">
                        @csrf

                        <div>
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}">
                            @error('name')
                                <div>{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}">
                            @error('phone')
                                <div>{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label>Address</label>
                            <input type="text" name="address" value="{{ old('address') }}">
                            @error('address')
                                <div>{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label>City</label>
                            <input type="text" name="city" value="{{ old('city') }}">
                            @error('city')
                                <div>{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit">Continue to Payment</button>
                    </form>
                </div>
           


        </div>
    </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
@endsection

