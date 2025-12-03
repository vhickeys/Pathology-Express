<!-- Preloader Start -->
<div class="preloader">
    <div class="loading-container">
        <div class="loading"></div>
        <div id="loading-icon"><img src="{{ asset('client/images/pathology-express-logo.png') }}"
                alt="{{ config('app.name') }}">
        </div>
    </div>
</div>
<!-- Preloader End -->

<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <!-- Logo Start -->
                <a class="navbar-brand" href="{{ route('homepage') }}l">
                    <img src="{{ asset('client/images/pathology-express-logo.png') }}" width="50" alt="{{ config('app.name') }}">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link {{ Route::is('homepage') ? 'active' : '' }}"
                                    href="{{ route('homepage') }}">Home</a></li>

                            <li class="nav-item submenu"><a
                                    class="nav-link {{ Route::is('about', 'why.pe') ? 'active' : '' }}"
                                    href="javascript:void(0)">About Us</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link {{ Route::is('about') ? 'active' : '' }}"
                                            href="{{ route('about') }}">About Us</a></li>
                                    <li class="nav-item"><a class="nav-link {{ Route::is('why.pe') ? 'active' : '' }}"
                                            href="{{ route('why.pe') }}">Why Pathology Express</a></li>
                                </ul>
                            </li>

                            <li class="nav-item"><a class="nav-link {{ Route::is('services') ? 'active' : '' }}"
                                    href="{{ route('services') }}">Services</a></li>

                            <li class="nav-item submenu"><a class="nav-link" href="javascript:void(0)">Pathology
                                    Tests</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)">Chemical
                                            pathology tests</a></li>
                                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)">Haematology
                                            Tests</a></li>
                                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)">Microbiology
                                            Tests</a></li>
                                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)">Microbiology
                                            Tests</a></li>
                                </ul>
                            </li>

                            <li class="nav-item"><a class="nav-link {{ Route::is('partners') ? 'active' : '' }}"
                                    href="{{ route('partners') }}">Partners</a></li>

                            <li class="nav-item"><a class="nav-link"
                                    href="https://healthpassport.africa/contact">Contact Us</a></li>
                        </ul>
                    </div>
                    <!-- Header Btn Start -->
                    <div class="header-btn d-inline-flex">
                        <a href="https://healthpassport.africa/auth/register?access=enrollees" class="btn-default">Order
                            a Test</a>
                    </div>
                    <!-- Header Btn End -->
                </div>
                <!-- Main Menu End -->
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->
