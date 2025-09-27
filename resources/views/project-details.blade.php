<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - iPortfolio Bootstrap Template</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    <!-- =======================================================
  * Template Name: iPortfolio
  * Template URL: https://bootstrapmade.com/iportfolio-bootstrap-portfolio-websites-template/
  * Updated: Jun 29 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>




<body class="index-page">

    <header id="header" class="header dark-background d-flex flex-column">
        <i class="header-toggle d-xl-none bi bi-list"></i>

        @if ($settings['image'])
            <div class="profile-img">
                <img src="{{ asset('uploads/' . $settings['image']) }}" alt="" class="img-fluid rounded-circle"
                    style="width: 200px; height: 200px; object-fit: cover;">
               
            </div>
        @endif

        @if ($settings['name'])
            <a href="{{ url('/') }}" class="logo d-flex align-items-center justify-content-center">
                <h1 class="sitename">{{ $settings['name'] }}</h1>
            </a>
        @endif



        <div class="social-links text-center">
            @if ($settings['twitter'])
                <a href="{{ $settings['twitter'] }}" class="twitter" target="_blank"><i
                        class="bi bi-twitter-x"></i></a>
            @endif
            @if ($settings['facebook'])
                <a href="{{ $settings['facebook'] }}" class="facebook"><i class="bi bi-facebook"></i></a>
            @endif
            @if ($settings['instagram'])
                <a href="{{ $settings['instagram'] }}" class="instagram"><i class="bi bi-instagram"></i></a>
            @endif
            @if ($settings['linkedin'])
                <a href="{{ $settings['linkedin'] }}" class="linkedin"><i class="bi bi-linkedin"></i></a>
            @endif
        </div>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('website.index') }}" class="active"><i class="bi bi-house navicon"></i>Home</a>
                </li>
            </ul>
        </nav>

    </header>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title dark-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Portfolio Details</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Portfolio Details</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Portfolio Details Section -->
        <section id="portfolio-details" class="portfolio-details section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-8">
                        <div class="portfolio-details-slider swiper init-swiper">

                            <script type="application/json" class="swiper-config">
                                    {
                                    "loop": true,
                                    "speed": 600,
                                    "autoplay": {
                                        "delay": 5000
                                    },
                                    "slidesPerView": 1,
                                    "pagination": {
                                        "el": ".swiper-pagination",
                                        "type": "bullets",
                                        "clickable": true
                                    }
                                    }
                                    </script>

                            <div class="swiper-wrapper align-items-center">

                                {{-- صورة المشروع الرئيسية --}}
                                <div class="swiper-slide">
                                    <img src="{{ asset('uploads/' . $project->main_image) }}"
                                        alt="{{ $project->title }}"
                                        style="width:100%; height:400px; object-fit:cover; border-radius:8px;">
                                </div>

                                @foreach ($project->images as $image)
                                    <div class="swiper-slide">
                                        <img src="{{ asset('uploads/' . $image->image) }}" alt="{{ $project->title }}"
                                            style="width:100%; height:400px; object-fit:cover; border-radius:8px;">
                                    </div>
                                @endforeach


                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="portfolio-info" data-aos="fade-up" data-aos-delay="200">
                            <h3>Project information</h3>
                            <ul>
                                <li><strong>Client</strong>: {{ $project->client }}</li>
                                <li><strong>Project date</strong>: {{ $project->project_date }}</li>
                                <li><strong>Project URL</strong>: <a href="{{ $project->project_url }}">{{ $project->project_url }}</a></li>
                            </ul>
                        </div>
                        <div class="portfolio-description" data-aos="fade-up" data-aos-delay="300">
                            <h2>{{ $project->title }}</h2>
                            <p>
                                {!! $project->description !!}
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </section><!-- /Portfolio Details Section -->

    </main>


    <footer id="footer" class="footer position-relative light-background">

        <div class="container">
            <div class="copyright text-center ">
                @if ($settings['copyright'])
                    <p>©Copyright <span>{{ date('Y') }} </span> <strong
                            class="px-1 sitename">{{ $settings['copyright'] }}</strong> <span>All Rights
                            Reserved</span></p>
                @endif
            </div>

        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/typed.js/typed.umd.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
