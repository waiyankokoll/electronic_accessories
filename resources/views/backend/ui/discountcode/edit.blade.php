@extends('backend.layout')
@section('content')
    <h1 class="h3 mb-2 text-gray-800">Edit Book</h1>
    <p class="mb-3 text-primary bold"><a href="" class="fw-bold" style="text-decoration: none">Product</a> > Edit</a>
    </p>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Edit Book</h6>
            <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm float-right">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('discount_codes.update' , $discountCode->id)}}" method="POST">
              @csrf
              @method('PUT')
              <div class="container">
                <div class="row">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Discount Code</label>
                    <div class="w-75">
                      <input type="text" name="discountCode" class="form-control  @error('discountCode') is-invalid @enderror" id="name" placeholder="Enter discount code" value="{{old('discountCode', $discountCode->code)}}">
                      @error('discountCode')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="type" class="form-label">Type</label>
                    <div class="w-75">
                      <select name="type" id="type" required class="form-select form-control @error('type') is-invalid @enderror">
                          <option value="fixed" {{ (old('type', $discountCode->type) == 'fixed') ? 'selected' : '' }}>Fixed</option>
                          <option value="percent" {{ (old('type', $discountCode->type) == 'percent') ? 'selected' : '' }}>Percent</option>
                      </select>
                      @error('type')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="value" class="form-label">Value</label>
                    <div class="w-75">
                      <input type="number" name="value" class="form-control  @error('value') is-invalid @enderror" id="value" placeholder="Enter Value" value="{{old('discountCode', $discountCode->value)}}">
                      @error('value')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="name" class="form-label">Minimum Order Amount</label>
                    <div class="w-75">
                      <input type="number" step="0.01" name="min_order_amount" class="form-control  @error('minOrderAmount') is-invalid @enderror" id="" placeholder="Enter Minimum Order Amount" value="{{old('discountCode', $discountCode->min_order_amount)}}">
                      @error('minOrderAmount')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                  </div>
                  <div class="col-md-6">
                    <label for="name" class="form-label">Expiry Date</label>
                    <div class="w-75">
                      <input type="date" name="expiry_date" class="form-control  @error('expiry_date') is-invalid @enderror" id="" placeholder="Enter Expiry Date" value="{{old('discountCode', $discountCode->expiry_date)}}">
                      @error('expiry_date')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>


                  </div>
                  <div class="col-md-6">
                    <label for="name" class="form-label">Usage Limit</label>
                    <div class="w-75">
                      <input type="number" name="usage_limit" class="form-control  @error('usageLimit') is-invalid @enderror" id="" placeholder="Enter Usage Limit" value="{{old('discountCode', $discountCode->usage_limit)}}">
                      @error('usageLimit')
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

