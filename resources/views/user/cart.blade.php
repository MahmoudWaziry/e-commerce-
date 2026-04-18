@extends('user.layout.layout')
@section('content')
    <div class="page-heading ">
        <div class="container">
            <h2 class="text-center mb-4 text-danger">cart Details</h2>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('cart'))
                <div class="table-responsive">
                    <table class="table table-bordered  table-hover align-middle text-center text-white">
                        <thead class="table-dark ">
                            <tr>
                                <th scope="col" scope="col">NO.</th>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Image</th>
                                <th scope="col">Aciton</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesBody" class="text-dark">
                            <!-- JS will insert rows -->

                            @foreach ($products as $product)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td><a href="{{ route('showProduct', $product->id) }}">{{ $product->name }}</a></td>
                                    <td>{{ $product->desc }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->quantityInCart }}</td>
                                    <td><img src="{{ asset("storage/$product->image") }}" width="100px" alt=""
                                            srcset="">
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center   gap-3">
                                            <form action="{{ route('deleteFromCart', $product->id) }}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger">delete</button>
                                            </form>

                                            <a class="btn btn-success"
                                                href="{{ route('editCartButton', $product->id) }}">edit</a>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <strong>total:{{ $total }}EGP</strong>
                    <br>
                    <a href="{{ route('shipping') }}"><button>checkout</button></a>
                @else
                    <div class="alert alert-danger">{{ $msg }}</div>
            @endif


        </div>
    </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>


@endsection
