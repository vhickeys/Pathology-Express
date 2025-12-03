@extends('layouts.client')

@section('title', 'Why Pathology Express Matters')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header bg-section">
        <!-- Page Header Box Start -->
        <div class="page-header-box">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Page Header Content Start -->
                        <div class="page-header-content">
                            <h1 class="wow fadeInUp">Why PE <span>Matters</span></h1>
                        </div>
                        <!-- Page Header Content End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header Box End -->
    </div>
    <!-- Page Header End -->

    <!-- Our Approach Start -->
    <div class="our-approach bg-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-7">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Why Pathology Express Matters</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.25s"> Built for Africa, <span>Ready for the World</span>
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-5">
                    <!-- Section Btn Start -->
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.5s">
                        <a href="https://healthpassport.africa/auth/register?access=enrollees" class="btn-default">Order a
                            Test</a>
                    </div>
                    <!-- Section Btn End -->
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-6">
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
                                            <h3>For Health Pros</h3>
                                            <p>PE streamlines diagnostics, reduces administrative burden, and enhances
                                                clinical decision-making through real-time access to results.</p>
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
                                            <h3>For Patients</h3>
                                            <p>PE offers freedom of choice, faster turnaround times, and a personalized
                                                diagnostic journey that fits their lifestyle and location.</p>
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
                                            <h3>For Labs and Pathology Centres</h3>
                                            <p>PE increases visibility, optimizes capacity utilization, and opens new
                                                revenue streams through shared access and referrals.</p>
                                        </div>
                                    </div>
                                    <!-- Our Value Item End -->
                                </div>
                            </div>
                        </div>
                        <!-- Mission Vision Item End -->

                        <!-- Our Approch Content Footer Start -->
                        <div class="our-approach-content-footer wow fadeInUp" data-wow-delay="0.8s">
                            <a href="https://healthpassport.africa/auth/register?access=enrollees" class="btn-default">Test
                                Ordering Made Easy. <u>Order a Test Now!</u> </a>
                        </div>
                        <!-- Our Approch Content Footer End -->
                    </div>
                    <!-- Our Approach Content End -->
                </div>

                <div class="col-lg-6">
                    <!-- Our Approach Image Start -->
                    <div class="our-approach-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('client/images/our-approach-img.jpg') }}" alt="{{ config('app.name') }}">
                        </figure>
                    </div>
                    <!-- Our Approach Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Approach End -->


    <!-- Our FAQs Section Start -->
    <div class="our-faqs">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                <!-- Our FAQs Content Start -->
                <div class="our-faqs-content">
                    <!-- FAQs CTA Box Start -->
                    <div class="faqs-cta-box wow fadeInUp" data-wow-delay="0.5s">
                        <!-- Company Client Images Start -->
                        <div class="company-client-images">
                            <div class="client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/satisfy-client-img-1.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/satisfy-client-img-2.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/satisfy-client-img-3.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/satisfy-client-img-4.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                            <div class="client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('client/images/satisfy-client-img-5.jpg') }}"
                                        alt="{{ config('app.name') }}">
                                </figure>
                            </div>
                        </div>
                        <!-- Company Client Images End -->

                        <div class="faqs-cta-content">
                            <h3>Join the movement that’s reshaping diagnostics in Africa</h3>
                            <p>one test, one patient, one provider at a time.</p>
                            <a href="" class="btn-phone"><i class="fa-solid fa-phone-volume"></i>+234 (0)81 0504
                                3535</a>
                        </div>
                    </div>
                    <!-- FAQs CTA Box End -->
                </div>
                <!-- Our FAQs Content End -->
            </div>

        </div>
    </div>
    </div>
    <!-- Our FAQs Section End -->

@endsection
