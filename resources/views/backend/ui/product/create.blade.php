@extends('backend.layout')
@section('content')
    <h1 class="h3 mb-2 text-gray-800">Create Product</h1>
    <p class="mb-3 text-primary bold"><a href="" class="fw-bold" style="text-decoration: none">Product</a> > Create</a>
    </p>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Create Product</h6>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('products.store')}}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="container">
                <div class="row">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <div class="w-75">
                      <input type="text" name="productName" class="form-control  @error('productName') is-invalid @enderror" value="{{old('productName')}}"  id="name" placeholder="...">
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
                      <input type="number" name="productStock" class="form-control @error('productStock') is-invalid @enderror" value="{{old('productStock')}}" id="stock" placeholder="...">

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
                      <input type="number" name="productPrice" class="form-control  @error('productPrice') is-invalid @enderror" value="{{old('productPrice')}}" id="price" placeholder="...">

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
                            <option value="{{$category->id}}" {{old('productCategory') == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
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
                          <option value="{{$brand->id}}" {{old('productBand') == $brand->id ? 'selected' : ''}}>{{$brand->name}}</option>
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
                      <input type="file" name="productImage" class="form-control-file  @error('productImage') is-invalid @enderror" id="image" placeholder="...">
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
                      <textarea name="productDescription" class="form-control  @error('productDescription') is-invalid @enderror" id="description">{{old('productDescription')}}</textarea>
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
                  <button type="submit" class="btn btn-primary w-75">Create</button>
                </div>
              </div>
            </form>
        </div>
    </div>

@endsection

