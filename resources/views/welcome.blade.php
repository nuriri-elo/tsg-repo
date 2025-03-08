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
                        <h2>Welcome to Sailor<br></h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat.</p>
                        <a href="#featured-services" class="btn-get-started">Get Started</a>
                    </div>
                </div><!-- End Carousel Item -->

                <div class="carousel-item">
                    <img src="{{ asset('assets/img/hero-carousel/tinubu1.png') }}" alt="">
                    <div class="carousel-container">
                        <h2>At vero eos et accusamus</h2>
                        <p>Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod
                            maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus.
                            Temporibus autem quibusdam et aut officiis debitis aut.</p>
                        <a href="#featured-services" class="btn-get-started">Get Started</a>
                    </div>
                </div><!-- End Carousel Item -->

                <div class="carousel-item">
                    <img src="{{ asset('assets/img/hero-carousel/tsg3.png') }}" alt="">
                    <div class="carousel-container">
                        <h2>Temporibus autem quibusdam</h2>
                        <p>Beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut
                            odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt
                            omnis iste natus error sit voluptatem accusantium.</p>
                        <a href="#featured-services" class="btn-get-started">Get Started</a>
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
                <p>About Us<br></p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
                        <img src="assets/img/tinubu1.png" alt="Support Group" class="img-fluid rounded">
                        <h4 class="p-3 text-center">
                            President Bola Ahmed Adekunle Tinubu
                        </h4>
                    </div>

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <p>A dedicated movement of individuals and groups who believe in the vision and leadership of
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
                <p>News</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="row">
                        @if ($latestPosts)
                            @foreach ($latestPosts as $rec)
                                <!--== Single Blog Post start ==-->
                                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                                    <div class="service-item d-flex position-relative h-100">
                                        <img src="{{ asset('storage/app/public/images/' . $rec->post_thumbnail) }}"
                                            alt="{{ $rec->post_thumbnail }}" class="img-fluid" />
                                        <div>
                                            <h4 class="title"><a href="/b/{{ $rec->post_link }}"
                                                    class="stretched-link">{{ $rec->post_title }}</a></h4>
                                            <p class="description">{{ substr($rec->post_excerpt, 0, 255) }}...</p>
                                            <a href="/b/{{ $rec->post_link }}" class="btn btn-info">Read More</a>
                                        </div>
                                    </div>
                                </div>

                                <!--== Single Blog Post End ==-->
                            @endforeach
                        @endif


                        <div class="col-md-12" data-aos="fade-up" data-aos-delay="600">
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
                        @if ($galleries)
                            @foreach ($galleries as $gallery)
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
                                    <img src="{{ asset('storage/app/public/images/' . $gallery->image->link) }}"
                                        class="img-fluid" alt="{{ $gallery->image->title }}">
                                    <div class="portfolio-info">
                                        <h4>{{ $gallery->image->title }}</h4>
                                        <p>{{ $gallery->image->description }}</p>
                                        <a href="{{ asset('storage/app/public/images/' . $gallery->image->link) }}"
                                            title="App 1" data-gallery="portfolio-gallery-app"
                                            class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
                            @endforeach
                        @endif

                    </div><!-- End Portfolio Container -->

                </div>

            </div>

        </section><!-- /Portfolio Section -->

    </main>
@endsection
