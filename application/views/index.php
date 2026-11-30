<?php
$this->load->view('includes/header');
?>

<div
    class="visual-block visual-theme-5 bg-dark hero-section text-black pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 col-xl-6 position-relative">
                <div class="me-25">

                    <div class="visual-textbox pt-0">
                        <span
                            class="text-white limited-offer py-15 px-15 rounded-pill mb-15 d-inline-block fa-xs">Your Trusted Loan consultation Partner</span>
                        <h1 class="text-light fw-bold">Meet <span class="text-orange">BhartFundWay.</span><br> Explore Smarter Loan<br> Consultation  With Us.
                        </h1>
                        <p class="text-light">BharatFundWay helps you explore suitable loan options through participating lending partners with professional guidance and application support.</p>


                        <div>
                            <a href="<?php echo site_url('onlineprocess/applynow'); ?>"
                                class="btn btn-white btn-sm"><span class="btn-text">Apply Now <i
                                        class="icon-arrow-right"></i></span></a>
                        </div>


                        <p class="text-light mt-10">
                            Check available options based on your eligibility and lender criteria.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6 col-xl-6 text-center">
                <img src="<?php echo base_url('assets/images/img/hero-right.png'); ?>" alt="image" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<main class="main">
    <section
        class="section section-theme-2 featured-joblix-block pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60 about-section"
        id="aboutus">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-lg-5 mt-10 mb-15 mb-md-30 mb-lg-0 aboutus-cnt text-center">
                    <img src="<?php echo base_url('assets/images/img/about.png'); ?>" alt="image" class="img-fluid">
                </div>
                <div class="col-12 col-lg-7 mt-10 mb-0">
                    <header class="section-header ms-md-30 ms-0 mb-0">
                        <span class="text-orange text-uppercase text-outlined text-top mb-15 d-block fw-bold">About
                            Us</span>
                        <h3 class="mb-10 text-blue">Simplifying Your Financial Decisions</h3>
                        <p class="">BharatFundWay is a financial assistance platform that helps individuals explore loan options from participating NBFCs and lending partners. We provide clear guidance and application support based on individual financial needs and applicable eligibility criteria.</p>

                        <div class="contact-support text-light bg-light-sky mt-20">
                            <div class="contact-box mb-0 ps-0">
                                <div class="text-start mb-10">
                                    <div class="icon bg-blue">
                                        <i class="fas fa-map-marker-alt text-light"></i>
                                    </div>
                                </div>
                                <div class="textbox ms-20">
                                    <h3 class="h4 text-blue">Registered Office</h3>
                                    <address>
                                        <?php echo COMPANY_ADDRESS; ?>
                                    </address>
                                </div>
                            </div>

                        </div>
                    </header>
                </div>

            </div>
        </div>
    </section>

<!--
    <section class="business-loan-process bg-light-sky pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 col-12 m-auto">
                    <header class="section-header d-flex flex-column text-center mb-40">
                        <span class="text-orange text-uppercase text-outlined text-top mb-15 d-block fw-bold">How to
                            Apply for
                            a</span>
                        <h3 class="mb-10 text-blue">How to Apply for a Personal Loan Online? </h3>
                        <p>Explore personal loan options through a simple online application process. Follow these steps to submit your details and proceed with lender evaluation.
                        </p>
                    </header>
                </div>
            </div>

            <div class="loan-process-grid">
                <div class="loan-process-item">
                    <div class="loan-process-number text-orange">01</div>
                    <div class="loan-process-content ms-lg-30 ms-md-50 ms-0">
                        <h6 class="text-blue">Check Your Eligibility</h6>
                        <p>Enter basic personal details to explore loan options based on lender criteria.</p>
                        <img src="<?php echo base_url('assets/images/img/timeline-border.png'); ?>" alt="image"
                            class="img-fluid process-border-img d-md-block d-none">
                    </div>
                </div>

                <div class="loan-process-item">
                    <div class="loan-process-number text-orange">02</div>
                    <div class="loan-process-content ms-lg-30 ms-md-50 ms-0">
                        <h6 class="text-blue">Application Review</h6>
                        <p>Your application details are reviewed according to the lender's eligibility requirements.</p>
                        <img src="<?php echo base_url('assets/images/img/timeline-border.png'); ?>" alt="image"
                            class="img-fluid process-border-img d-md-block d-none">
                    </div>
                </div>

                <div class="loan-process-item">
                    <div class="loan-process-number text-orange">03</div>
                    <div class="loan-process-content ms-lg-30 ms-md-50 ms-0">
                        <h6 class="text-blue">Complete Your Application</h6>
                        <p>Fill out the online form with the required personal and personal information.</p>
                        <img src="<?php echo base_url('assets/images/img/timeline-border.png'); ?>" alt="image"
                            class="img-fluid process-border-img d-md-block d-none">
                    </div>
                </div>

                <div class="loan-process-item">
                    <div class="loan-process-number text-orange">04</div>
                    <div class="loan-process-content ms-lg-30 ms-md-50 ms-0">
                        <h5 class="text-blue">Review Loan Terms</h5>
                        <p>Check the offered loan amount, interest rate, applicable charges and repayment tenure before accepting.</p>
                        <img src="<?php echo base_url('assets/images/img/timeline-border.png'); ?>" alt="image"
                            class="img-fluid process-border-img d-md-block d-none">
                    </div>
                </div>

                <div class="loan-process-item">
                    <div class="loan-process-number text-orange">05</div>
                    <div class="loan-process-content ms-lg-30 ms-md-50 ms-0">
                        <h6 class="text-blue">Submit Required Documents</h6>
                        <p>Provide relevant documents, such as KYC details, bank statements and records, as requested.
                        </p>
                        <img src="<?php echo base_url('assets/images/img/timeline-border.png'); ?>" alt="image"
                            class="img-fluid process-border-img d-md-block d-none">
                    </div>
                </div>

                <div class="loan-process-item">
                    <div class="loan-process-number text-orange">06</div>
                    <div class="loan-process-content ms-lg-30 ms-md-50 ms-0">
                        <h6 class="text-blue">Loan Processing</h6>
                        <p>Once approved, the lender processes the loan according to its applicable policies and timelines.</p>
                        <img src="<?php echo base_url('assets/images/img/timeline-border.png'); ?>" alt="image"
                            class="img-fluid process-border-img d-md-block d-none">
                    </div>
                </div>

            </div>
        </div>
    </section>

-->
    <section class="section section-theme-9 featured_Jobs_Block pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60" id="">
        <div class="container">

            <div class="row bg-blue p-30 counter-section align-items-center">
                <div class="col-xl-3 col-12 m-auto bg-orange p-20 rating-left mb-lg-0 mb-30">

                    <header class="section-header ms-5 mb-0">
                        <h2 class="text-light">4.8/5</h2>
                        <h6 class="text-light">Customer Rating</h6>
                        <p class="text-light">Rated by business owners who funded their growth with us.</p>
                    </header>

                </div>
                <div class="col-xl-9 col-12 m-auto">
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-12">
                            <h2 class="text-light">₹5 Cr+</h2>
                            <p class="text-light small mb-0">Loan Applications Assisted</p>
                        </div>
                        <div class="col-md-4 col-sm-4 col-12">
                            <h2 class="text-light">12,000+</h2>
                            <p class="text-light small mb-0">Customers Supported</p>
                        </div>
                        <div class="col-md-4 col-sm-4 col-12">
                            <h2 class="text-light">10+ </h2>
                            <p class="text-light small mb-0">NBFC Partners</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <section
        class="section section-theme-2 how-we-help-block pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60 bg-light-sky">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 col-12 m-auto">
                    <header class="section-header mb-25 text-center">
                        <p class="text-orange mb-10 mb-lg-15 title-text text-color-blue text-uppercase fw-bold">The
                            Difference
                            We Bring</p>
                        <h3 class="mb-0 text-blue">Why Choose BharatFundWay?</h3>
                    </header>
                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-12 img-col">
                <div class="row g-15">
                    <div class="col-md-4">
                        <div class="commmon-box h-100">
                            <div class="text-start mb-10">
                                <div class="d-flex justify-content-between align-items-center mb-40">
                                    <div
                                        class="icon d-flex align-items-center justify-content-center categories-image-wrap bg-blue">
                                        <i class="fas fa-handshake fs-6 text-white"></i>
                                    </div>
                                    <span class="title-number"><i class="fas fa-external-link-alt"></i></span>
                                </div>
                            </div>
                            <div class="text-start">
                                <h6 class="text-blue">Multiple Lending Partners</h6>
                                <p class="mt-10 mb-0">Explore loan options from participating NBFCs and lending partners based on eligibility.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="commmon-box h-100">
                            <div class="text-start mb-10">
                                <div class="d-flex justify-content-between align-items-center mb-40">
                                    <div
                                        class="icon d-flex align-items-center justify-content-center categories-image-wrap bg-blue">
                                        <i class="fas fa-laptop fs-6 text-white"></i>
                                    </div>
                                    <span class="title-number"><i class="fas fa-external-link-alt"></i></span>
                                </div>
                            </div>
                            <div class="text-start">
                                <h6 class="text-blue">Convenient Online Process</h6>
                                <p class="mt-10 mb-0">Begin your loan application online with simple steps and clear guidance.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="commmon-box h-100">
                            <div class="text-start mb-10">
                                <div class="d-flex justify-content-between align-items-center mb-40">
                                    <div
                                        class="icon d-flex align-items-center justify-content-center categories-image-wrap bg-blue">
                                        <i class="fas fa-hand-point-up fs-6 text-white"></i>
                                    </div>
                                    <span class="title-number"><i class="fas fa-external-link-alt"></i></span>
                                </div>
                            </div>
                            <div class="text-start">
                                <h6 class="text-blue">Flexible Application Support</h6>
                                <p class="mt-10 mb-0">Explore loan options independently or choose assistance during the application process.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section
        class="section section-theme-2 featured_Jobs_Block pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60 how-we-help-block"
        id="testimonial">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 col-12 m-auto">
                    <header class="section-header mb-25 text-center">
                        <p class="text-orange mb-10 mb-lg-15 title-text text-color-blue text-uppercase fw-bold">
                            TESTIMONIALS</p>
                        <h3 class="mb-0 text-blue">Our Customers, Our Pride</h3>
                    </header>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 col-12 m-auto">
                    <div class="client_testimonials">
                        <div class="client_testimonials_slider">
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>BharatFundWay helped me understand the available loan options. The information was clear, and the application steps were easy to follow.”</p>
                                    </div>

                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Dhruv Vekariya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>I found the platform simple to use. The guidance helped me understand the documentation and application requirements.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Hetal Gajera</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>The team explained the loan process clearly. I appreciated their professional approach and helpful communication.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Nirav Dobariya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>BharatFundWay provided useful information about different loan options. The overall experience was informative and convenient.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Krupa Kachhadiya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>The application process was well explained. I received helpful guidance about eligibility and the required documents.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Jaydeep Savaliya/p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>I liked how the platform presented financial information in a simple way. It made exploring loan options easier.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Mansi Radadiya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>The support team helped me understand the different stages of the loan application. Their communication was clear and professional.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Harshil Babariya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>BharatFundWay made it easier to learn about financing options. The information was straightforward and useful.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Niyati Dholakiya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>I appreciated the clear explanation of loan eligibility and documentation. The platform was easy to navigate.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Parth Chovatiya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                            <div>
                                <div class="bg-white p-0 testimonial-card text-center">

                                    <div class="card-comment text-blue">
                                        <p>The team provided helpful guidance throughout my enquiry. I found the experience organised and informative.”</p>
                                    </div>
                                    <div class="mb-10">
                                        <img src="<?php echo base_url('assets/images/testimonial/user.png'); ?>" style="width: 30px; height: 30px;"
                                            alt="image" class="img-fluid process-border-img m-auto">
                                    </div>
                                    <p class="card-position mb-0 lh-sm text-blue">Riddhi Vaghasiya</p>
                                    <div class="rates-review mb-0">
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                        <img src="<?= base_url('assets/images/star.svg'); ?>" />
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-theme-14 jobs_waiting pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60 bg-light-sky"
        id="products">
        <div class="container">
            <div class="">
                <div class="row p-10">
                    <div class="col-lg-10 m-auto wrap-holder position-relative">
                        <div class="row">
                            <div class="col-lg-7 col-md-12 col-12">
                                <div class="left_align">
                                    <div class="text-hold p-lg-30 p-20 pb-lg-0">
                                        <h3 class="text-white">Explore Personal Loan <br> <span
                                                class="text-orange">Options
                                                Online</span></h3>
                                        <p>Discover personal loan options from participating lending partners based on your eligibility and financial requirements.</p>
                                        <ul class="steps-list d-block mb-10">
                                            <li class="ps-0 py-0 pe-0 mb-lg-0 mb-10"> <i class="icon-check"></i>On-Call Assistance
                                            </li>
                                            <li class="ps-0 py-0 pe-0 mb-lg-0 mb-10">
                                                <i class="icon-check"></i>Partnered With Multiple NBFCs
                                            </li>
                                            <li class="ps-0 py-0 pe-0 mb-lg-0 mb-10"><i class="icon-check"></i>100% Online Process</li>
                                        </ul>
                                        <div class="btns d-flex align-items-center pb-0">
                                            <a href="<?php echo site_url('onlineprocess/applynow'); ?>"
                                                class="btn btn-orange btn-sm rounded-pill"><span class="btn-text">Get consultation Now <img
                                                        src="<?php echo base_url('assets/images/icons/arrow-right.png'); ?>"
                                                        alt="Video Image"></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-12 col-12">
                                <div class="right_align right-image text-end">
                                    <img src="<?php echo base_url('assets/images/img/product-img.png'); ?>"
                                        class="object-cover" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!--
    <section class="section section-theme-5 how-work-block pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 col-12 m-auto">
                    <header class="section-header mb-25 text-center">
                        <span class="text-orange text-uppercase text-outlined text-top mb-15 d-block fw-bold">
                            Loan Calculator</span>
                        <h3 class="mb-0 text-blue">Know Your EMI in Seconds</h3>
                        <p>Simplify Your Financial Planning</p>
                    </header>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-12 col-12">
                    <div class="row">

                        <script src="https://emicalculator.net/widget/2.0/js/emicalc-loader.min.js"
                            type="text/javascript">
                        </script>
                        <div id="ecww-widgetwrapper" style="min-width:250px;width:100%;">
                            <div id="ecww-widget"
                                style="position:relative;padding-top:0;padding-bottom:280px;height:0;overflow:hidden;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
-->
    <section
        class="section section-contact section-theme-1 pt-60 pt-md-60 pt-xl-70 pb-60 pb-xl-70 pb-md-60 contact-section bg-light-sky"
        id="contactus">
        <div class="container">

            <div class="row">
                <div class="col-xl-7 col-12 m-auto">
                    <header class="section-header text-center text-lg-center">
                        <span class="text-orange text-uppercase text-outlined text-top mb-10 d-block">Support
                            Desk</span>
                        <h3 class="text-blue">Your Questions, Our Support</h3>
                        <p class="text-center">Reach out to our team for information and application assistance.</p>
                    </header>
                </div>
            </div>
            <div class="contact-form">
                <div class="row justify-content-between">
                    <div class="col-12 col-md-5 col-lg-5">
                        <div class="contact-support text-light mb-15">

                            <div class="contact-box mb-0">
                                <div class="text-start mb-10">
                                    <div class="icon">
                                        <i class="fas fa-phone-alt text-blue"></i>
                                    </div>
                                </div>
                                <div class="textbox ms-20">
                                    <h3 class="h4 text-blue">Customer Support</h3>
                                    <p>
                                        <a href="tel:<?php echo COMPANY_MOBILE; ?>"
                                            class="text-dark"><?php echo COMPANY_MOBILE; ?></a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="contact-support text-light mb-15">
                            <div class="contact-box mb-0">
                                <div class="text-start mb-10">
                                    <div class="icon">
                                        <i class="far fa-envelope text-blue"></i>
                                    </div>
                                </div>
                                <div class="textbox ms-20">
                                    <h3 class="h4 text-blue">Mail Us</h3>
                                    <p>
                                        <a href="mailto:<?php echo COMPANY_EMAIL; ?>"
                                            class="text-dark"><?php echo COMPANY_EMAIL; ?></a>
                                    </p>
                                </div>
                            </div>

                        </div>
                        <div class="contact-support text-light mb-15">
                            <div class="contact-box mb-0">
                                <div class="text-start mb-10">
                                    <div class="icon">
                                        <i class="fas fa-map-marker-alt text-blue"></i>
                                    </div>
                                </div>
                                <div class="textbox ms-20">
                                    <h3 class="h4 text-blue">Head Office</h3>
                                    <address>
                                        <?php echo COMPANY_ADDRESS; ?>
                                    </address>
                                </div>
                            </div>
                        </div>
                        <div class="contact-support text-light mb-15">
                            <div class="contact-box mb-0">
                                <div class="text-start mb-10">
                                    <div class="icon">
                                        <i class="far fa-clock text-blue"></i>
                                    </div>
                                </div>
                                <div class="textbox ms-20">
                                    <h3 class="h4 text-blue">Working Hours</h3>
                                    <address>
                                        Mon to Sat: 10:00 AM – 5:00 PM, Sunday: Closed
                                    </address>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-7 col-lg-7 m-auto">
                        <div class="contact-form-right bg-blue p-30">
                            <?php echo form_open('infopage/contactsubmission', array('id' => 'contactForm', 'class' => 'contac-form', 'novalidate' => 'novalidate')); ?>
                            <h5 class="text-white
                       ">Send a message</h5>
                            <div class="row">
                                <div class="form-group col-md-6 col-12 mb-15 mb-md-20 mb-lg-25">
                                    <label class="h6 mb-10 text-white">Full Name</label>
                                    <input class="form-control" type="text" name="fullname" placeholder="Your Name"
                                        required data-validation-regex-regex="^[a-zA-Z ]*$">
                                    <div class="help-block font-small-3"></div>
                                </div>
                                <div class="form-group col-md-6 col-12 mb-15 mb-md-20 mb-lg-25">
                                    <label class="h6 mb-10 text-white">Mobile number</label>
                                    <input class="form-control" type="text" name="mobile" placeholder="Your Mobile"
                                        required minlength="10" maxlength="10" inputmode="numeric"
                                        data-validation-regex-regex="^[6789]\d{9}$"
                                        data-validation-regex-message="Enter valid mobile number">
                                    <div class="help-block font-small-3"></div>
                                </div>
                                <div class="form-group col-md-6 col-12 mb-15 mb-md-20 mb-lg-25">
                                    <label class="h6 mb-10 text-white">Email Address</label>
                                    <input class="form-control" type="email" name="email" placeholder="Your Email Id"
                                        required>
                                    <div class="help-block font-small-3"></div>
                                </div>
                                <div class="form-group col-md-6 col-12 mb-15 mb-md-20 mb-lg-25">
                                    <label class="h6 mb-10 text-white">Subject</label>
                                    <input class="form-control" type="text" name="subject" placeholder="Your Subject"
                                        required>
                                    <div class="help-block font-small-3"></div>
                                </div>
                                <div class="form-group col-12 mb-15 mb-md-20 mb-lg-25">
                                    <label class="h6 mb-10 text-white">Your Message</label>
                                    <textarea class="form-control" name="message" cols="30" rows="10"
                                        placeholder="Your Message" required></textarea>
                                    <div class="help-block font-small-3"></div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-orange btn-sm w-100 text-uppercase"><span
                                            class="btn-text">Submit</span></button>
                                </div>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php if ($msg[0]->option_value == 1 && $msg[1]->option_value != '') { ?>
    <div class="modal fade" id="welcomemsg" tabindex="-1" aria-labelledby="loginmodal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered login-pop-form" role="document">
            <div class="modal-content" id="loginmodal">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php echo $msg[1]->option_value; ?>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</main>

<?php
$this->load->view('includes/footer');
?>

<script type="text/javascript">
$(function() {
    $('#submitForm3').on('submit', function(e) {
        e.preventDefault();
        var pageid = $('#getapage').find(":selected").val();

        if (pageid == 1 || pageid == 2) {
            window.location = "onlineprocess/applynow";
        }
    });
});
</script>

<script type="text/javascript">
$(window).on('load', function() {
    $('#welcomemsg').modal('show');
});
</script>