@extends('backend.layout')
@section('content')
    <h1 class="h3 mb-2 text-gray-800">Create Category</h1>
    <p class="mb-3 text-primary bold"><a href="" class="fw-bold" style="text-decoration: none">Product</a> > Create</a>
    </p>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Create Book</h6>
            <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('categories.store')}}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="container">
                <div class="row">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <div class="w-75">
                      <input type="text" name="categoryName" class="form-control  @error('categoryName') is-invalid @enderror" value="{{old('bookName')}}" id="name" placeholder="...">
                      @error('categoryName')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="image" class="form-label">Image</label>
                    <div class="w-75">
                      <input type="file" name="categoryImage" class="form-control-file  @error('categoryImage') is-invalid @enderror" id="image" placeholder="...">
                      @error('categoryImage')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                </div>

              </div>
              
              
              {{-- <div class="row mb-3">
                <label for="category" class="col-sm-2 col-form-label">Author</label>
                <div class="col-sm-10">
                  <select name="bookAuthor" class="form-select form-control  @error('bookAuthor') is-invalid @enderror" id="author">
                    <option selected disabled>Choose...</option>
                    @foreach ($authors as $author)
                      <option value="{{$author->id}}" 
                        {{old('bookAuthor') == $author->id ? 'selected' : ''}}>{{$author->name}}</option>
                    @endforeach
                  </select>
                  @error('bookAuthor')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>
              </div>
              <div class="row mb-3">
                <label for="price" class="col-sm-2 col-form-label">Price</label>
                <div class="col-sm-10">
                  <input type="number" name="bookPrice" class="form-control  @error('bookPrice') is-invalid @enderror" value="{{old('bookPrice')}}" id="price" placeholder="...">
                  @error('bookPrice')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>
              </div>
              <div class="row mb-3">
                <label for="category" class="col-sm-2 col-form-label">Category</label>
                <div class="col-sm-10">
                  <select name="bookCategory" class="form-select form-control  @error('bookCategory') is-invalid @enderror" id="category">
                    <option selected disabled>Choose...</option>
                    @foreach ($categories as $category)
                      <option value="{{$category->id}}" 
                        {{old('bookCategory') == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
                    @endforeach
                  </select>
                  @error('bookCategory')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>
              </div>
              <div class="row mb-3">
                <label for="image" class="col-sm-2 col-form-label">Image</label>
                <div class="col-sm-10">
                  <input type="file" name="bookImage" class="form-control-file @error('bookImage') is-invalid @enderror" id="image" placeholder="...">
                  @error('bookImage')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>
              </div>
              <div class="row mb-3">
                <label for="description" class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                  <textarea name="bookDescription" class="form-control  @error('bookDescription') is-invalid @enderror" id="description">{{old('bookDescription')}}</textarea>
                  @error('bookDescription')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>
              </div> --}}
              <div class="row my-3 w-100">
                <div class="col-md-6 w-75">
                  <button type="submit" class="btn btn-primary w-75">Create</button>
                </div>
              </div>
            </form>
        </div>
    </div>

@endsection

