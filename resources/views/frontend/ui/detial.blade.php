@extends('frontend.layout')
@section('content')
        <div class="container mt-4">
            <a href="" class="text-decoration-none text-black" style="font-size: 20px;" onclick="history.back()"><i class="fa-solid fa-arrow-left"></i> Back</a>  

        </div>
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-5 text-center">
                    <img src="Image/Picsart_25-08-19_13-46-54-729-removebg-preview.png" alt="Product Image"
                        class="img-fluid ">
                </div>
                <div class="col-md-4">
                    <h2>Product Name</h2>

                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua.
                    </p>
                    <p class="text-muted mb-1"><strong> Category:</strong> Mobile Accessories</p>
                    <p class="text-muted mb-1"><strong> Brand:</strong> Apple</p>
                    <h4 class=" fw-bold mb-1 text-primary">$49.99</h4>
                    <div class="d-flex align-items-center mb-">
                        <label for="quantity" class="me-2">Quantity:</label>
                    </div>
                    <div class="input-group mb-3" style="width: 150px;">
                        <button class="btn btn-outline-secondary" type="button" id="decreaseQuantity">-</button>
                        <input type="number" class="form-control text-center" id="quantity" value="1" min="1" style="box-shadow: none !important;">
                        <button class="btn btn-outline-secondary" type="button" id="increaseQuantity">+</button>
                    </div>
                    <button class="btn btn-primary addToCartTwo" id="addToCart" data-id="1" data-name="earphone" data-price="52000">Add to Cart</button>
                    <button class="btn btn-primary" id="buyNow">Buy Now</button>
                </div>
                <div class="col-md-3">
                    <div class="card" style="border: 4px solid lightgray;">
                        <div class="container">
                            <p class="fw-bold mt-1">Delivery</p>
                            <p class="mt-2">ရန်ကုန်၊ မန္တလေး Order များကို (၂) ရက်မှ (၃) ရက်အတွင်း၊အခြားမြို့အတွက် Order များကို Order တင်ပြီး နောက်တစ်ရက်တွင် ပို့ဆောင်ပေးပါသည်။</p>
                            <p class="mt-2 fw-bold">Payment We Accept</p>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <img src="Image/wave.jpg" alt="" class="img-fluid" style="width: 80%;">
                                </div>
                                <div class="col-3">
                                    <img src="Image/kbzpay.jpg" alt="" class="img-fluid" style="width: 80%;" >
                                </div>

                            </div>
                            <p class="mt-2 mb-3" style="font-size: 13px;">ယုံကြည်စိတ်ချစွာငွေပေးချေနိုင်ပါသည်။</p>
                        </div>

                    </div>

                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-12">
                    <h3>Product Details</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                        laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                        voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat
                        non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                </div>
            </div>

        </div>
    
@endsection