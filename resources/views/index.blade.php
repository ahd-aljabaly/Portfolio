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
                <img src="{{ $settings['image'] }}" alt="" class="img-fluid rounded-circle"
                    style="width: 200px; height: 200px; object-fit: cover;">
                @else{{ getSettings('image') ?? config('app.name') }}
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
                <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i>Home</a></li>
                <li><a href="#about"><i class="bi bi-person navicon"></i> About</a></li>
                <li><a href="#resume"><i class="bi bi-file-earmark-text navicon"></i> Resume</a></li>
                <li><a href="#portfolio"><i class="bi bi-images navicon"></i> Portfolio</a></li>
                <li><a href="#services"><i class="bi bi-hdd-stack navicon"></i> Services</a></li>
                <li><a href="#contact"><i class="bi bi-envelope navicon"></i> Contact</a></li>
            </ul>
        </nav>

    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background">

            @if ($settings['image'])
                <img src="{{ $settings['image'] }}" alt="Hero Image" data-aos="fade-in"
                    style="width: 100%; height: 100vh; object-fit: cover;">
            @endif

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                @if ($settings['name'])
                    <h2>{{ $settings['name'] }}</h2>
                @endif
                <p>I'm <span class="typed"
                        data-typed-items="Designer, Developer, Freelancer, Photographer">Designer</span><span
                        class="typed-cursor typed-cursor--blink" aria-hidden="true"></span><span
                        class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
            </div>

        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>{{ $about->title }}</h2>
                <p>{!! $about->description !!}</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 justify-content-center">
                    <div class="col-lg-4">
                        <img src="{{ $about->image }}" class="img-fluid" alt="">
                    </div>
                    <div class="col-lg-8 content">
                        <h2>{{ $about->job_title }}</h2>
                        <p class="fst-italic py-3">
                            {{ $about->short_description }}
                        </p>
                        <div class="row">
                            <div class="col-lg-6">
                                <ul>
                                    <li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong>
                                        <span>{{ $about->birthday }}</span></li>
                                    <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong>
                                        <span>{{ $about->website }}</span></li>
                                    <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong>
                                        <span>{{ $about->phone }}</span></li>
                                    <li><i class="bi bi-chevron-right"></i> <strong>City:</strong>
                                        <span>{{ $about->city }}</span></li>
                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul>
                                    <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong>
                                        <span>{{ $about->age }}</span></li>
                                    <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong>
                                        <span>{{ $about->degree }}</span></li>
                                    <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong>
                                        <span>{{ $about->email }}</span></li>
                                    <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong>
                                        <span>{{ $about->freelance }}</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /About Section -->



        <!-- Skills Section -->
        <section id="skills" class="skills section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Skills</h2>
            </div><!-- End Section Title -->

            @php
                $half = ceil(count($skills) / 2); // نصف المهارات تقريبًا
                $skillsLeft = $skills->take($half);
                $skillsRight = $skills->slice($half);
            @endphp

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row skills-content skills-animation">

                    <div class="col-lg-6">
                        @foreach ($skillsLeft as $skill)
                            <div class="progress">
                                <span class="skill">
                                    <span>{{ $skill->name }}</span> <i
                                        class="val">{{ $skill->percentage }}%</i></span>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar" role="progressbar"
                                        aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0"
                                        aria-valuemax="100" style="width: {{ $skill->percentage }}%;"></div>
                                </div>
                            </div><!-- End Skills Item -->
                        @endforeach
                    </div>


                    <div class="col-lg-6">
                        @foreach ($skillsRight as $skill)
                            <div class="progress">
                                <span class="skill">
                                    <span>{{ $skill->name }}</span> <i
                                        class="val">{{ $skill->percentage }}%</i></span>
                                <div class="progress-bar-wrap">
                                    <div class="progress-bar" role="progressbar"
                                        aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0"
                                        aria-valuemax="100" style="width: {{ $skill->percentage }}%;"></div>
                                </div>
                            </div><!-- End Skills Item -->
                        @endforeach
                    </div>

                </div>

            </div>

        </section><!-- /Skills Section -->

        <section id="resume" class="resume section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Resume</h2>
            </div>
            <!-- End Section Title --> @php
                $half = ceil(count($resumes) / 2); // نصف المهارات تقريبًا
                $resumesLeft = $resumes->take($half);
                $resumesRight = $resumes->slice($half);
            @endphp
            <div class="container">
                <div class="row">

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        @foreach ($resumesLeft as $resume)
                            <h3 class="resume-title">{{ ucfirst($resume->type) }}</h3>

                            <div class="resume-item">
                                <h4>{{ $resume->title }}</h4>
                                <h5>{{ $resume->start_year }} - {{ $resume->end_year }}</h5>
                                <p><em>{{ $resume->place }}</em></p>

                                @if ($resume->description)
                                    <p>{!! $resume->description !!}</p>
                                @endif

                                @if ($resume->details)
                                    <ul>
                                        @foreach ($resume->details as $detail)
                                            <li>{{ $detail }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if ($resume->extra_info)
                                    <ul>
                                        @foreach ($resume->extra_info as $key => $value)
                                            <li><strong>{{ $key }}:</strong> {{ $value }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                            </div><!-- End Resume Item -->
                        @endforeach
                    </div>

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        @foreach ($resumesRight as $resume)
                            <h3 class="resume-title">{{ ucfirst($resume->type) }}</h3>

                            <div class="resume-item">
                                <h4>{{ $resume->title }}</h4>
                                <h5>{{ $resume->start_year }} - {{ $resume->end_year }}</h5>
                                <p><em>{{ $resume->place }}</em></p>

                                @if ($resume->description)
                                    <p>{!! $resume->description !!}</p>
                                @endif

                                @if ($resume->details)
                                    <ul>
                                        @foreach ($resume->details as $detail)
                                            <li>{{ $detail }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if ($resume->extra_info)
                                    <ul>
                                        @foreach ($resume->extra_info as $key => $value)
                                            <li><strong>{{ $key }}:</strong> {{ $value }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                            </div><!-- End Resume Item -->
                        @endforeach
                    </div>

                </div>
            </div>

        </section>


        <!-- Portfolio Section -->
        <section id="portfolio" class="portfolio section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Portfolio</h2>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="isotope-layout" data-default-filter="*" data-layout="masonry"
                    data-sort="original-order">

                    <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                        @foreach ($projects as $project)
                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                <div class="portfolio-content h-100">

                                    <!-- صورة المشروع الرئيسية -->
                                    <img src="{{ asset('uploads/' . $project->main_image) }}" class="img-fluid"
                                        alt="{{ $project->title }}">

                                    <div class="portfolio-info">
                                        <h4>{{ $project->title }}</h4>
                                        <p>{{ Str::limit($project->description, 50) }}</p>

                                        <!-- Lightbox لعرض الصور عند الضغط -->
                                        <a href="{{ asset('uploads/' . $project->main_image) }}"
                                            title="{{ $project->title }}"
                                            data-gallery="portfolio-gallery-{{ $project->id }}"
                                            class="glightbox preview-link"></a>

                                        <a href="{{ route('project.details', $project->slug) }}" title="More Details"
                                            class="details-link">
                                            <i class="bi bi-link-45deg"></i> <!-- أيقونة قابلة للنقر -->
                                        </a>

                                    </div>
                                </div>
                            </div><!-- End Portfolio Item -->
                        @endforeach

                    </div><!-- End Portfolio Container -->

                </div>

            </div>

        </section><!-- /Portfolio Section -->


        <!-- Services Section -->
        <section id="services" class="services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Services</h2>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row gy-4">
                    @foreach ($services as $service)
                        <div class="col-lg-4 col-md-6 service-item d-flex align-items-start" data-aos="fade-up"
                            data-aos-delay="100">

                            <!-- Icon Circle -->
                            <div class="icon flex-shrink-0 d-flex align-items-center justify-content-center"
                                style="width:60px; height:60px; border-radius:50%; background:#f1f1f1; overflow:hidden;">
                                <img src="{{ asset('uploads/' . $service->icon) }}" alt="{{ $service->title }}"
                                    style="width:100%; height:100%; object-fit:cover;">
                            </div>

                            <!-- Service Content -->
                            <div class="ms-3">
                                <h4 class="title">
                                    {{ $service->title }}
                                </h4>
                                <p class="description">{!! $service->description !!}</p>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>

        </section><!-- /Services Section -->


        <!-- Testimonials Section -->
        <section id="testimonials" class="testimonials section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Testimonials</h2>
                <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="swiper init-swiper">
                    <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 1
                }
              }
            }
          </script>
                    <div class="swiper-wrapper">
                        @foreach ($testimonials as $testimonial)
                            <div class="swiper-slide">
                                <div class="testimonial-item d-flex flex-column justify-content-between text-center"
                                    style="min-height:350px;">

                                    <!-- النص مع أيقونات الاقتباس -->
                                    <span>{!! $testimonial->content !!}</span>

                                    <!-- صورة الشخص مع إطار دائري -->
                                    <div
                                        style="width:90px; height:90px; border:4px solid #0d6efd; border-radius:50%; overflow:hidden; margin:0 auto 15px;">
                                        <img src="{{ asset('uploads/' . $testimonial->image) }}"
                                            alt="{{ $testimonial->name }}"
                                            style="width:100%; height:100%; object-fit:cover;">
                                    </div>

                                    <!-- الاسم والوظيفة -->
                                    <div>
                                        <h3>{{ $testimonial->name }}</h3>
                                        <h4 class="text-muted">{{ $testimonial->position }}</h4>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>



                    <div class="swiper-pagination"></div>
                </div>

            </div>

        </section><!-- /Testimonials Section -->

        <!-- Contact Section -->
        <section id="contact" class="contact section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
                <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 justify-content-center">

                    <!-- Contact Form -->
                    <div class="col-lg-7">
                        <form action="{{ route('website.index') }}" method="post"
                            class="contact-form shadow-sm p-4 rounded bg-white">
                            @csrf
                            <div class="row gy-3">

                                <div class="col-md-6">
                                    <x-input name="name" label="Name" placeholder="Enter Your Name"
                                        class="form-control" />
                                </div>

                                <div class="col-md-6">
                                    <x-input name="email" type="email" label="Email"
                                        placeholder="Enter Your Email" class="form-control" />
                                </div>

                                <div class="col-12">
                                    <x-textarea name="message" label="Message" placeholder="Enter Your Message"
                                        class="form-control" />
                                </div>

                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div><!-- End Contact Form -->

                </div>

            </div>

        </section><!-- /Contact Section -->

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
