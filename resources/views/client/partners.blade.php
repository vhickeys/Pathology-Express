@extends('layouts.client')

@section('title', 'Partners')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header bg-section" style="background: url('{{ asset('client/images/partners.jpg') }}')">
        <!-- Page Header Box Start -->
        <div class="page-header-box">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Page Header Content Start -->
                        <div class="page-header-content">
                            <h1 class="wow fadeInUp">Partner <span>With Us</span></h1>
                        </div>
                        <!-- Page Header Content End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header Box End -->
    </div>
    <!-- Page Header End -->

    <!-- Who we are Section Start -->
    <div class="company-growth bg-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <!-- Company Growth Image Start -->
                    <div class="company-growth-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('client/images/pe-diagnostics.jpg') }}" alt="{{ config('app.name') }}">
                        </figure>
                    </div>
                    <!-- Company Growth Image End -->
                </div>

                <div class="col-lg-7">
                    <!-- Company Growth Content Start -->
                    <div class="company-growth-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h2 class="wow fadeInUp" data-wow-delay="0.25s">Let’s build the future of <span>diagnostics
                                    together</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.5s">We're excited to introduce you to Pathology
                                Express (PE), Africa's premier digital platform for seamless diagnostic access and
                                collaboration. <br><br>
                                PE empowers healthcare providers like you to order, manage, and interpret medical laboratory
                                and pathology tests across a growing network of accredited centers throughout Africa.
                                Whether you're a solo practitioner, a clinic, or a hospital, PE is designed to simplify your
                                workflow and elevate your diagnostic capabilities.
                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Company Growth Button Start -->
                        <div class="company-growth-btn wow fadeInUp" data-wow-delay="0.75s">
                            <a href="https://healthpassport.africa/auth/register?access=enrollees" class="btn-default">get
                                started</a>
                        </div>
                        <!-- Company Growth Button End -->
                    </div>
                    <!-- Company Growth Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Who we are Section End -->

    <!-- Our Approach Start -->
    <div class="our-approach bg-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-7">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Why Join PE?</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.25s"> Built for Africa, <span>Ready for the World</span>
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-5">
                    <!-- Section Btn Start -->
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.5s">
                        <a href="https://healthpassport.africa/auth/register?access=enrollees" class="btn-default">Register
                            Here</a>
                    </div>
                    <!-- Section Btn End -->
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Our Approach Content Start -->
                    <div class="our-approach-content">

                        <!-- Mission Vision Item Start -->
                        <div class="mission-vision-list">
                            <div class="row">

                                <div class="col-md-6 col-12">
                                    <!-- Mission Vision Item Start -->
                                    <div class="mission-vision-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="{{ asset('client/images/icon-our-mission.svg') }}"
                                                alt="{{ config('app.name') }}">
                                        </div>

                                        <div class="mission-vision-content">
                                            <h3>Why Join PE?</h3>
                                            <div class="mt-4">
                                                <ul class="list-group list-group-flush">

                                                    <li class="list-group-item d-flex align-items-start">
                                                        <i class="bi bi-globe2 me-3 fs-5 text-primary"></i>
                                                        <span><strong>Pan-African Reach:</strong> Access tests and results
                                                            across borders for seamless continuity of care.</span>
                                                    </li>

                                                    <li class="list-group-item d-flex align-items-start">
                                                        <i class="bi bi-geo-alt me-3 fs-5 text-primary"></i>
                                                        <span><strong>Flexible Sample Collection:</strong> Collect samples
                                                            at your facility, the patient’s home, or a nearby center.</span>
                                                    </li>

                                                    <li class="list-group-item d-flex align-items-start">
                                                        <i class="bi bi-people me-3 fs-5 text-primary"></i>
                                                        <span><strong>Cross-Centre Interpretation:</strong> Collaborate with
                                                            specialists across labs for deeper clinical insights.</span>
                                                    </li>

                                                    <li class="list-group-item d-flex align-items-start">
                                                        <i class="bi bi-shield-check me-3 fs-5 text-primary"></i>
                                                        <span><strong>Secure Result Delivery:</strong> Send results to
                                                            patients or providers digitally or physically.</span>
                                                    </li>

                                                    <li class="list-group-item d-flex align-items-start">
                                                        <i class="bi bi-layers me-3 fs-5 text-primary"></i>
                                                        <span><strong>Streamlined Workflow:</strong> Enjoy digital ordering,
                                                            tracking, and reporting in one unified platform.</span>
                                                    </li>

                                                    <li class="list-group-item d-flex align-items-start">
                                                        <i class="bi bi-bar-chart-line me-3 fs-5 text-primary"></i>
                                                        <span><strong>Revenue & Visibility:</strong> Expand your reach,
                                                            attract new patients, and unlock new revenue channels.</span>
                                                    </li>

                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Mission Vision Item End -->
                                </div>

                                <div class="col-md-6 col-12">
                                    <!-- Mission Vision Item Start -->
                                    <div class="mission-vision-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="{{ asset('client/images/icon-our-vision.svg') }}"
                                                alt="{{ config('app.name') }}">
                                        </div>

                                        <div class="mission-vision-content">
                                            <h3>Getting Started Is Easy</h3>
                                            <p>
                                                Enrolment is free and takes only a few minutes. Once onboarded, you'll
                                                access your provider dashboard,
                                                training resources, and a dedicated support team to help integrate PE into
                                                your workflow.
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Mission Vision Item End -->
                                </div>

                                <div class="col-lg-12 col-12">
                                    <!-- Our Value Item Start -->
                                    <div class="mission-vision-item our-value-item wow fadeInUp" data-wow-delay="0.6s">
                                        <div class="icon-box">
                                            <img src="{{ asset('client/images/icon-our-value.svg') }}"
                                                alt="{{ config('app.name') }}">
                                        </div>

                                        <div class="mission-vision-content">
                                            <h3>Be Part of the Future</h3>
                                            <p>
                                                Join hundreds of forward-thinking providers already transforming care
                                                delivery through faster,
                                                smarter, and more connected diagnostics. <br><br>
                                                <strong>Pathology Express: Precision Delivered. Care Elevated.</strong><br>
                                                We’d love to welcome you to the PE network. Let’s build the future of
                                                diagnostics together.
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Our Value Item End -->
                                </div>

                            </div>
                        </div>
                        <!-- Mission Vision Item End -->

                        <!-- Our Approach Content Footer Start -->
                        <div class="our-approach-content-footer wow fadeInUp" data-wow-delay="0.8s">
                            <a href="https://healthpassport.africa/auth/register?access=providers" class="btn-default">
                                Join the PE Network <u>Register as a Provider</u>
                            </a>
                        </div>
                        <!-- Our Approach Content Footer End -->

                    </div>
                    <!-- Our Approach Content End -->

                </div>
            </div>
        </div>
    </div>
    <!-- Our Approach End -->

@endsection
