@extends('layouts.landing')

@section('title', 'Blog | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Blog</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{route('home.index')}}">Home</a></li>
                        <li class="current">Blog</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <div class="container">
            <div class="row">

                <div class="col-lg-8">

                    <!-- Blog Posts Section -->
                    <section id="blog-posts" class="blog-posts section">

                        <div class="container">

                            <div class="row gy-4">

                                <div class="col-lg-12">
                                    <article>

                                        <div class="post-img">
                                            <img src="assets/img/blog/presidentbola.jpg" alt="" class="img-fluid">
                                        </div>

                                        <h2 class="title">
                                            <a href="blog-details.html">Tinubu Appoints Five New Chief Medical Directors for Federal Hospitals</a>
                                        </h2>

                                        <div class="meta-top">
                                            <ul>
                                                <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a
                                                        href="blog-details.html">Admin</a></li>
                                                <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a
                                                        href="blog-details.html"><time datetime="2022-01-01">march ,
                                                            2022</time></a></li>
                                                <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a
                                                        href="blog-details.html">12 Comments</a></li>
                                            </ul>
                                        </div>

                                        <div class="content">
                                            <p>
                                            President Bola Tinubu has appointed five new Chief Medical Directors (CMDs) for federal government-owned
                                             hospitals in Akure, Azare, Lafiya, Maiduguri, and Kafanchan.
                                            </p>

                                            <p>
                                            He also reappointed the CMD of Federal Teaching Hospital,
                                              Gombe for a final four-year tenure .Presidential spokesperson, Bayo Onanuga, in a statement issued yesterday listed 
                                              the new and reappointed Chief Medical Directors to include: Prof. Olusegun Sylvester Ojo is the new Chief Medical 
                                              Director of the Federal Teaching Hospital, Akure, Ondo State. A seasoned medical professional, Prof. Ojo previously 
                                             served as the pioneer Chief Medical Director of the Ondo State Specialist Hospital.
                                            </p>

                                            <p>
                                           Prof. Yusuf Mohammed Abdullahi has 
                                             been reappointed as the Chief Medical Director of the Federal Teaching Hospital, Gombe, following an outstanding performance 
                                             during his first term. His reappointment underscores his exceptional leadership and contributions to the hospital’s growth. 
                                             His second and final term as CMD commenced on September 5, 2024.
                                            </p>

                                            <!-- <div class="read-more">
                                                <a href="blog-details.html">Read More</a>
                                            </div> -->
                                        </div>

                                    </article>
                                </div><!-- End post list item -->

                            </div><!-- End blog posts list -->

                        </div>

                    </section><!-- /Blog Posts Section -->

                    <!-- Blog Pagination Section -->
                    <section id="blog-pagination" class="blog-pagination section">

                        <div class="container">
                            <div class="d-flex justify-content-center">
                                {{ $posts->links() }}
                            </div>
                        </div>

                    </section><!-- /Blog Pagination Section -->

                </div>

                @include('includables.blog-sidebar')

            </div>
        </div>

    </main>

@endsection
