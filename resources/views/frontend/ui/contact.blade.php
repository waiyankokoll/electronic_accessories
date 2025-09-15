@extends('frontend.layout')
@section('content')
    <main class="bg-light">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                    <div class=" text-center" style="padding: 50px 0px;">
                        <h1 class="fw-bold" style="font-size: 100px;">Contact</h1>
                    </div>
                </div>
            </div>

        </div>
        <div class="container my-5">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-6 col-lg-6">
                    <div class="row g-2">

                        <div class="col-6 col-sm-6 col-md-6 col-lg-6 mx-auto ">
                            <div class="card text-center">
                                <i class="fa-solid fa-phone fa-4x mt-3" ></i>
                                <h5 class="fw-bold mt-2">Phone</h5>
                                <p class="text-muted fw-bold" style="font-size: 17px;">+1 234 567 890</p>
                            </div>

                        </div>
                        <div class="col-6 col-sm-6 col-md-6 col-lg-6 mx-auto ">
                            <div class="card text-center">
                                <i class="fa-brands fa-whatsapp fa-4x mt-3" ></i>
                                <h5 class="fw-bold mt-2">Whatsapp</h5>
                                <p class="text-muted fw-bold" style="font-size: 17px;">+1 234 567 890</p>
                            </div>

                        </div>
                        <div class="col-6 col-sm-6 col-md-6 col-lg-6 mx-auto ">
                            <div class="card text-center">
                                <i class="fa-solid fa-envelope fa-4x mt-3" ></i>
                                <h5 class="fw-bold mt-2">Email</h5>
                                <p class="text-muted fw-bold" style="font-size: 17px;">contact@info.com</p>
                            </div>

                        </div>
                        <div class="col-6 col-sm-6 col-md-6 col-lg-6 mx-auto ">
                            <div class="card text-center">
                                <i class="fa-solid fa-shop fa-4x mt-3"></i>
                                <h5 class="fw-bold mt-2">Our Shop</h5>
                                <p class="text-muted fw-bold address">123 Fifth Avenue, New York, NY 10160</p>
                            </div>

                        </div>

                        

                    </div>
                    <div class="row mt-2">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6559.999459655157!2d98.15117814909699!3d13.879558118511866!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e5131a9b20838f%3A0x2bcdd747983062ac!2sHtet%20Linn%20Mobile!5e1!3m2!1sen!2smm!4v1756435238036!5m2!1sen!2smm" width="600" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 ">
                    <h2 class="text-black fw-bold" style="font-size: 50px;">Get in Touch</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda eaque odio consequuntur? Nisi vero praesentium at esse nulla culpa mollitia, facilis quas temporibus distinctio ipsum! Aliquam unde numquam dolores animi.</p>
                    <form class="mt-3">
                        <div class="mb-1">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="mb-1">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-1">
                            <label for="Subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="Subject" required>
                        </div>
                        <div class="mb-1">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary mt-2 w-100">Send Message</button>
                    </form>
                </div>

            </div>

        </div>
    </main>
@endsection
   