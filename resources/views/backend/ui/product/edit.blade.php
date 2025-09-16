@extends('backend.layout')
@section('content')
    <h1 class="h3 mb-2 text-gray-800">Edit Product</h1>
    <p class="mb-3 text-primary bold"><a href="" class="fw-bold" style="text-decoration: none">Product</a> > Edit</a>
    </p>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Edit Book</h6>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('products.update', $product->id)}}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')
              <div class="container">
                <div class="row">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <div class="w-75">
                      <input type="text" name="productName" class="form-control  @error('productName') is-invalid @enderror" value="{{ $product->name}}" id="name" placeholder="...">
                      @error('productName')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="stock" class="form-label">Stock</label>
                    <div class="w-75">
                      <input type="number" name="productStock" class="form-control @error('productStock') is-invalid @enderror" value="{{$product->stock}}" id="stock" placeholder="...">

                      @error('productStock')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6 mt-2">
                    <label for="price" class="form-label">Price</label>
                    <div class="w-75">
                      <input type="number" name="productPrice" class="form-control  @error('productPrice') is-invalid @enderror" value="{{$product->price}}" id="price" placeholder="...">

                      @error('productPrice')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                  </div>
                  <div class="col-md-6 mt-2">
                    <label for="category" class="form-label">Category</label>
                    <div class="w-75">
                      <select name="productCategory" class="form-select form-control @error('productCategory') is-invalid @enderror" id="category">
                        <option selected disabled>Choose...</option>
                        
                          @foreach ($categories as $category)
                            <option value="{{$category->id}}" {{$product->category_id == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
                          @endforeach
                        
                      </select>
                      @error('productCategory')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                  </div>
                  <div class="col-md-6 mt-2">
                    <label for="band" class="form-label">Band</label>
                    <div class="w-75">
                      <select name="productBand" class="form-select form-control  @error('productBand') is-invalid @enderror" id="band">
                        <option selected disabled>Choose...</option>
                        
                           @foreach ($brands as $brand)
                            <option value="{{$brand->id}}" {{$product->brand_id == $brand->id ? 'selected' : ''}}>{{$brand->name}}</option>
                          @endforeach
                        
                      </select>
                      @error('productBand')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                  </div>
                  <div class="col-md-6 mt-2">
                    <label for="image" class="form-label">Image</label>
                    <div class="w-75">
                      <input type="file" name="productImage" class="form-control-file  @error('productImage') is-invalid @enderror" id="image" placeholder="..." value="{{$product->image_path}}">
                      @if ($product->image_path)
                        <div class="mt-2">
                          <img src="{{ asset($product->image_path) }}" alt="Current Book Image" width="120" style="border: 1px solid #ccc; border-radius: 5px;">
                        </div>
                      @endif
                      @error('productImage')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                  </div>
                  <div class="col-md-6 mt-2">
                    <label for="description" class="form-label">Description</label>
                    <div class="w-75">
                      <textarea name="productDescription" class="form-control  @error('productDescription') is-invalid @enderror" id="description">{{$product->description}}</textarea>
                      @error('productDescription')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                  </div>
                  
                </div>
              </div>
              <div class="row my-3 w-100">
                <div class="col-md-6 w-75">
                  <button type="submit" class="btn btn-primary w-75">Update</button>
                </div>
              </div>
            </form>
        </div>
    </div>

@endsection

