@extends('layouts.client')

@section('title', 'Our Service Categories')

@section('content')

    <!-- Page Header Start -->
    <div class="page-header bg-section" style="background: url('{{ asset('client/images/services.jpg') }}')">
        <!-- Page Header Box Start -->
        <div class="page-header-box">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Page Header Content Start -->
                        <div class="page-header-content">
                            <h1 class="wow fadeInUp">Our Service <span>Categories</span></h1>
                            <p class="wow fadeInUp lead text-white">Providers can register under the categories below</p>
                        </div>
                        <!-- Page Header Content End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header Box End -->
    </div>
    <!-- Page Header End -->

    <!-- Page Services Start -->
    <div class="page-services">
        <div class="container">
            <div class="row">

                <!-- 1. Sample Collection Services -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp">
                        <div class="icon-box">
                            <img src="images/icon-services-1.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Sample Collection Services</h3>
                            <p>
                                Phlebotomy, mobile/home sample collection, packaging, cold-chain handling, and
                                compliant biosafety logistics.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 2. Test Processing & Analysis -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="icon-box">
                            <img src="images/icon-services-2.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Test Processing & Analysis</h3>
                            <p>
                                Clinical chemistry, hematology, microbiology, histopathology, molecular
                                diagnostics, immunology, and serology testing.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 3. Test Reporting & Interpretation -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="icon-box">
                            <img src="images/icon-services-3.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Test Reporting & Interpretation</h3>
                            <p>
                                Expert diagnostic interpretation, second opinions, subspecialty review, and
                                digital/telepathology reporting solutions.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 4. Specialist Consultation -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                        <div class="icon-box">
                            <img src="images/icon-services-4.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Specialist Consultation</h3>
                            <p>
                                Clinical correlation, virtual or in-person consultations, and multidisciplinary
                                diagnostic review boards.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 5. Facility-Based Diagnostic Access -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="0.8s">
                        <div class="icon-box">
                            <img src="images/icon-services-5.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Facility-Based Diagnostic Access</h3>
                            <p>
                                Walk-in centers, sample drop-off/pick-up points, and partner hubs for test
                                routing and diagnostic access.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 6. Logistics & Courier Services -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="1s">
                        <div class="icon-box">
                            <img src="images/icon-services-6.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Logistics & Courier Services</h3>
                            <p>
                                Medical courier transport, sample routing, last-mile delivery for kits or reports,
                                and secure chain-of-custody tracking.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 7. Data & Analytics Services -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="1.2s">
                        <div class="icon-box">
                            <img src="images/icon-services-7.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Data & Analytics Services</h3>
                            <p>
                                Diagnostic data aggregation, performance dashboards, and public health
                                reporting/analytics for informed decision-making.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 8. Genomics & Precision Medicine -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="1.4s">
                        <div class="icon-box">
                            <img src="images/icon-services-8.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Genomics & Precision Medicine</h3>
                            <p>
                                Genetic testing, pharmacogenomics, cancer genomics, and rare disease diagnostics
                                for precision-guided care.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

                <!-- 9. Billing & Claims Integration -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="1.6s">
                        <div class="icon-box">
                            <img src="images/icon-services-9.svg" alt="">
                        </div>
                        <div class="service-item-content">
                            <h3>Billing & Claims Integration</h3>
                            <p>
                                Diagnostic billing systems, insurance claims processing, and seamless integration
                                with HMOs and NHIS platforms.
                            </p>
                        </div>
                        <div class="service-btn">
                            <a href="https://healthpassport.africa/healthcare-providers" class="readmore-btn">learn more</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Page Services End -->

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
                            <h2 class="wow fadeInUp" data-wow-delay="0.25s">
                                Join Our Trusted Network of Diagnostic <span>Service Providers</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.5s">
                                Register your facility or expertise across sample collection, testing, analytics, logistics,
                                genomics,
                                and more. Connect with thousands of users and healthcare partners seeking reliable
                                diagnostic services.
                            </p>
                        </div>

                        <!-- Section Title End -->

                        <!-- Company Growth Button Start -->
                        <div class="company-growth-btn wow fadeInUp" data-wow-delay="0.75s">
                            <a href="https://healthpassport.africa/auth/register?access=healthcare-providers" class="btn-default">Become a Provider</a>
                        </div>
                        <!-- Company Growth Button End -->
                    </div>
                    <!-- Company Growth Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Who we are Section End -->


@endsection
