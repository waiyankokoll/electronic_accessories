@extends('frontend.layout')
@section('content')
    <main>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                    <div class="col-10 col-sm-12 col-md-12 col-lg-7 mx-auto my-5">
                        <h2 class="text-center mb-4">{{ __('Register') }}</h2>
                        <form action="{{ route('register') }}" method="POST" >
                            @csrf
                             <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Name') }}</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus style="padding: 11px 10px;">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div> 
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" style="padding: 11px 10px;">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" style="padding: 11px 10px;">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" style="padding: 11px 10px;"> 
                            </div>
                             <div class="mb-3">
                                <label for="birthday" class="form-label">{{__('Birthday')}}</label>
                                <input type="date" name="birthday" class="form-control @error('birthday') is-invalid @enderror" id="birthday" placeholder="Enter your Birthday" style="padding: 11px 10px;">
                                @error('birthday')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                             <div class="mb-3">
                                <label for="address" class="form-label">{{__('Address')}}</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" placeholder="Enter your Address" name="address" ></textarea>
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-sm-8 col-md-6 col-lg-6 d-none d-lg-block">
                    <img src="Image/Sign_in_page_concept_illustration___Premium_Vector-removebg-preview.png" alt="" class="img-fluid my-auto" style="width: 150%;">
                </div>

            </div>

        </div>
    </main>
@endsection