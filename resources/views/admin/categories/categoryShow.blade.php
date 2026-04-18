@extends('admin.layout')
@section('content')
    <div class="container m-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
               
                <div class="card-header bg-dark text-white text-center mt-5">
                     @if (session()->has('success'))
                <div class="alert alert-success">{{session()->get('success')}}</div>
                    
                @endif
                    <h4>Category Details</h4>
                </div>

                <div class="card-body ">
                    <div class="row">

                        <!-- Image -->
                        <div class="col-md-4 text-center mb-3">
                            <img id="catImage" src="{{asset('storage/'.$category->image)}}"
                                 class="img-fluid rounded" alt="Category Image">
                        </div>

                        <!-- Info -->
                        <div class="col-md-8">
                            <h5 class="mb-3">
                                <strong>Name:</strong>
                                <span id="catName">{{$category->name}}</span>
                            </h5>

                            <p>
                                <strong>Description:</strong><br>
                                <span id="catDesc">
                                    {{$category->desc}}
                                </span>
                            </p>
                        </div>

                    </div>
                </div>

                <div class="card-footer text-center">
                    <a href="/categories" class="btn btn-secondary">Back</a>
                    <a href="{{url('category/editForm/'.$category->id)}}" class="btn btn-primary">Edit</a>
                      <form action="/category/delete/{{$category->id}}" method="post">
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