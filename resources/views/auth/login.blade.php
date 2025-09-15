@extends('frontend.layout')
@section('content')
    <main>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-8 col-md-6 col-lg-6">
                    <div class="col-8 col-sm-7 col-md-7 col-lg-7 mx-auto my-5">
                        <h2 class="text-center mb-4">{{ __('Login') }}</h2>
                        <form method="POST" action="{{ route('login') }}" >
                            @csrf
                            <div class="mb-3">
                                <label for="email" class=" form-label text-md-end">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus style="padding: 11px 10px;">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label text-md-end">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" style="padding: 11px 10px;">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3 form-check">
                               <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                                <p class="float-end">
                                    @if (Route::has('password.request'))
                                    <a class=" " href="{{ route('password.request') }}" style="text-decoration: none;">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                                </p>
                            </div>
                            <div class="d-grid">
                               <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>
                            </div>
                            <p class="text-center mt-3">Don't have an account? <a href="#">Register</a></p>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-sm-8 col-md-6 col-lg-6 d-none d-lg-block">
                    <img src="Image/Sign_in_page_concept_illustration___Premium_Vector-removebg-preview.png" alt="" class="img-fluid" style="width: 70%;">
                </div>

            </div>

        </div>
    </main>
@endsection
