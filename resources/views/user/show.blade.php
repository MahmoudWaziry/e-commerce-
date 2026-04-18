@extends('user.layout.layout')
@section('content')
    <div class="page-heading ">
        <div class="container ">
            <div class="row  justify-content-center ">
                <div class="col-md-12">
                    <div class="card shadow ">
                        <div class="card-header  text-danger text-center ">
                            <h3>Product Details</h3>
                        </div>
                        <div class="card-body ">
                            <div class="row">
                                <!-- Image -->
                                <div class="col-md-6 text-center ">
                                    <img id="catImage" src="{{ asset('storage/' . $product->image) }}"
                                        class="img-fluid rounded" alt="Category Image">
                                </div>
                                <!-- Info -->
                                <div class="col-md-6">
                                    <h5>
                                        <strong>Name:</strong>
                                        <span id="catName">{{ $product->name }}</span>
                                    </h5>
                                    <h6>
                                        <strong>Description:</strong>
                                        <span id="catDesc">
                                            {{ $product->desc }}
                                        </span>
                                    </h6>
                                    <h6>
                                        <strong>price:</strong>
                                        <span id="catPrice">
                                            {{ round($product->price) }}
                                        </span>
                                    </h6>
                                    <h6>
                                        <strong>category:</strong>
                                        <span id="catCategory">
                                            {{ $product->category->name }}
                                        </span>
                                    </h6>
                                    <h6>
                                        @auth
                                            <div class="row justify-content-center">



                                                <form action="{{ route($cartButtonStatues, $product->id) }}" method="post">
                                                    @csrf
                                                    <input type="number" value="{{ $quantityInCart ?? '' }}" name="quantity">
                                                    <button type="submit" name="{{ $cartButtonStatues }}" value="add">
                                                        <a class="cart " href="">
                                                            <i class="fa fa-shopping-cart "></i>
                                                        </a>
                                                    </button>
                                                </form>

                                            </div>
                                        @endauth
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
