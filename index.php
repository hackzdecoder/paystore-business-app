<!DOCTYPE html>
<html lang="en">

<?php include('header.php') ?>
<?php include('home.php') ?>
<?php include('packages.php') ?>

<body>

    <!-- ======= Header ======= -->

    <header id="header" class="fixed-top ">
        <div class="container d-flex align-items-center justify-content-lg-between">
            <a href="<?php $redirect->home_redirect(); ?>" class="logo me-auto me-lg-0">
                <img src="public/img/logo.png" alt="" class="img-fluid">
            </a>
            <nav id="navbar" class="navbar order-last order-lg-0">
                <ul>
                    <li><a class="nav-link scrollto active" href="#home">Home</a></li>
                    <li><a class="nav-link scrollto" href="#about">About Us</a></li>
                    <li><a class="nav-link scrollto" href="#packages">Packages</a></li>
                    <li><a class="nav-link scrollto" href="#services">Our Services</a></li>
                    <li><a class="nav-link scrollto" href="#contact_us">Contact Us</a></li>
                    <li><a class="nav-link" href="https://staging.paystorecenter.com/">Accounts</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
            <a href="#about" class="get-started-btn scrollto">Get Started</a>
        </div>
    </header>

    <!-- ======= End Header ======= -->

    <main id="main">

        <!-- ======= Home Section ======= -->

        <section id="home" class="d-flex align-items-center justify-content-center">
            <div class="container" data-aos="fade-up">
                <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="150">
                    <div class="col-xl-6 col-lg-8">
                        <h1>Paystore Business Center</h1><hr class="text-white"/>
                        <h5 class="text-white">We are team of talented that provides quality of services. </h5>
                        <h1>Franchise Now!</h1>
                    </div>
                </div>
                <div class="row gy-4 mt-5 justify-content-center text-center" data-aos="zoom-in" data-aos-delay="250">
                    <div class="form-group col-12">
                        <div class="clients-slider swiper">
                            <div class="swiper-wrapper align-items-center">
                                <div class="swiper-slide"><a href="bills-payment"><img src="public/img/sliders/slider-1.png" class="img-fluid" alt=""> <small class="text-white">Bills Payment</small></a></div>
                                <div class="swiper-slide"><a href="local-remittance"><img src="public/img/sliders/slider-2.png" class="img-fluid" alt=""> <small class="text-white">Remittance</small></a></div>
                                <div class="swiper-slide"><a href="atm-withdrawal"><img src="public/img/sliders/slider-3.png" class="img-fluid" alt=""> <small class="text-white">ATM Withdrawal</small></a></div>
                                <div class="swiper-slide"><a href="airline-tickets"><img src="public/img/sliders/slider-4.png" class="img-fluid" alt=""> <small class="text-white">Airline Ticketing</small></a></div>
                                <div class="swiper-slide"><a href="#services-at-passport"><img src="public/img/sliders/slider-5.png" class="img-fluid" alt=""> <small class="text-white">Passport & Visa</small></a></div>
                                <div class="swiper-slide"><a href="tour-package"><img src="public/img/sliders/slider-6.png" class="img-fluid" alt=""> <small class="text-white">All In Tour Package</small></a></div>
                                <div class="swiper-slide"><a href="#services-at-booking"><img src="public/img/sliders/slider-7.png" class="img-fluid" alt=""> <small class="text-white">Hotel Booking</small></a></div>
                                <div class="swiper-slide"><a href="#services-at-booking"><img src="public/img/sliders/slider-8.png" class="img-fluid" alt=""> <small class="text-white">Ferry Booking</small></a></div>
                                <div class="swiper-slide"><a href="insurance"><img src="public/img/sliders/slider-9.png" class="img-fluid" alt=""> <small class="text-white">Insurance</small></a></div>
                                <div class="swiper-slide"><a href="#services-at-car-rentals-and-gcash"><img src="public/img/sliders/slider-10.png" class="img-fluid" alt=""> <small class="text-white">Car Rental</small></a></div>                            
                                <div class="swiper-slide"><a href="e-loading"><img src="public/img/sliders/slider-11.png" class="img-fluid" alt=""> <small class="text-white">E-Loading</small></a></div>
                                <div class="swiper-slide"><a href="#services-at-car-rentals-and-gcash"><img src="public/img/sliders/slider-12.png" class="img-fluid" alt=""> <small class="text-white">G-Cash</small></a></div>
                                <div class="swiper-slide"><a href="#services-remittances-assistance"><img src="public/img/sliders/slider-13.png" class="img-fluid" alt=""> <small class="text-white"> Cebuana</small></a></div>
                                <div class="swiper-slide"><a href="#services-remittances-assistance"><img src="public/img/sliders/slider-14.png" class="img-fluid" alt=""> <small class="text-white"> M Lhuillier</small></a></div>
                                <div class="swiper-slide"><a href="#services-remittances-assistance"><img src="public/img/sliders/slider-15.png" class="img-fluid" alt=""> <small class="text-white"> PSA Assistance</small></a></div>
                                <div class="swiper-slide"><a href="#services-nbi-assistance"><img src="public/img/sliders/slider-16.png" class="img-fluid" alt=""> <small class="text-white"> NBI Assistance</small></a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clients row">
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

        <!-- ======= End Home Section ======= -->

        <!-- ======= About Section ======= -->
        
        <section id="about" class="about">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2>About Us</h2>
                    <p>Our Company</p>
                </div>
                <div class="row">
                    <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left" data-aos-delay="100">
                        <img src="public/img/about.jpg" class="img-fluid" alt="">
                    </div>
                    <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1 content" data-aos="fade-right" data-aos-delay="100">
                        <h3>Paystore Business Center</h3>
                        <p class="text-justify">
                            Paystore Business Center was established in 2022 with the goal of offering cash-based financial
                            assistance. The company&#39;s owner has a solid business concept and an easy-to-use system that gives
                            quick and attainable results. It also provides more opportunities to earn money, save points, offer a
                            diverse range of Products &amp; Services, and be more motivated, such as Cash-In/Top-up, Airline
                            Booking Nationwide, Bus Booking, Hotel Booking, Holiday Package, Attractions, Ferry Ticket,
                            Passport Assistance, Visa Assistance, Car Services, Insurance, Ticket Reservation, Hotel Reservation,
                            Sell Prepaid Load / Credits, (Airtime Load, Gaming Pins, etc.). Our company continues to innovate by
                            offering a dependable bill collecting service to its corporate clients as well as a simple bill payment
                            alternative for every Filipino. <br><br>
                            “We invest our efforts to our customers by bringing their dreams to realization and assisting them in
                            achieving success”.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= End About Section ======= -->

        <!-- ======= Company Section ======= -->

        <section id="company" class="company">
            <div class="container" data-aos="fade-up">
                <div class="row">
                    <div class="image col-lg-6" style='background-image: url("public/img/features.jpg");' data-aos="fade-right"></div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                        <div class="count1-box mt-5 mt-lg-0" data-aos="zoom-in" data-aos-delay="150">
                            <i class="bx bx-target-lock"></i>
                            <h4>Mission</h4>
                            <p>To create professional and long-term relationships with customers by providing a service satisfaction and advance money transaction-based services that produce sustainable growth for our business and full-services level commitment.</p>
                        </div>
                        <div class="count1-box mt-5" data-aos="zoom-in" data-aos-delay="150">
                            <i class="bx bxs-layout"></i>
                            <h4>Vision</h4>
                            <p>To be the one of the most reliable and innovative payment money transaction-based services.</p>
                        </div>
                        <div class="count1-box mt-5" data-aos="zoom-in" data-aos-delay="150">
                            <i class="bx bx-user"></i>
                            <h4>Values</h4>
                            <div class="col-12">
                                <p>&#10687 Integrity </p>
                                <p>&#10687 Services Excellence / Service Oriented </p>
                                <p>&#10687 Transparency</p>
                                <p>&#10687 Team Work</p>
                                <p>&#10687 Accountability</p>
                                <p>&#10687 Continues Improvement</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= End Company Section ======= -->

        <!-- ======= Package Section ======= -->

        <section id="packages" class="packages">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2>Packages</h2>
                    <p>Our Packages</p>
                </div>
                <form method="POST" id="select_package_form">
                    <div class="row fill-up-form">
                        <?php $packages->package_cart(); ?>
                    </div>
                </form>                
            </div>
        </section>

        <!-- ======= End Package Section ======= -->

        <!-- ======= Services Section ======= -->

        <section id="services" class="services">
            <div class="container" data-aos="fade-up">            
                <div class="section-title">
                    <h2>Services</h2>
                    <p>Check Our Services</p>
                </div>            
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="row text-center">
                            <a href="bills-payment" class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                <img src="public/img/services/bills-payment.png"/>
                                    <h4 class="text-dark mt-4">BILLS PAYMENT</h4>
                                    <p class="text-dark">Bills Payment provides Fast, Secure and Convenient online Bills Payment solutions.</p>
                                </div>
                            </a>
                            <a href="local-remittance" class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/remittance.png"/>
                                    <h4 class="text-dark mt-4">REMITTANCE</h4>
                                    <p class="text-dark">Remittance Services or Money transfer provides Fast, Secure and Convenient online payment solutions.</p>
                                </div>
                            </a>
                            <a href="atm-withdrawal" class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/atm-withdrawal.png"/>                            
                                    <h4 class="text-dark mt-4">ATM WITHDRAWAL</h4>
                                    <p class="text-dark">Paystore Business Center offers Cash Instant as a solution for simpler, faster, and less hassle-free safer withdrawals in your home, eliminating the need to visit to a bank retail location.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div><br/>
                <div class="row" id="services-at-passport">
                    <div class="col-lg-12 col-12">
                        <div class="row text-center">
                            <a href="airline-tickets" class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/airline-tickets.png"/>
                                    <h4 class="text-dark mt-4">AIRLINE TICKETING</h4>
                                    <p class="text-dark">Fligh high with our partners Airlines with heartfelt and don't  hesitate to contact us to further assistance to our destinations.</p>
                                </div>
                            </a>
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/passport-visa.png"/>
                                    <h4 class="text-dark mt-4">PASSPORT & VISA ASSISTANCE</h4>
                                    <p class="text-dark">Assist in filling out a passport/visa application form that is provided. Ensure that all of your passport's/visa's requirements are valid, correct, and complete.</p>
                                </div>
                            </a>
                            <a href="tour-package"class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/tour-package.png"/>
                                    <h4 class="text-dark mt-4">ALL IN TOUR PACKAGE</h4>
                                    <p class="text-dark">"Make your dream vacation into reality. We Offer AFFORDABLE but INCREDIBLE Tour Packages to your favorite destinations not only here int the PHILIPIINES but also in Asia."</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div><br/>
                <div class="row" id="services-at-booking">
                    <div class="col-lg-12 col-12">
                        <div class="row text-center">
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/hotel.png"/>
                                    <h4 class="text-dark mt-4">HOTEL BOOKING</h4>
                                    <p class="text-dark">Offers the best HOTEL OPTIONS to ensure that, whether you're traveling alone, with family, friends, or coworkers, you'll have a nice visit to your ideal vacation spot.</p>
                                </div>
                            </a>
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/ferry-booking.png"/>
                                    <h4 class="text-dark mt-4">FERRY BOOKING</h4>
                                    <p class="text-dark">Using our extremely cheap pricing to get you to your destination, we can help to make your trip unforgettable.</p>
                                </div>
                            </a>
                            <a href="insurance" class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/insurance.png"/>
                                    <h4 class="text-dark mt-4">INSURANCE</h4>
                                    <p class="text-dark">We offer wide proctection courtesy of our extensive network world wide emergency centers. Insurance helps situations get better.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div><br/>
                <div class="row" id="services-at-car-rentals-and-gcash">
                    <div class="col-lg-12 col-12">
                        <div class="row text-center">
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/car-rental.png"/>
                                    <h4 class="text-dark mt-4">CAR RENTAL</h4>
                                    <p class="text-dark">Make your land journey remarkable, amazing, satisfying, and safe. We are enabling you to not only travel to the location of your dreams but also to "Build Memories" that you will cherish forever.</p>
                                </div>
                            </a>
                            <a href="e-loading" class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/e-loading.png"/>
                                    <h4 class="text-dark mt-4">E - LOADING</h4>
                                    <p class="text-dark">Purchase airtime load combos or regular load anytime.</p>
                                </div>
                            </a>
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/gcash.png"/>
                                    <h4 class="text-dark mt-4">G CASH</h4>
                                    <p class="text-dark">Paystore Business Center offers payment transactions Cash In & Cash Out using G Cash</p>
                                </div>
                            </a>
                        </div>                        
                    </div>
                </div><br/>
                <div class="row" id="services-remittances-assistance">
                    <div class="col-lg-12 col-12">
                        <div class="row text-center">
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/cebuana.png"/>
                                    <h4 class="text-dark mt-4">CEBUANA LHUILLIER</h4>
                                    <p class="text-dark">Paystore Business Center offers payment transactions and remittance with the partnership of Cebuana Lhuillier</p>
                                </div>
                            </a>
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/mlhuilier.png"/>
                                    <h4 class="text-dark mt-4">M LHUILLIER</h4>
                                    <p class="text-dark">Paystore Business Center offers transactions with the partnership of M Lhuillier Kwarta Padala</p>
                                </div>
                            </a>
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/psa-assistance.png"/>
                                    <h4 class="text-dark mt-4">PSA ASSISTANCE</h4>
                                    <p class="text-dark">Paystore Business Center offers PSA (Philippine Statistics Authority) Assistance services</p>
                                </div>
                            </a>                    
                        </div>
                    </div>
                </div><br/>
                <div class="row" id="services-nbi-assistance">
                    <div class="col-lg-12 col-12">
                        <div class="row text-center">
                            <a class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="100">
                                <div class="icon-box">
                                    <img src="public/img/services/nbi-assistance.png"/>
                                    <h4 class="text-dark mt-4">NBI ASSISTANCE</h4>
                                    <p class="text-dark">Paystore Business Center offers NBI (National Bureau of Investigation) Assistance services</p>
                                </div>
                            </a>
                        </div>                        
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= End Services Section ======= -->

        <!-- ======= Contact Section ======= -->

        <section id="contact_us" class="contact_us">
            <div class="container" data-aos="fade-up">
                <div class="section-title" >
                    <h2>Contact</h2>
                    <p>Contact Us</p>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="info">
                            <div class="address">
                                <i class="bi bi-geo-alt"></i>
                                <h4>Location:</h4>
                                <p>Doña Marilou Bldg, Alexander St.</p>
                                <p>Poblacion Urdaneta City, Pangasinan</p>
                            </div>
                            <div class="email">
                                <i class="bi bi-envelope"></i>
                                <h4>Email Us:</h4>
                                <p>contact.paystore@gmail.com</p>
                            </div>
                            <div class="phone">
                                <i class="bi bi-phone"></i>
                                <h4>Call:</h4>
                                <p>+639167277244</p>
                                <p>+639510501236</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 bg-default mt-n3">
                        <div class="info">
                            <form method="POST" class="php-email-form bg-transparent" id="email_us_form">
                                <div class="row g-3">
                                    <div class="form-group col-12" hidden>
                                        <input type="text" class="form-control" name="submit_mailer" id="submit_mailer">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Name</label> <span class="text-danger">*</span>
                                        <label class="text-sm text-danger error" for="your_name"></label>
                                        <input type="text" class="form-control" name="your_name" id="your_name" placeholder="Your Name">                                        
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Email</label> <span class="text-danger">*</span>
                                        <label class="text-sm text-danger error" for="your_email"></label>
                                        <input type="email" class="form-control" name="your_email" id="your_email" placeholder="Your Email">
                                    </div>
                                    <div class="form-group col-12">
                                        <label>Subject</label> <span class="text-danger">*</span>
                                        <label class="text-sm text-danger error" for="subject"></label>
                                        <input type="text" value="Paystore Contact Us & System Support" class="form-control" name="subject" id="subject" placeholder="Subject">
                                    </div>
                                    <div class="form-group col-12 mt-2">
                                        <label>Message Description</label> <span class="text-danger">*</span>
                                        <label class="text-sm text-danger error" for="message"></label>
                                        <textarea class="form-control" name="message" id="message" placeholder="Message Description" rows="5"></textarea>
                                    </div>
                                    <div class="form-group col-12">
                                        <button type="submit" class="btn btn-warning btn-sm text-white send_message" id="send_message"><img id="send-email-loader" src="public/img/spinner.gif" alt="loading" width="20px"/> Send Message</button>
                                    </div>
                                </div>
                            </form>                            
                        </div>
                    </div>
                </div>                
            </div>
        </section>

        <!-- ======= End Contact Section ======= -->


        <!-- ======= Modal Package Details ======= -->

        <form method="POST">
            <div class="modal fade" id="modal_package_details" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">PACKAGE DETAILS</h4>
                        </div>
                        <div class="modal-body">                                                
                            <div class="row g-3">
                                <div class="form-group col-md-6">
                                    <div id="package-img"></div>
                                </div>
                                <div class="form-group col-md-6">
                                    <div class="row g-3">
                                        <div class="form-group col-12">
                                            <h4 id="txt_package_name"></h4>
                                        </div>
                                        <div class="form-group col-12 mt-2">
                                            <h5 class="text-end" id="txt_package_price"></h5>
                                        </div>
                                        <div class="form-group col-12 mt-2">
                                            <div class="show-package-descriptions">
                                                <div class="show-package-descriptions-container">
                                                    <div class="show-package-descriptions-head">
                                                        <strong class="text-white" id="txt_offers"></strong>
                                                    </div>
                                                    <div class="show-package-descriptions-content">
                                                        <span class="text-muted mt-3" id="service_offers"></span>
                                                        <ul class="text-muted mt-2" id="lists_package_description"></ul>
                                                    </div>
                                                </div>
                                                <div class="show-package-descriptions-container">
                                                    <div class="show-package-descriptions-head">
                                                        <strong class="text-white" id="txt_package_inclusions"></strong>
                                                    </div>
                                                    <div class="show-package-descriptions-content">
                                                        <ul class="text-muted mt-2" id="lists_package_inclusions"></ul>
                                                    </div>
                                                </div>
                                                <div class="show-package-descriptions-container">
                                                    <div class="show-package-descriptions-head">
                                                        <strong class="text-white" id="txt_advantages"></strong>
                                                    </div>
                                                    <div class="show-package-descriptions-content">
                                                        <ul class="text-muted mt-2" id="renewal_upgrade"></ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <?php $packages->checkout_package(); ?>
                            <input type="hidden" id="package_avail" name="package_avail"/>
                            <button type="submit" class="btn btn-danger btn-block" name="btn_checkout" id="btn_checkout"><i class="ri-shopping-cart-fill"></i> Checkout</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="ri-close-line"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- ======= End Modal Package Details ======= -->

    </main>

</body>

<?php include('footer.php'); ?>

</html>