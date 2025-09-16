@extends('backend.layout')
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        
        <div class=" py-3 d-flex align-items-center justify-content-between">
            <h1 class="h3 mb-2 text-gray-800">Product Details</h1>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn float-right">Back</a>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class=""><strong> Product Name: </strong>{{ $product->name }}</h5>
                <p class=""> <strong> Product Price  :   </strong>{{ $product->price }}</p>
                <p class=""> <strong> Product Stock: </strong>{{ $product->stock }}</p>
                <p class=""> <strong> Product Category: </strong>{{ $product->category->name }}</p>
                <p class=""> <strong> Product Brand: </strong>{{ $product->brand->name }}</p>
                <p class=""> <strong> Product Description: </strong>{{ $product->description }}</p>
                <img src="{{ asset($product->image_path)}}" alt="" class="img-fluid">

            </div>
        </div>

    </div>
@endsection

