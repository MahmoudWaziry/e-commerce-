@extends('user.layout.layout')
@section('content')
    <div class="page-heading products-heading header-text">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="text-content">
                        <h4>new arrivals</h4>
                        <h2>sixteen products</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="products">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="filters">
                        <ul>
                            <li class="active" data-filter="*">All Products</li>
                            <li data-filter=".featured">Featured</li>
                            <li data-filter=".flashDeals">Flash Deals</li>
                            <li data-filter=".lastMinute">Last Minute</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="filters-content">
                        <div class="row grid">
                           @if (count($products))
                                @foreach ($products as $product)
                                <div class="col-lg-4 col-md-4 all {{ $product->status }}">
                                    <div class="product-item">
                                        <a href="{{ route('showProduct', $product->id) }}"><img
                                                src="{{ asset('storage/' . $product->image) }}" alt=""></a>
                                        <div class="down-content">
                                            <a href="{{ route('showProduct', $product->id) }}">
                                                <h4>{{ $product->name }}</h4>
                                            </a>
                                            <h6>{{ $product->price }}</h6>
                                            <p>{{ $product->description }}</p>
                                            <ul class="stars">
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                                <li><i class="fa fa-star"></i></li>
                                            </ul>
                                            <span>Reviews (12)</span>
                                        </div>
                                        <div class="row justify-content-center">
                                            <form action="{{ Auth::check() ? route('addToCart', $product->id) : route('login') }}" method="post">
                                                @csrf
                                                <input type="number" name="quantity">
                                                <button type="submit" name="addtocart"><a class="cart " href=""><i class="fa fa-shopping-cart "></i></a></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @else
                            <div class="alert alert-danger">{{'no products found'}}</div>
                           @endif

                        </div>
                    </div>
                </div>
                <div class="container col-md-12">
                    <div class="row justify-content-center">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
