@extends('layouts.client')

@section('title', 'Homepage')

@section('content')

    <!-- Hero Section Start -->
    <div class="hero bg-section hero-slider-layout">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Hero Slide Start -->
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <!-- Slider Image Start -->
                        <div class="hero-slider-image">
                            <img src="{{ asset('client/images/hero-bg.jpg') }}" alt="{{ config('app.name') }}">
                        </div>
                        <!-- Slider Image End -->

                        <!-- Hero Section Start -->
                        <div class="hero-section">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <!-- Hero Content Start -->
                                        <div class="hero-content">
                                            <!-- Section Title Start -->
                                            <div class="section-title">
                                                <h3 class="wow fadeInUp">Welcome to {{ config('app.name') }}.</h3>
                                                <h1 class="wow fadeInUp" data-wow-delay="0.2s">A Continent-wide Diagnostic
                                                    <span>Access Platform </span>
                                                </h1>
                                                <p class="wow fadeInUp" data-wow-delay="0.4s">Empowers health professionals
                                                    and enrolees to seamlessly order, manage, and interpret medical
                                                    laboratory and pathology tests regardless of location.</p>
                                            </div>
                                            <!-- Section Title End -->

                                            <!-- Hero Button Start -->
                                            <div class="hero-btn wow fadeInUp" data-wow-delay="0.6s">
                                                <a href="contact.html" class="btn-default">get in touch</a>
                                                <a href="" class="btn-default btn-highlighted">explore more</a>
                                            </div>
                                            <!-- Hero Button End -->
                                        </div>
                                        <!-- Hero Content End -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Hero Section End -->
                    </div>
                </div>
                <!-- Hero Slide End -->

                <!-- Hero Slide Start -->
                <div class="swiper-slide">
                    <div class="hero-slide">
                        <!-- Slider Image Start -->
                        <div class="hero-slider-image">
                            <img src="{{ asset('client/images/hero-bg-2.jpg') }}" alt="{{ config('app.name') }}">
                        </div>
                        <!-- Slider Image End -->

                        <!-- Hero Section Start -->
                        <div class="hero-section">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <!-- Hero Content Start -->
                                        <div class="hero-content">
                                            <!-- Section Title Start -->
                                            <div class="section-title">
                                                <h3 class="wow fadeInUp">Welcome to {{ config('app.name') }}.</h3>
                                                <h1 class="wow fadeInUp" data-wow-delay="0.2s">A Truly Borderless
                                                    <span>Diagnostic Experience</span>
                                                </h1>
                                                <p class="wow fadeInUp" data-wow-delay="0.4s">We connects users to a growing
                                                    network of accredited laboratories and pathology centres, enabling a new
                                                    era of convenience, choice, and clinical collaboration.</p>
                                            </div>
                                            <!-- Section Title End -->

                                            <!-- Hero Button Start -->
                                            <div class="hero-btn wow fadeInUp" data-wow-delay="0.6s">
                                                <a href="contact.html" class="btn-default">get in touch</a>
                                                <a href="" class="btn-default btn-highlighted">explore
                                                    more</a>
                                            </div>
                                            <!-- Hero Button End -->
                                        </div>
                                        <!-- Hero Content End -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Hero Section End -->
                    </div>
                </div>
                <!-- Hero Slide End -->
            </div>
            <div class="hero-pagination"></div>
        </div>
    </div>
    <!-- Hero Section End -->


    <!-- Who we are Section Start -->
    <div class="company-growth bg-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <!-- Company Growth Image Start -->
                    <div class="company-growth-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('client/images/company-growth-img.jpg') }}" alt="{{ config('app.name') }}">
                        </figure>
                    </div>
                    <!-- Company Growth Image End -->
                </div>

                <div class="col-lg-7">
                    <!-- Company Growth Content Start -->
                    <div class="company-growth-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h2 class="wow fadeInUp" data-wow-delay="0.25s">Seamlessly Order, Manage, and Interpret Medical
                                Laboratory <span>and Pathology Tests</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.5s">We connects users to a growing network of
                                accredited laboratories and pathology centres, enabling a new era of convenience, choice,
                                and clinical collaboration.</p>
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

    <!-- Our Service Start -->
    <div class="our-service bg-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <!-- Service Content Start -->
                    <div class="service-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Why {{ config('app.name') }}</h3>
                            <h2 class="wow fadeInUp" data-wow-delay="0.25s"><span>Agile and Patient-centred</span>
                                Healthcare
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.5s">In todays fast-evolving healthcare landscape,
                                access, speed, and precision are no longer luxuries, they're expectations. Pathology Express
                                (PE) is a revolutionary digital platform designed to meet those expectations by transforming
                                how medical laboratory and pathology services are accessed, delivered, and experienced
                                across Africa.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Service Btn Start -->
                        <div class="service-btn wow fadeInUp" data-wow-delay="0.75s">
                            <a href="https://healthpassport.africa/auth/register?access=enrollees"
                                class="btn-default">Signup as an Enrollee</a>
                        </div>
                        <!-- Service Btn End -->
                    </div>
                    <!-- Service Content End -->
                </div>

                <div class="col-lg-7">
                    <!-- Service Item List Start -->
                    <div class="service-item-list">
                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{ asset('client/images/icon-services-1.svg') }}" alt="{{ config('app.name') }}">
                            </div>

                            <div class="service-item-content">
                                <h3>Test Ordering Made Easy</h3>
                                <p>Health professionals and patients can digitally request a wide range of laboratory and
                                    pathology tests </p>
                            </div>
                        </div>
                        <!-- Service Item Start -->

                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{ asset('client/images/icon-services-2.svg') }}"
                                    alt="{{ config('app.name') }}">
                            </div>

                            <div class="service-item-content">
                                <h3>Flexible Sample Collection</h3>
                                <p>Choose where samples are collected: at home, at work, at a clinic, or at any preferred
                                    collection point.</p>
                            </div>
                        </div>
                        <!-- Service Item Start -->

                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{ asset('client/images/icon-services-3.svg') }}"
                                    alt="{{ config('app.name') }}">
                            </div>

                            <div class="service-item-content">
                                <h3>Flexible Test Processing</h3>
                                <p>Tests can be processed at any participating lab or pathology centre of your choice,
                                    regardless of where the sample was collected.</p>
                            </div>
                        </div>
                        <!-- Service Item Start -->

                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="{{ asset('client/images/icon-services-4.svg') }}"
                                    alt="{{ config('app.name') }}">
                            </div>

                            <div class="service-item-content">
                                <h3>Cross-Centre Interpretation</h3>
                                <p>Results can be interpreted by any authorized health professional or specialist across the
                                    PE network, enabling second opinions and subspecialty insights.</p>
                            </div>
                        </div>
                        <!-- Service Item Start -->

                    </div>
                    <!-- Service Item List End -->

                    <!-- Service Footer Start -->
                    <div class="service-footer wow fadeInUp" data-wow-delay="0.25s">
                        <p><span>Health professional?</span>Then register as a <a
                                href="https://healthpassport.africa/auth/register?access=healthcare-professionals">health
                                professional here</a></p>
                    </div>
                    <!-- Service Footer Start -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Service End -->

    <!-- Our Expertise Section Start -->
    <div class="our-expertise">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Our Expertise Content Start -->
                    <div class="our-expertise-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">{{ config('app.name') }}</h3>
                            <h2 class="wow fadeInUp" data-wow-delay="0.25s"> Built for Africa, <span>Ready for the
                                    World!</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.5s">PE is designed with Africa's unique healthcare
                                challenges in mind—geographic fragmentation, limited lab access, and growing demand for
                                digital health solutions. By bridging these gaps, PE is not just a platform</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Expertise Button Start -->
                        <div class="expertise-btn wow fadeInUp" data-wow-delay="0.75s">
                            <a href="" class="btn-default">Become a partner</a>
                        </div>
                        <!-- Expertise Button End -->
                    </div>
                    <!-- Our Expertise Content End -->
                </div>

                <div class="col-lg-6">
                    <div class="expertise-list">
                        <!-- Expertise Item Start -->
                        <div class="expertise-item wow fadeInUp">
                            <div class="expertise-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/expertise-image-1.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="expertise-content">
                                <p>Universal diagnostic access</p>
                            </div>
                        </div>
                        <!-- Expertise Item End -->

                        <!-- Expertise Item Start -->
                        <div class="expertise-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="expertise-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/expertise-image-2.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="expertise-content">
                                <p>Cross-border health collaboration</p>
                            </div>
                        </div>
                        <!-- Expertise Item End -->

                        <!-- Expertise Item Start -->
                        <div class="expertise-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="expertise-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/expertise-image-3.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="expertise-content">
                                <p>Data-driven public health intelligence</p>
                            </div>
                        </div>
                        <!-- Expertise Item End -->

                        <!-- Expertise Item Start -->
                        <div class="expertise-item wow fadeInUp" data-wow-delay="0.8s">
                            <div class="expertise-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/expertise-image-4.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="expertise-content">
                                <p>Scalable, sustainable healthcare delivery</p>
                            </div>
                        </div>
                        <!-- Expertise Item End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Expertise Section End -->

    <!-- Intro Video Section Start -->
    <div class="intro-video bg-section parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-8">
                    <!-- Section Title Start -->
                    <div class="section-title wow fadeInUp">
                        <h2> Why Pathology Express<span> Matters</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6 col-md-4">
                    <!-- Intro Video Box Start -->
                    <div class="intro-video-box">
                        <!-- Video Play Button Start -->
                        <div class="video-play-button">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video"
                                data-cursor-text="Play">
                                <i class="fa-solid fa-play"></i>
                            </a>
                            <p>watch video</p>
                        </div>
                        <!-- Video Play Button End -->
                    </div>
                    <!-- Intro Video Box End -->
                </div>

                <div class="col-lg-12">
                    <!-- Intro Video List Start -->
                    <div class="intro-video-list wow fadeInUp" data-wow-delay="0.25s">
                        <ul>
                            <li>For Health Professionals: PE streamlines diagnostics, reduces administrative burden</li>
                            <li>For Patients: PE offers freedom of choice, faster turnaround times, and a personalized diagnostic journey that fits their lifestyle and location.</li>
                            <li>For Labs and Pathology Centres: PE increases visibility, optimizes capacity utilization, and opens new revenue streams through shared access and referrals.</li>
                        </ul>
                    </div>
                    <!-- Intro Video List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Intro Video Section End -->

    <!-- Our Blog Section Start -->
    <div class="our-blog">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Our Blog Content Start -->
                    <div class="our-blog-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">news/post</h3>
                            <h2 class="wow fadeInUp" data-wow-delay="0.25s">Latest updates on <span>Health Passport
                                    Africa</span></h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Our Blog Button Start -->
                        <div class="our-blog-btn wow fadeInUp" data-wow-delay="0.5s">
                            <a href="https://healthpassport.africa" class="btn-default">Learn More</a>
                        </div>
                        <!-- Our Blog Button End -->
                    </div>
                    <!-- Our Blog Content End -->
                </div>

                <div class="col-lg-8">
                    <!-- Blog Box Start -->
                    <div class="blog-box">
                        <!-- Blog Item Start -->
                        <div class="blog-item wow fadeInUp">
                            <!-- Blog Featured Image Start -->
                            <div class="blog-featured-image">
                                <a href="javascript:void(0)" class="image-anime" data-cursor-text="View">
                                    <figure>
                                        <img src="{{ asset('client/images/post-1.jpg') }}"
                                            alt="{{ config('app.name') }}">
                                    </figure>
                                </a>
                            </div>
                            <!-- Blog Featured Image End -->

                            <!-- Blog Item Body Start -->
                            <div class="blog-item-body">
                                <!-- Blog Item Content Start -->
                                <div class="blog-item-content">
                                    <h2><a href="javascript:void(0)">Mental Wellness and Resilience The Power of
                                            Coaching</a></h2>
                                    <p>Mental wellness and resilience are crucial for navigating life's challenges.</p>
                                </div>
                                <!-- Blog Item Content End -->

                                <!-- Blog Item Button Start -->
                                <div class="blog-item-btn">
                                    <a href="javascript:void(0)" class="btn-default">read more</a>
                                </div>
                                <!-- Blog Item Button End -->
                            </div>
                            <!-- Blog Item Body End -->
                        </div>
                        <!-- Blog Item End -->

                        <!-- Blog Item Start -->
                        <div class="blog-item wow fadeInUp" data-wow-delay="0.25s">
                            <!-- Blog Featured Image Start -->
                            <div class="blog-featured-image">
                                <a href="javascript:void(0)" class="image-anime" data-cursor-text="View">
                                    <figure>
                                        <img src="{{ asset('client/images/post-2.jpg') }}"
                                            alt="{{ config('app.name') }}">
                                    </figure>
                                </a>
                            </div>
                            <!-- Blog Featured Image End -->

                            <!-- Blog Item Body Start -->
                            <div class="blog-item-body">
                                <!-- Blog Item Content Start -->
                                <div class="blog-item-content">
                                    <h2><a href="javascript:void(0)">How to Maintain Work-Life Balance in a Busy
                                            World</a></h2>
                                    <p>Maintaining work-life balance in today's fast-paced world can be challenging.</p>
                                </div>
                                <!-- Blog Item Content End -->

                                <!-- Blog Item Button Start -->
                                <div class="blog-item-btn">
                                    <a href="javascript:void(0)" class="btn-default">read more</a>
                                </div>
                                <!-- Blog Item Button End -->
                            </div>
                            <!-- Blog Item Body End -->
                        </div>
                        <!-- Blog Item End -->

                        <!-- Blog Item Start -->
                        <div class="blog-item wow fadeInUp" data-wow-delay="0.5s">
                            <!-- Blog Featured Image Start -->
                            <div class="blog-featured-image">
                                <a href="javascript:void(0)" class="image-anime" data-cursor-text="View">
                                    <figure>
                                        <img src="{{ asset('client/images/post-3.jpg') }}"
                                            alt="{{ config('app.name') }}">
                                    </figure>
                                </a>
                            </div>
                            <!-- Blog Featured Image End -->

                            <!-- Blog Item Body Start -->
                            <div class="blog-item-body">
                                <!-- Blog Item Content Start -->
                                <div class="blog-item-content">
                                    <h2><a href="javascript:void(0)">The Power of Mindset Transforming Your Life &
                                            Business</a></h2>
                                    <p>A positive mindset fuels growth, success, and resilience in life and business.
                                    </p>
                                </div>
                                <!-- Blog Item Content End -->

                                <!-- Blog Item Button Start -->
                                <div class="blog-item-btn">
                                    <a href="javascript:void(0)" class="btn-default">read more</a>
                                </div>
                                <!-- Blog Item Button End -->
                            </div>
                            <!-- Blog Item Body End -->
                        </div>
                        <!-- Blog Item End -->
                    </div>
                    <!-- Blog Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Blog Section End -->

@endsection
