@extends('frontend.layout')
@section('content')
    <main>
        <div class="container py-5">
            <div class="row">
                <div
                    class="col-3 col-sm-3 col-md-3 col-lg-3  align-items-center justify-content-center d-xxl-block d-sm-none d-none d-md-none d-lg-block">
                    <div class="">
                        <div class="container">
                            <h5 class="mt-4 mb-4 fw-bold">Product Category</h5>
                            {{-- <div class="row">
                                @foreach ($categories as $category)
                                    <div class="col-lg-7 col-md-7">
                                        <a href="" class="text-decoration-none text-black">
                                            <p>Mobile Accessories</p>
                                        </a>
                                    </div>
                                    <div class="col-lg-5 col-md-5">
                                        <p class="float-end">(5)</p>
                                    </div>
                                @endforeach
                            </div> --}}

                            @foreach ($categories as $category)
                                <div class="row" id="productList">
                                    <div class="col-lg-7 col-md-7">
                                        <input type="checkbox" id="{{ $category->slug }}" class="category-checkbox"
                                            value="{{ $category->slug }}" @if (request()->has('category') && in_array($category->slug, explode(',', request('category')))) checked @endif>

                                        <label for="{{ $category->slug }}" class="fw-bold">{{ $category->name }}</label>

                                    </div>
                                    <div class="col-lg-5 col-md-5">
                                        <p class="float-end">({{ $category->products->count() }})</p>
                                    </div>
                                </div>
                            @endforeach
                            <div class="row">
                                <div class="col-lg-7 col-md-7">
                                    <p>Mobile Accessories</p>
                                </div>
                                <div class="col-lg-5 col-md-5">
                                    <p class="float-end">(5)</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-7 col-md-7">
                                    <p>Mobile Accessories</p>
                                </div>
                                <div class="col-lg-5 col-md-5">
                                    <p class="float-end">(5)</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-7 col-md-7">
                                    <p>Mobile Accessories</p>
                                </div>
                                <div class="col-lg-5 col-md-5">
                                    <p class="float-end">(5)</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-7 col-md-7">
                                    <p>Mobile Accessories</p>
                                </div>
                                <div class="col-lg-5 col-md-5">
                                    <p class="float-end">(5)</p>
                                </div>
                            </div>
                            <hr>
                            <div>
                                <h5 class="mt-4 mb-1">Filter by Price</h5>
                                {{-- <div class="container">
                                    <div class="d-flex flex-column">
                                        <label for="form">Form</label>
                                        <input type="range" name="" id="form" min="1" max="10">
                                        <label for="to">To</label>
                                        <input type="range" name="" id="to" min="1" max="10">
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-6 col-lg-6 w-50">
                                            <label for="form" class="form-label">Form</label>
                                            <input type="number" name="" id="minPrice" class="w-75 form-control"
                                                style=" border-radius: 0 !important;box-shadow: none !important;">

                                        </div>
                                        <div class="col-6 col-lg-6 w-50">
                                            <label for="to" class="form-label">To</label>
                                            <input type="number" name="" id="maxPrice" class="w-75 form-control"
                                                style=" border-radius: 0 !important;box-shadow: none !important;">

                                        </div>
                                        <div class="col-12 col-lg-12 mt-3">
                                            <button class="btn btn-primary w-50" id="applyFilter">Filter</button>

                                        </div>

                                    </div>

                                </div> --}}

                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-12 col-sm-12 col-md-9 col-lg-9   justify-content-center">
                    <div class="row d-flex justify-content-end align-items-end me-2 ">

                        <div class=" grid_icon_container d-flex justify-content-center mb-3 ">

                            <div class="bg-light d-flex grid_icon_container_child float-end">
                                <a class="grid_icon_btn" onclick="Show(1)"><i
                                        class="fa-solid fa-table-cells-large fa-xl p-2 grid_icon"></i></a>
                                <a class="grid_icon_btn" onclick="Show(2)"><i
                                        class="fa-solid fa-table-cells  fa-xl p-2 grid_icon"></i></a>
                                <a class="grid_icon_btn" onclick="Show(3)"><i
                                        class="fa-solid fa-table-list fa-xl p-2 grid_icon_border"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="row d-none" id="item1">
                        <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-4 ">
                            <div class="card">
                                <div class="container">
                                    <a href="" class="text-decoration-none">
                                        <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                            class="card-img-top" alt="Product Image">
                                        <div class=" d-flex flex-column">
                                            <h5 class="card-title text-black fw-bold">Apple AirPods Pro</h5>
                                        </div>
                                    </a>
                                    <p class="card-text fw-bold">500000 MMK</p>

                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-primary w-100 mb-2">Add to Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="item2">
                        @foreach ($products as $product)
                            <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 ">
                                <div class="card ">
                                    <div class="container">
                                        <a href="" class="text-decoration-none">
                                            <img src="{{ asset($product->image_path) }}" class="mt-2 img-fluid"
                                                alt="Product Image">
                                            <div class=" d- flex- mt-2">
                                                <h5 class="card-title text-black fw-bold">{{ $product->name }}</h5>
                                            </div>

                                            <p class="card-text fw-bold mb-1 text-black">600000 MMK</p>

                                            <div class="mt-auto">
                                                <a href="#" class="btn btn-primary w-100 mb-2 addtocart" data-id="{{ $product->id }}" data-name="{{ $product->name}}" data-price="{{ $product->price}}" data-image="{{ $product->image_path}}">Add to Cart</a>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 ">
                            <div class="card ">
                                <div class="container">
                                    <a href="" class="text-decoration-none">
                                        <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                            class="card-img-top" alt="Product Image">
                                        <div class=" d-flex flex-column">
                                            <h5 class="card-title text-black fw-bold">Apple AirPods Pro</h5>
                                        </div>
                                    </a>
                                    <p class="card-text fw-bold">500000 MMK</p>

                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-primary w-100 mb-2">Add to Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 ">
                            <div class="card ">
                                <div class="container">
                                    <a href="" class="text-decoration-none">
                                        <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                            class="card-img-top" alt="Product Image">
                                        <div class=" d-flex flex-column">
                                            <h5 class="card-title text-black fw-bold">Apple AirPods Pro</h5>
                                        </div>
                                    </a>
                                    <p class="card-text fw-bold">500000 MMK</p>

                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-primary w-100 mb-2">Add to Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6 col-lg-4 mb-4 ">
                            <div class="card ">
                                <div class="container">
                                    <a href="" class="text-decoration-none">
                                        <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                            class="card-img-top" alt="Product Image">
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title text-black fw-bold">Apple AirPods Pro</h5>
                                        </div>
                                    </a>
                                    <p class="card-text fw-bold">500000 MMK</p>

                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-primary w-100 mb-2">Add to Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-6 col-lg-4 mb-4 ">
                            <div class="card ">
                                <div class="container">

                                    <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                        class="card-img-top" alt="Product Image">
                                    <div class=" d-flex flex-column">
                                        <h5 class="card-title text-black fw-bold">Apple AirPods Pro</h5>
                                    </div>

                                    <p class="card-text fw-bold">500000 MMK</p>

                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-primary w-100 mb-2">Add to Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-6 col-lg-4 mb-4 ">
                            <div class="card ">
                                <a href="" class="text-decoration-none">
                                    <div class="container">

                                        <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                            class="card-img-top" alt="Product Image">
                                        <div class=" d-flex flex-column">
                                            <h5 class="card-title text-black fw-bold">Apple AirPods Pro</h5>
                                        </div>

                                        <p class="card-text fw-bold ">500000 MMK</p>

                                        <div class="mt-auto">
                                            <a href="#" class="btn btn-primary w-100 mb-2">Add to Cart</a>
                                        </div>
                                    </div>
                                </a>
                            </div>

                        </div>


                    </div>
                    <div class="row d-none" id="item3">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4 ">
                            <div class="card">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                                            <a href="">

                                                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                                    alt="" class="img-fluid my-2 product-img"></a>
                                        </div>
                                        <div
                                            class="col-12 col-sm-12 col-md-8 col-lg-8 product-title m-auto d-flex flex-column">
                                            <h3 class="mb-3 mt-2 text-black fw-bold">Honda CB650R</h3>

                                            <p style="color: blue;" class="fw-bold">500000 MMK</p>
                                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quae minima
                                                labore vel, debitis nihil
                                                tempore consequatur. Dolor aliquid impedit voluptatem error ea sapiente
                                                optio corrupti
                                                dignissimos
                                                praesentium dolorum commodi eius voluptate id beatae sit, vero recusandae
                                                neque dolor</p>
                                            <button class="btn btn-primary add-to-cart-btn my-3">Add to Cart</button>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4 ">
                            <div class="card">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                                            <a href="">

                                                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                                    alt="" class="img-fluid my-2 product-img"></a>
                                        </div>
                                        <div
                                            class="col-12 col-sm-12 col-md-8 col-lg-8 product-title m-auto d-flex flex-column">
                                            <h3 class="mb-3 mt-2 text-black fw-bold">Honda CB650R</h3>

                                            <p style="color: blue;" class="fw-bold">500000 MMK</p>
                                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quae minima
                                                labore vel, debitis nihil
                                                tempore consequatur. Dolor aliquid impedit voluptatem error ea sapiente
                                                optio corrupti
                                                dignissimos
                                                praesentium dolorum commodi eius voluptate id beatae sit, vero recusandae
                                                neque dolor</p>
                                            <button class="btn btn-primary add-to-cart-btn my-3">Add to Cart</button>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4 ">
                            <div class="card">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                                            <a href="">

                                                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                                    alt="" class="img-fluid my-2 product-img"></a>
                                        </div>
                                        <div
                                            class="col-12 col-sm-12 col-md-8 col-lg-8 product-title m-auto d-flex flex-column">
                                            <h3 class="mb-3 mt-2 text-black fw-bold">Honda CB650R</h3>

                                            <p style="color: blue;" class="fw-bold">500000 MMK</p>
                                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quae minima
                                                labore vel, debitis nihil
                                                tempore consequatur. Dolor aliquid impedit voluptatem error ea sapiente
                                                optio corrupti
                                                dignissimos
                                                praesentium dolorum commodi eius voluptate id beatae sit, vero recusandae
                                                neque dolor</p>
                                            <button class="btn btn-primary add-to-cart-btn my-3">Add to Cart</button>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 mb-4 ">
                            <div class="card">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                                            <a href="">

                                                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png"
                                                    alt="" class="img-fluid my-2 product-img"></a>
                                        </div>
                                        <div
                                            class="col-12 col-sm-12 col-md-8 col-lg-8 product-title m-auto d-flex flex-column">
                                            <h3 class="mb-3 mt-2 text-black fw-bold">Honda CB650R</h3>

                                            <p style="color: blue;" class="fw-bold">500000 MMK</p>
                                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quae minima
                                                labore vel, debitis nihil
                                                tempore consequatur. Dolor aliquid impedit voluptatem error ea sapiente
                                                optio corrupti
                                                dignissimos
                                                praesentium dolorum commodi eius voluptate id beatae sit, vero recusandae
                                                neque dolor</p>
                                            <button class="btn btn-primary add-to-cart-btn my-3">Add to Cart</button>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>



                    </div>
                </div>






            </div>


        </div>


        </div>


        </div>

        </div>

        </div>
    </main>
@endsection
