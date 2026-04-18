@extends('admin.layout')
@section('content')
  <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow mt-5">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Add Category</h4>
                </div>

                <div class="card-body">
                    <form id="categoryForm" action="{{url('category/update/'.$category->id)}}" method="POST" enctype="multipart/form-data">
                       @csrf
                       @method('put')
                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter category name" value="{{$category->name}}">
                        </div>
                        @error('name')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name='desc' id="desc" rows="3"  placeholder="Enter description">{{$category->desc}}</textarea>
                        </div>
                           @error('desc')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror

                        <!-- Image -->
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file"name='image' class="form-control" id="image">
                            <img src="{{asset('storage/'.$category->image)}}" class="w-50" alt="" srcset="">
                        </div>
                           @error('image')
                            <div class="alert alert-danger">{{$message}}</div>
                        @enderror

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">update Category</button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>

    @endsection
