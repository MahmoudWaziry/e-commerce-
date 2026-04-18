@extends('admin.layout')
@section('content')
    <div class="container  m-10">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow mt-5">
               
                <div class="card-header  text-white text-center mt-5">
                     @if (session()->has('success'))
                <div class="alert alert-success">{{session()->get('success')}}</div>
                    
                @endif
                    <h4 >product Details</h4>
                </div>

                <div class="card-body ">
                    <div class="row">

                        <!-- Image -->
                        <div class="col-md-4 text-center mb-3">
                            <img id="catImage" src="{{asset('storage/'.$product->image)}}"
                                 class="img-fluid rounded" alt="Category Image">
                        </div>

                        <!-- Info -->
                        <div class="col-md-8">
                            <h5 class="mb-3">
                                <strong>Name:</strong>
                                <span id="catName">{{$product->name}}</span>
                            </h5>

                            <h6>
                                <strong>Description:</strong><br>
                                <span id="catDesc">
                                    {{$product->desc}}
                                </span>
                            </h6>
                            <p>
                                  <strong>price:</strong><br>
                                <span id="catPrice">
                                    {{$product->price}}
                                </span>
                            </p>
                             <p></p>
                                  <strong>category:</strong><br>
                                <span id="catCategory">
                                    {{$product->category->name}}
                                </span>
                             </p>
                                  <strong>quantity:</strong><br>
                                <span id="catQuantity">
                                    {{$product->quantity}}
                                </span>

                        </div>

                    </div>
                </div>

                <div class="card-footer text-center">
                    <a href="{{url('products')}}" class="btn btn-secondary">Back</a>
                    <a href="{{url('product/editForm/'.$product->id)}}" class="btn btn-primary">Edit</a>
                      <form action="{{route('deleteProduct',$product->id)}}" method="post">
                    @csrf
                    @method('delete')
                    <button class="btn btn-danger">delete</button>
                </form>
                </div>
              
            </div>

        </div>
    </div>
</div>

@endsection