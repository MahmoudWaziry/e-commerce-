@extends('admin.layout')
@section('content')
    <div class="container mt-5 bg-dark">
        <h2 class="text-center m-4">products</h2>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered  table-hover align-middle text-center text-white">
                <thead class="table-dark ">
                    <tr>
                        <th scope="col" scope="col">NO.</th>
                        <th scope="col">Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">category</th>
                        <th scope="col">status</th>
                        <th scope="col">Image</th>
                        <th scope="col">Aciton</th>
                    </tr>
                </thead>
                <tbody id="categoriesBody">
                    <!-- JS will insert rows -->
                    @foreach ($products as $product)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td><a href="{{ route('showProduct', $product->id) }}">{{$product->name }}</a></td>
                            <td>{{ $product->desc }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->status }}</td>
                            <td><img src="{{ asset("storage/$product->image") }}" width="100px" alt=""
                                    srcset="">
                            </td>
                            <td>
                                <div class="d-flex justify-content-center   gap-3">
                                    <form action="{{ route('deleteProduct', $product->id) }}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-danger">delete</button>
                                    </form>

                                    <a class="btn btn-success" href="{{ url('product/editForm/' . $product->id) }}">edit</a>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-end mb-3">
                <a class="btn btn-primary mt-5" href="{{ url('product/addForm') }}">Add product</a>
            </div>
            <div class="d-flex justify-content-center"></div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
@endsection
