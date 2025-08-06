@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')
    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background">

            <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

                <div class="carousel-item active">
                    <img src="{{ asset('assets/img/hero-carousel/tsg2.png') }}" alt="">
                    <div class="carousel-container">
                        <h2>Join the Movement<br></h2>
                        <p>Become a member of the Tinubu Support Group and contribute to building a better Nigeria.</p>
                        <!-- <a href="#featured-services" class="btn-get-started">Get Started</a> -->
                    </div>
                </div><!-- End Carousel Item -->

                <div class="carousel-item">
                    <img src="{{ asset('assets/img/hero-carousel/tinubu1.png') }}" alt="">
                    <div class="carousel-container">
                        <h2>Empowering a Better Future Together</h2>
                        <p>Join hands in building a stronger and more prosperous nation. Together, we can drive progress,
                            create opportunities, and shape a future filled with hope and development.</p>
                        <!-- <a href="#featured-services" class="btn-get-started">Get Started</a> -->
                    </div>
                </div><!-- End Carousel Item -->

                <div class="carousel-item">
                    <img src="{{ asset('assets/img/hero-carousel/tsg3.png') }}" alt="">
                    <div class="carousel-container">
                        <h2>Leadership That Inspires Change</h2>
                        <p>Dedicated to good governance, innovation, and national growth. With visionary leadership and
                            collective effort,
                            we can transform lives and communities for the better.</p>
                        <!-- <a href="#featured-services" class="btn-get-started">Get Started</a> -->
                    </div>
                </div><!-- End Carousel Item -->

                <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
                </a>

                <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
                    <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
                </a>

                <ol class="carousel-indicators"></ol>

            </div>

        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>About</h2>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
                        <img src="assets/img/tinubu2.jpg" alt="Support Group" class="img-fluid rounded">
                        <h4 class="p-3 text-center">
                            President Bola Ahmed Tinubu
                        </h4>
                    </div>

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <p>TSG is a dedicated movement of individuals and groups who believe in the vision and leadership of
                            President
                            Bola Ahmed Tinubu. Our mission is to support policies, initiatives, and developmental programs
                            that
                            align with the "Renewed Hope" agenda for a better Nigeria.</p>

                        <p>As a community of progressives, we promote unity, good governance, and active citizen
                            participation
                            in nation-building. Through events, advocacy, and grassroots mobilization, we work towards
                            fostering a
                            stronger, more prosperous Nigeria under President Tinubu's administration.</p>

                        <p>Join us today and be part of the movement!</p>

                        <a href="{{ route('about') }}" class="btn btn-info"><span>Read More</span><i
                                class="bi bi-arrow-right"></i></a>
                    </div>

                </div>

            </div>

        </section><!-- /About Section -->

        <!-- Services Section -->
        <section id="services" class="services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Press Release</h2>
                <p>TSG Blog</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="row">
                        @if ($latestPosts)
                            @foreach ($latestPosts as $rec)
                                <!--== Single Blog Post start ==-->
                                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                                    <div class="service-item d-flex position-relative h-100">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <img src="{{ asset('storage/images/' . $rec->thumbnail) }}"
                                                    alt="{{ $rec->thumbnail }}" class="img-fluid" />
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="title"><a href="/b/{{ $rec->link }}"
                                                        class="stretched-link">{{ $rec->title }}</a></h4>
                                                <p class="description">{{ substr($rec->excerpt, 0, 255) }}...</p>
                                                <a href="/b/{{ $rec->link }}" class="btn btn-info">Read More</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--== Single Blog Post End ==-->
                            @endforeach
                        @endif


                        <div class="col-md-12 mt-4" data-aos="fade-up" data-aos-delay="600">
                            <a href="{{ route('home.blog') }}" class="btn btn-info"><span>Visit Our Blog</span></a>
                        </div>

                    </div>

                </div>

        </section><!-- /Services Section -->

        <!-- Portfolio Section -->
        <section id="portfolio" class="portfolio section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Gallery</h2>
                <p>Our Recent Events</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

                    <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
                        @if ($events)
                            @foreach ($events as $gallery)
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
                                    <a href="/b/{{ $gallery->link }}">
                                        <img src="{{ asset('storage/images/' . $gallery->thumbnail) }}" class="img-fluid"
                                            alt="{{ $gallery->title }}" style="height: 250px; object-fit: cover;">
                                        <h5 class="text-center">{{ $gallery->title }}</h5>
                                    </a>
                                    <div class="portfolio-info">
                                        <h4>{{ $gallery->title }}</h4>
                                        <p>{{ $gallery->description }}</p>
                                        <a href="{{ asset('storage/images/' . $gallery->thumbnail) }}"
                                            title="{{ $gallery->title }}" data-gallery="portfolio-gallery-app"
                                            class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
                            @endforeach
                        @endif

                    </div><!-- End Portfolio Container -->

                </div>

            </div>

        </section><!-- /Portfolio Section -->

        <section class="renewed-hope-section text-white text-center py-5"
            style="background: url('assets/img/renewed.png') no-repeat center center/cover; position: relative;">

            <!-- Dark Overlay -->
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6);">
            </div>

            <div class="container position-relative" style="z-index: 1;">
                <p style="font-size: 35px; font-weight: 500; color: white;">Renewed Hope</p>
                <div class="row">
                    <!-- Column 1 -->
                    <div class="col-md-4">
                        <div class="card bg-transparent border-0">
                            <div class="card-body">
                                <h4>
                                    <p style="font-size: 25px; font-weight: 500; color: white;">Empowering the Youth</p>
                                </h4>
                                <p style="font-size: 18px; font-weight: 500; color: white;">Creating opportunities for
                                    young people through education,
                                    skills development, and employment programs to secure a brighter future.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Column 2 -->
                    <div class="col-md-4">
                        <div class="card bg-transparent border-0">
                            <div class="card-body">
                                <h4>
                                    <p style="font-size: 25px; font-weight: 500; color: white;">Economic Growth</p>
                                </h4>
                                <p style="font-size: 18px; font-weight: 500; color: white;">Strengthening our economy with
                                    sustainable policies that support businesses, entrepreneurship,
                                    and infrastructural development.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Column 3 -->
                    <div class="col-md-4">
                        <div class="card bg-transparent border-0">
                            <div class="card-body">
                                <h4>
                                    <p style="font-size: 25px; font-weight: 500; color: white;">Inclusive Governance</p>
                                </h4>
                                <p style="font-size: 18px; font-weight: 500; color: white;">
                                    Fostering transparency, accountability, and citizen participation to build a government
                                    that truly serves the people.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card bg-transparent border-0 mt-5">
                <div class="card-body">
                    <a href="https://www.tinubusupportgroup.com/uploads/apc_renewed_hope.pdf">
                        <h4>
                            <p style="font-size: 20px; font-weight: 500; color: yellow;">Download / View Renewed Hope PDF
                            </p>
                        </h4>
                    </a>

                </div>
            </div>

        </section>

    </main>
@endsection
