@extends('admin.layout')
@section('content')




<div class="container mt-5 bg-dark">
    <h2 class="text-center m-4">Categories</h2>
     
    @if (session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
        
    @endif

    <div class="table-responsive">
        <table class="table table-bordered  table-hover align-middle text-center text-white">
            <thead class="table-dark ">
                <tr>
                    <th>NO.</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody id="categoriesBody">
                <!-- JS will insert rows -->
                @if (count($categories))
                   @foreach ( $categories as $category )
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><a href="category/show/{{$category->id}}">{{ $category->name }}</a></td>
                        <td>{{ $category->desc }}</td>
                        <td><img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" style="width: 50px; height: 50px;"></td>
                    </tr>
                @endforeach
                @else
                    <div class="alert alert-danger">{{'no categories found'}}</div>
                @endif
              
            </tbody>
        </table>
        <div class="d-flex justify-content-end mb-3">
            <a class="btn btn-primary mt-5" href="categoryAddForm">Add Category</a>
        </div>
        <div class="d-flex justify-content-center">{{$categories->links()}}</div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>


@endsection