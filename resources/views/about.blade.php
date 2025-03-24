@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">About</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">About</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <section class="container py-5">
            <div class="row align-items-center">
                <!-- Text Column -->
                <div class="col-lg-6 col-md-6 col-12">
                    <h2 class="mb-3">Welcome to Tinubu Support Group (TSG)</h2>
                    <p class="lead">
                        A dedicated movement of individuals and groups who believe in the vision and leadership of President
                        Bola Ahmed Tinubu. Our mission is to support policies, initiatives, and developmental programs that
                        align with the "Renewed Hope" agenda for a better Nigeria.

                        As a community of progressives, we promote unity, good governance, and active citizen participation
                        in
                        nation-building. Through events, advocacy, and grassroots mobilization, we work towards fostering a
                        stronger, more prosperous Nigeria under President Tinubu’s administration.

                        Join us today and be part of the movement!
                    </p>
                    <a href="{{route('individual.register')}}" class="btn btn-primary">Join Us</a>
                </div>

                <!-- Image Column -->
                <div class="col-lg-6 col-md-6 col-12 text-center mt-4 mt-md-0">
                    <img src="assets/img/tinubu2.jpg" alt="Support Group" class="img-fluid rounded">
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container py-5 text-center">
                <div class="row">
                    <!-- Mission Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card mission-card">
                            <div class="card-body">
                                <h3 class="card-title">Our Mission</h3>
                                <p class="card-text">
                                    Our mission at Tinubu Support Group (TSG) is to mobilize individuals, communities, and
                                    organizations to support and uphold the vision of President Bola Ahmed Tinubu’s
                                    administration.
                                    We aim to:

                                    Promote good governance by raising awareness of policies and initiatives that drive national
                                    development.
                                <ul>
                                    <li> <strong>Empower citizens</strong> with information and opportunities to participate in
                                        democratic processes and nation-building.</li>
                                </ul>
                                <ul>
                                    <li> <strong>Mobilize grassroots support</strong> through advocacy, engagement, and
                                        community
                                        development projects.</li>
                                </ul>
                                <ul>
                                    <li> <strong>Encourage political involvement</strong> and leadership among youth, women, and
                                        underrepresented groups.</li>
                                </ul>
                                Through these efforts, we seek to build a stronger, more inclusive Nigeria where every citizen
                                plays
                                a role in shaping the country’s future.

                                </p>

                            </div>
                        </div>
                    </div>

                    <!-- Vision Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card mission-card">
                            <div class="card-body">
                                <h3 class="card-title">Our Vision</h3>
                                <p class="card-text">At Tinubu Support Group (TSG), our vision is to foster a united,
                                    progressive,
                                    and prosperous Nigeria driven by visionary leadership and collective civic engagement. We
                                    believe in a nation
                                    where governance is people-centered, economic opportunities are accessible to all, and
                                    democracy
                                    thrives through
                                    active citizen participation. Our goal is to see Nigeria transformed into a global
                                    powerhouse,
                                    leveraging
                                    President Bola Ahmed Tinubu’s leadership principles of inclusivity, economic growth, and
                                    infrastructural
                                    development to create lasting change for generations to come.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Commitment Card -->
                    <div class="col-md-4 mb-4">
                        <div class="card mission-card">
                            <div class="card-body">
                                <h3 class="card-title">Our Commitment to National Development</h3>
                                <p class="card-text">Beyond political support, Tinubu Support Group is dedicated to real,
                                    impactful
                                    change in Nigeria. We engage in initiatives that:

                                    Encourage youth and women’s participation in governance and decision-making processes.
                                    Support education and entrepreneurship through awareness campaigns, training, and
                                    partnerships.
                                    Promote unity and national cohesion by bridging divides and fostering collaboration among
                                    diverse groups.
                                    Advocate for sustainable development policies that prioritize economic stability, security,
                                    and
                                    social welfare.
                                    By aligning with the government’s Renewed Hope agenda, we strive to leave a legacy of
                                    transformation, innovation, and unwavering patriotism.

                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about section">
            <!-- Section Title -->
            <div class="container section-title mb-3" data-aos="fade-up">
                <h2>TSG Exco</h2>
            </div><!-- End Section Title -->
            <div class="container">
                <div class="row bg-info gy-5 mb-5">
                    <!-- Left Column: Image + Description -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="col-md-12 text-center">
                                    <img src="assets/img/exco/convener.jpeg" class="img-fluid rounded" style="width: 100%;height:300px;object-fit:contain" alt="Main Image">
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="col-md-12 text-center">
                                    <h4 class="text-muted">
                                        Hon James Abiodun Faleke <br>
                                        Convener
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="col-md-12 text-center">
                                    <img src="assets/img/exco/tsgdg.jpeg" class="img-fluid rounded" style="width: 100%;height:300px;object-fit:contain" alt="Main Image">
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="col-md-12 text-center">
                                    <h4 class="mt-3 text-muted">
                                        Dr Umar Tanko Yakasai <br>
                                        Director General
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Grid of 2x2 -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <div class="col-md-12 text-center">
                                    <img src="assets/img/exco/atoyebi.png" class="img-fluid" style="width: 100%;height:300px;object-fit:contain" alt="Grid Image 1">
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="col-md-12 text-center">
                                    <h4 class="text-muted">Bamidele atoyebi</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection
