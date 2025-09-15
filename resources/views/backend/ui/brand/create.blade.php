@extends('backend.layout')
@section('content')
    <h1 class="h3 mb-2 text-gray-800">Create Book</h1>
    <p class="mb-3 text-primary bold"><a href="" class="fw-bold" style="text-decoration: none">Product</a> > Create</a>
    </p>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Create Book</h6>
            <a href="{{ route('brands.index') }}" class="btn btn-primary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('brands.store')}}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="container">
                <div class="row">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <div class="w-75">
                      <input type="text" name="brandName" class="form-control  @error('brandName') is-invalid @enderror" value="{{old('bookName')}}" id="name" placeholder="...">
                      @error('brandName')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="image" class="form-label">Image</label>
                    <div class="w-75">
                      <input type="file" name="brandImage" class="form-control-file  @error('brandImage') is-invalid @enderror" id="image" placeholder="...">
                      @error('brandImage')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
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

