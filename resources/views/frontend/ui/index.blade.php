@extends('frontend.layout')
  @section('content')
    <div class="hero_banner container">

      <div class="row">
        <!-- Text Column -->
        <div class="col-12 col-md-6 d-flex align-items-center order-2 order-md-1">
          <div class="hero_banner_text">
            <h1>Welcome to Our Store</h1>
            <p>Discover the latest electronic accessories at unbeatable prices.</p>
            <a href="#" class="btn btn-primary">Shop Now</a>
          </div>
        </div>

        <!-- Image Column -->
        <div class="col-12 col-md-6 d-flex justify-content-center align-items-center order-1 order-md-2">
          <img src="Image/hero.jpg" alt="" class="img-fluid hero_banner_image">
        </div>
      </div>

    </div>
    <main>
      <div class="container mt-5">
        <div class="row">
          <div class="col-12 col-md-6 col-lg-3 my-2">
            <div class="card py-3 px-3">
              <div class="row">
                <div class="col-4 col-md-3 text-center">
                  <i class="fa-solid fa-truck-fast fa-2x mt-2 ms-2 "></i>
                </div>
                <div class="col-8 col-md-9">
                  <h6 class="fw-bold mb-0">Free Shipping</h6>
                  <p class="text-secondary mt-0">20000 MMK or more</p>

                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-lg-3 my-2">
            <div class="card py-3 px-3">
              <div class="row">
                <div class="col-4 col-md-3 text-center">
                  <i class="fa-solid fa-headset fa-2x mt-2 ms-2"></i>
                </div>
                <div class="col-8 col-md-9">
                  <h6 class="fw-bold mb-0">Support 24H</h6>
                  <p class="text-secondary mt-0">Contact us anytime</p>

                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-lg-3 my-2 ">
            <div class="card py-3 px-3">
              <div class="row">
                <div class="col-4 col-md-3 text-center">
                  <i class="fa-solid fa-shield-halved fa-2x mt-2 ms-2"></i>
                </div>
                <div class="col-8 col-md-9">
                  <h6 class="fw-bold mb-0">100% Safety</h6>
                  <p class="text-secondary mt-0">Only secure Payments</p>

                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-lg-3 my-2">
            <div class="card py-3 px-3">
              <div class="row">
                <div class="col-4 col-md-3 text-center">
                  <i class="fa-solid fa-gift fa-2x mt-2 ms-2"></i>
                </div>
                <div class="col-8 col-md-9">
                  <h6 class="fw-bold mb-0">Git Promotion</h6>
                  <p class="text-secondary mt-0">Use to discounts code</p>

                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <div class="container mt-0">
        <h3 class=" fw-bold  category_title">Category</h3>
        <hr class="divided pt-0 mt-1 mb-4">
        <div class="row">
          @foreach ($categories as $category)
            <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-4">
              <div class="card shawdow_gan">
                
                  <a href="" class="text-decoration-none">
                    <div class="container ">
                      <img src="{{ asset($category->image)}}" class="mt-1 img-fluid"
                        alt="" style="object-fit:cover;">
                      <div class="card-body text-center ">
                        <h5 class="card-title  fw-bold" style="color: black;">{{ $category->name}}</h5>

                      </div>
                    </div>
                  </a>
                
              </div>
            </div>
          @endforeach
          {{-- <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-4">
            <div class="card">
              <img src="Image/category1.jpg" class="card-img-top" alt="Category 1">
              <div class="card-body text-center">
                <h5 class="card-title">Mobile Accessories</h5>
                <p class="card-text">Explore our range of mobile accessories.</p>
                <a href="#" class="btn btn-primary">View More</a>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-4">
            <div class="card">
              <img src="Image/category1.jpg" class="card-img-top" alt="Category 1">
              <div class="card-body text-center">
                <h5 class="card-title">Mobile Accessories</h5>
                <p class="card-text">Explore our range of mobile accessories.</p>
                <a href="#" class="btn btn-primary">View More</a>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-4">
            <div class="card">
              <img src="Image/category1.jpg" class="card-img-top" alt="Category 1">
              <div class="card-body text-center">
                <h5 class="card-title">Mobile Accessories</h5>
                <p class="card-text">Explore our range of mobile accessories.</p>
                <a href="#" class="btn btn-primary">View More</a>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-4">
            <div class="card">
              <img src="Image/category1.jpg" class="card-img-top" alt="Category 1">
              <div class="card-body text-center">
                <h5 class="card-title">Mobile Accessories</h5>
                <p class="card-text">Explore our range of mobile accessories.</p>
                <a href="#" class="btn btn-primary">View More</a>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-4">
            <div class="card">
              <img src="Image/category1.jpg" class="card-img-top" alt="Category 1">
              <div class="card-body text-center">
                <h5 class="card-title">Mobile Accessories</h5>
                <p class="card-text">Explore our range of mobile accessories.</p>
                <a href="#" class="btn btn-primary">View More</a>
              </div>
            </div>
          </div> --}}
          <!-- <div class="text-center mt-1">
            <button class="btn btn-primary view_more_btn mx-auto">View More</button>
          </div> -->
        </div>
      </div>
      <div class="container mt-0">
        <h3 class=" fw-bold  category_title">Best Sellers</h3>
        <hr class="divided pt-0 mt-1 mb-4">
        <div class="row">
          {{-- <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card">
              <div class="container">
                <a href=""><img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" class="img-fluid"
                    alt=""></a>
                <a href="" class="text-decoration-none ">
                  <h5 class="text-center fw-bold product_name" style="color: black;">67 W fast charger</h5>
                </a>
                <a href="" class="text-decoration-none" style="color: black;">
                  <p class="truncate">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Possimus sint aspernatur
                    molestias tenetur eaque quaerat, sequi dolores qui? Vero illo id dolor aut, maxime voluptate assumenda
                    architecto in? Impedit placeat dolore minima vel et, consequuntur dignissimos! A reiciendis veritatis
                    inventore magnam amet. Dolor ducimus rerum, atque aperiam iste quis velit.</p>
                </a>
                <!-- <hr style="width: 50%;border: 2px  solid red; " class="d-inline-block"><hr style="width: 50%;border: 2px  solid green; " class="d-inline-block"> -->

                <div class="row mb-3">
                  <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">
                    <p class="text-center fw-bold  mb-0 mt-2">50,000 MMK</p>

                  </div>
                  <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">

                    <button class="btn btn-primary w-100">Add to cart</button>



                  </div>

                </div>

              </div>
            </div>

          </div> --}}
          @foreach ($products as $item)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
              <div class="card shawdow_gan sale_effect">
                <div class="card-body overflow-hidden">
                  <a href="" class="d-block overflow-hidden"><img
                      src="{{ asset($item->image_path) }}"
                      class="img-fluid product-img overflow-hidden" alt=""></a>
                  <a href="" class="text-decoration-none" id="myTitle" style="height: 178px;">
                    <h5 class="text-center fw-bold mt-1" style="color: black;">{{$item->name}}</h5>
                  </a>
                  <a href="" class="text-decoration-none" style="color: black;">
                    <p class="truncate">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Possimus sint aspernatur
                      molestias tenetur eaque quaerat, sequi dolores qui? Vero illo id dolor aut, maxime voluptate assumenda
                      architecto in? Impedit placeat dolore minima vel et, consequuntur dignissimos! A reiciendis veritatis
                      inventore magnam amet. Dolor ducimus rerum, atque aperiam iste quis velit.</p>
                  </a>
                  <!-- <hr style="width: 50%;border: 2px  solid red; " class="d-inline-block"><hr style="width: 50%;border: 2px  solid green; " class="d-inline-block"> -->

                  <div class="row mb-0">
                    <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">
                      <p class="text-center fw-bold  mb-0 mt-2">50,000 MMK</p>

                    </div>
                    <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">

                      <button class="btn btn-primary w-100 addtocart" data-id="1" data-name="ww" data-price="1000">Add to cart</button>



                    </div>

                  </div>

                </div>
              </div>

            </div> 
          @endforeach
          
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card overflow-hidden">
              <div class="card-body  overflow-hidden">
                <a href="" class="d-block overflow-hidden"><img
                    src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" class="img-fluid zoom-img" alt=""></a>
                <a href="" class="text-decoration-none">
                  <h5 class="text-center fw-bold" style="color: black;">Nike Polo T-Shirt</h5>
                </a>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Culpa aut, ipsum unde officiis blanditiis
                  distinctio ut at,</p>
                <!-- <hr style="width: 50%;border: 2px  solid red; " class="d-inline-block"><hr style="width: 50%;border: 2px  solid green; " class="d-inline-block"> -->

                <div class="row mb-0">
                  <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">
                    <p class="text-center fw-bold  mb-0 mt-2">50,000 MMK</p>

                  </div>
                  <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">

                    <button class="btn btn-primary w-100 addtocart">Add to cart</button>



                  </div>

                </div>

              </div>
            </div>

          </div>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card overflow-hidden"> <!-- overflow hidden -->
              <div class="card-body p-3 overflow-hidden"> <!-- container အစား card-body သုံး -->
                <a href="" class="d-block overflow-hidden"> <!-- d-block + overflow-hidden ထပ်ထည့် -->
                  <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" class="img-fluid zoom-img" alt="">
                </a>
                <a href="" class="text-decoration-none">
                  <h5 class="text-center fw-bold text-dark">Nike Polo T-Shirt</h5>
                </a>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>

                <div class="row mb-3">
                  <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">
                    <p class="text-center fw-bold mb-0 mt-2">50,000 MMK</p>
                  </div>
                  <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">
                    <button class="btn btn-primary w-100">Add to cart</button>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <div class="container">
            <h3 class="fw-bold category_title">New Arrivals</h3>
            <hr class="divided pt-0 mt-1 mb-4">
            <div class="row">
              @foreach ($products as $item)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                  
                    <div class="card shawdow_gan sale_effect">
                      <div class="card-body overflow-hidden">
                        <a href="" class="d-block overflow-hidden"><img
                            src="{{ asset($item->image_path)}}"
                            class="img-fluid product-img overflow-hidden" alt=""></a>
                        <a href="" class="text-decoration-none" id="myTitle" style="height: 178px;">
                          <h5 class="text-center fw-bold" style="color: black;">{{$item->name}}</h5>
                        </a>
                        <a href="" class="text-decoration-none" style="color: black;">
                          <p class="truncate">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Possimus sint
                            aspernatur
                            molestias tenetur eaque quaerat, sequi dolores qui? Vero illo id dolor aut, maxime voluptate
                            assumenda
                            architecto in? Impedit placeat dolore minima vel et, consequuntur dignissimos! A reiciendis
                            veritatis
                            inventore magnam amet. Dolor ducimus rerum, atque aperiam iste quis velit.</p>
                        </a>
                        <div class="row mb-0">
                          <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">
                            <p class="text-center fw-bold  mb-0 mt-2">50,000 MMK</p>

                          </div>
                          <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-6">

                            <button class="btn btn-primary w-100">Add to cart</button>



                          </div>

                        </div>

                      </div>
                    </div>
                  

                </div>
              @endforeach
              
              
              
              
            </div>
          </div>
        </div>
      </div>

      <script src="jquery-3.7.1.min.js" type="text/javascript"></script>
      <script src="slick.js"></script>
      <div class="container mt-0">
        <h3 class=" fw-bold  category_title">Brand </h3>
        <hr class="divided pt-0 mt-1 mb-4">
        <div class="bg-light">
          <div class="row">
            @foreach ($brands as $brand)
              <div class="col-4 col-sm-4 col-md-4 col-lg-3" style="border: 2px solid black;">
                <div class="container text-center mt-2 mb-2">
                  <img src="{{ asset($brand->image) }}" alt="" class="img-fluid ">
                  <h6 class="text-center fw-bold">{{ $brand->name }}</h6>
                </div>
              </div>
            @endforeach
            <div class="col-4 col-sm-4 col-md-4 col-lg-3" style="border: 2px solid black;">
              <div class="container text-center">
                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt="" class="img-fluid w-50">
                <h6 class="text-center fw-bold">Brand Name</h6>
              </div>
            </div>
            <div class="col-4 col-sm-4 col-md-4 col-lg-3" style="border: 2px solid black;">
              <div class="container text-center">
                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt="" class="img-fluid w-50">
                <h6 class="text-center fw-bold">Brand Name</h6>
              </div>
            </div>
            <div class="col-4 col-sm-4 col-md-4 col-lg-3" style="border: 2px solid black;">
              <div class="container text-center">
                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt="" class="img-fluid w-50">
                <h6 class="text-center fw-bold">Brand Name</h6>
              </div>
            </div>
            <div class="col-4 col-sm-4 col-md-4 col-lg-3" style="border: 2px solid black;">
              <div class="container text-center">
                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt="" class="img-fluid w-50">
                <h6 class="text-center fw-bold">Brand Name</h6>
              </div>
            </div>
          </div>

        </div>

      </div>
      </div>
      <div class="container mt-0">
        <h3 class=" fw-bold  category_title">What is everyone saying? </h3>
        <hr class="divided pt-0 mt-1 mb-4">
        <div class="row">
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
            <div class="card">
              <div class="container">
                <div class="mt-4 mb-3">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <div>
                  <p class="">Amazing service and fast delivery! Got my new phone in perfect condition. Will definitely
                    shop here again!</p>

                </div>

                <div class="row mb-2">
                  <div class="col-4">
                    <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt=""
                      class="img-fluid rounded-circle my-0" style="width: 60px; height: 60px;">

                  </div>
                  <div class="col-6 d-flex align-items-center">
                    <h6 class="fw-bold">Rafael Stokes</h6>
                  </div>
                </div>


              </div>
            </div>

          </div>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
            <div class="card">
              <div class="container">
                <div class="mt-4 mb-3">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <div class="mb-0">
                  <p class="" style="max-height:80px ;overflow-y: auto;">Amazing service and fast delivery! Got my new
                    phone in perfect condition. Will
                    definitelyjafdsjklfakljldsfjdshfdjsdjfjdslfjjdafhdsfjdsfjdskkjfldkjsdkjfdskklfds
                    shop here again!</p>

                </div>


                <div class="mt-0">
                  <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt=""
                    class="img-fluid rounded-circle my-0 d-inline-block" style="width: 60px; height: 60px;">
                  <h6 class="fw-bold d-inline-block ms-1">Rafael Stokes</h6>
                </div>


              </div>
            </div>

          </div>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
            <div class="card">
              <div class="container">
                <div class="mt-4 mb-3">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <div class="mb-0">
                  <p class="mt-auto" style="max-height:80px ;overflow-y: auto;min-height: 70px;">Amazing service and fast
                    delivery!on. Will
                    shop here again!</p>

                </div>


                <div class="mt-0">
                  <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt=""
                    class="img-fluid rounded-circle my-0 d-inline-block" style="width: 60px; height: 60px;">
                  <h6 class="fw-bold d-inline-block ms-1">Rafael Stokes</h6>
                </div>


              </div>
            </div>

          </div>
        </div>

      </div>
      <div class="container mt-0">
        <h3 class=" fw-bold  category_title">Meet Our Team</h3>
        <hr class="divided pt-0 mt-1 mb-4">
        <div class="row">
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 text-center mb-4">
            <div class="card">
              <div class="card-body">
                <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt="" class="img-fluid  mb-3 "
                  style=" object-fit: cover;background-color: lightgray;">
                <h5 class="fw-bold">John Doe</h5>
                <p class="text-muted fw-bold m-0">CEO</p>

              </div>

            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 text-center mb-4">
            <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt=""
              class="img-fluid rounded-circle mb-3" style=" object-fit: cover;">
            <h5 class="fw-bold">John Doe</h5>
            <p class="text-muted fw-bold">CEO</p>
          </div>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 text-center mb-4">
            <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt=""
              class="img-fluid rounded-circle mb-3" style=" object-fit: cover;">
            <h5 class="fw-bold">John Doe</h5>
            <p class="text-muted fw-bold">CEO</p>
          </div>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 text-center mb-4">
            <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt=""
              class="img-fluid rounded-circle mb-3" style=" object-fit: cover;">
            <h5 class="fw-bold">John Doe</h5>
            <p class="text-muted fw-bold">CEO</p>
          </div>

        </div>

      </div>
      <div class="container-fluid bg-light mt-5">
        <div class="container  py-3">
          <div class="row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-3 d-flex align-items-center justify-content-center">
              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-3 mx-0 px-0 text-center">
                  <i class="fa-regular fa-envelope-open fa-3x"></i>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-lg-9 mx-0 px-0">
                  <p class=" fw-bold" style="font-size: 20px;">Subscribe to our newsletter</p>
                </div>
              </div>
            </div>

            <div class="col-12 col-sm-12 col-md-6 col-lg-3 d-flex align-items-center justify-content-center px-5">
              <p>Sign up for all the latest news and special offers</p>

            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-6 d-flex align-items-center justify-content-center">
              <div class="w-100">
                <form action="">
                  <input type="text" name="" id="" class="subscribe_input" placeholder="Enter your email address"
                    required>
                  <button type="submit" class="subscribe_btn fw-bold">Subscribe</button>
                </form>
              </div>

            </div>
          </div>
        </div>
      </div>




    </main>
  @endsection
