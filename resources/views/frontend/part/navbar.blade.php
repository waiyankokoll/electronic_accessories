<nav class="navbar bg-body-tertiary navbar-expand-lg sticky-top nav_shadow" id="navbar">
    <div class="container d-flex align-items-center">

        <!-- Logo -->
        <a href="/" class="text-decoration-none"><img src="{{asset('Image/photo_2025-08-19_13-58-25-removebg-preview.png')}}"
                alt="" class="navbar-brand img-fluid" style="width: 50px; height: 50px;">
            <p class="d-inline navbar-text d-none d-xl-inline text-decoration-line-none fw-bold">Electronic Accessories
                Store</p>
        </a>
        <!-- Uncomment the line below if you want to use a text logo -->


        <!-- Search Bar -->
        <div class="flex-grow-1 d-flex justify-content-center">
            <div style="width: 80%; display: flex; justify-content: center; align-items: center;">
                <input type="text" class="form-control "
                    style="width: 70%; border-radius: 0 !important;box-shadow: none !important;" placeholder="Search">
                <button class="btn btn-primary  text-center d-flex justify-content-center align-items-center"
                    style="width: 10%; height: 37px;" type="submit"><i
                        class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </div>

        <!-- Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Offcanvas Menu -->
        <div class="offcanvas offcanvas-end offcanvas-lg w-50" tabindex="-1" id="offcanvasNavbar"
            aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active me-2 fw-bold " href="/">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle hoverdropdown me-2 fw-bold" data-bs-toggle="dropdown"
                            href="#">Category</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item fw-bold" href="/productspage">All</a></li>
                            @foreach ($categories as $category)
                                <li><a class="dropdown-item fw-bold"
                                        href="{{ route('productspage', ['category' => $category->slug]) }}">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link active me-2 fw-bold" href="/about">About</a></li>
                    <li class="nav-item"><a class="nav-link active me-2 fw-bold" href="/contact">Contact</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle hoverdropdown me-2 fw-bold" id="dropdown-arrow"
                            data-bs-toggle="dropdown" href="#"><i class="fa-solid fa-user fa-lg"></i></a>
                        <ul class="dropdown-menu">
                            @guest
                                @if (Route::has('login'))
                                    <li><a class="dropdown-item" href="{{ route('login') }}">{{ __('Login') }}</a></li>
                                @endif
                                @if (Route::has('register'))
                                    <li><a class="dropdown-item mt-0"
                                            href="{{ route('register') }}">{{ __('Register') }}</a></li>
                                @endif
                            @else
                                <li class="nav-item dropdown">
                                    <div class="container text-center">
                                        <img src="" alt="">
                                        <p class="text-center mb-0">{{ Auth::user()->name }}</p>
                                        <small class="text-center">{{ Auth::user()->email }}</small>
                                        {{-- <a class="" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                      document.getElementById('logout-form').submit();">
                                            <i class="fa-solid fa-right-from-bracket"></i>
                                            {{ __('Logout') }}
                                        </a> --}}
                                        <hr>
                                        @role('owner')
                                            <div class="my-1">
                                                <a class="text-black" style="text-decoration: none"
                                                    href="{{ route('products.index') }}">
                                                    <i class="fa-solid fa-gauge"></i>
                                                    owner Panel
                                                </a>
                                            </div>
                                        @endrole
                                        @role('admin')
                                            <div class="my-1">
                                                <a class="text-black" style="text-decoration: none"
                                                    href="{{ route('products.index') }}">
                                                    <i class="fa-solid fa-gauge"></i>
                                                    Admin Panel
                                                </a>
                                            </div>
                                        @endrole
                                        <div class="mt-1">
                                            <a class="text-danger" style="text-decoration: none" href="{{ route('logout') }}"
                                                onclick="event.preventDefault();
                                                      document.getElementById('logout-form').submit();">
                                                <i class="fa-solid fa-right-from-bracket"></i>
                                                {{ __('Logout') }}
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                        </div>


                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>

                                    </div>
                                    {{-- <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        {{ Auth::user()->name }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </div> --}}
                                </li>


                            @endguest

                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active me-2 fw-bold" href="#">
                            <i class="fa-regular fa-heart fa-lg"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active me-2 fw-bold" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                            <i class="fa-solid fa-cart-shopping fa-lg"></i>
                            <small id="count">0</small>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</nav>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Shopping Card</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body bg-light offcanvas_height" id="cartitems">
        {{-- <div class="container">
            <div class="row">
                <div class="col-3">
                    <img src="{{ asset('asset/Image/photo_2025-08-19_13-58-25-removebg-preview.png')}}" alt="" class="img-fluid" style="width: 50px; height: 50px;">

                </div>
                <div class="col-5 d-flex align-items-center flex-column">
                    <p class="text-center mb-0 fw-bold">HeadPhone</p>
                    <p class="mb-0 fw-bold">$100</p>

                </div>
                <div class="col-3">
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-primary">-</button>
                        <p class="mx-2 mb-0">1</p>
                        <button class="btn btn-sm btn-primary">+</button>
                    </div>
                </div>

            </div>

        </div> --}}
    </div>
    <div class="offcanvas-footer p-3" id="cartfooter">
        {{-- <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Total:</h5>
            <h5 class="mb-0">$100</h5>
        </div>
        <button class="btn btn-primary w-100">Checkout</button> --}}

    </div>
</div>
