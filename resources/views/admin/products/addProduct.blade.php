@extends('admin.layout')
@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow mt-5">
                    <div class="card-header bg-dark text-white text-center">
                        <h4>Add Product</h4>
                    </div>

                    <div class="card-body">
                        <form id="categoryForm" action="{{ route('storeProduct') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label"> Product Name</label>
                                <input type="text" class="form-control" name="name" id="name"
                                    placeholder="Enter product name" value="{{ old('name') }}">
                            </div>
                            @error('name')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name='desc' id="desc" rows="3" placeholder="Enter description">{{ old('desc') }}</textarea>
                            </div>
                            @error('desc')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            <div class="mb-3">
                                <label class="form-label">product price</label>
                                <input type="number" class="form-control" name="price" id="name"
                                    placeholder="Enter quantity" value="{{ old('price') }}">
                            </div>
                            @error('price')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            <div class="mb-3">
                                <label class="form-label">product quantity</label>
                                <input type="number" class="form-control" name="quantity" id="name"
                                    placeholder="Enter quantity" value="{{ old('quantity') }}">
                            </div>
                            @error('quantity')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            <div class="mb-3">
                                <label for="formFile" class="form-label">category:</label>
                                <select class="form-control " name="category_id">
                                    <option value="">choose..</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('category_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror

                            <label for="formFile" class="form-label">status:</label>
                            <select class="form-control " name="category_id">
                                <option value="">choose..</option>
                                <option value="featured">featured</option>
                                <option value="flashDeals">flashDeals</option>
                                <option value="lastMinute">lastMinute</option>

                            </select>
                    </div>
                    @error('status')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <!-- Image -->
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file"name='image' class="form-control" id="image">
                    </div>
                    @error('image')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <!-- Buttons -->
                    <div class="d-flex justify-content-between">
                        <button type="reset">reset</button>
                        <button type="submit" class="btn btn-primary">Add product</button>
                    </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
    </div>
@endsection
