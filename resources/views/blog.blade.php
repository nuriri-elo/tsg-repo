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
                                            <img src="assets/img/blog/blog-1.jpg" alt="" class="img-fluid">
                                        </div>

                                        <h2 class="title">
                                            <a href="blog-details.html">Dolorum optio tempore voluptas dignissimos cumque
                                                fuga qui quibusdam quia</a>
                                        </h2>

                                        <div class="meta-top">
                                            <ul>
                                                <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a
                                                        href="blog-details.html">John Doe</a></li>
                                                <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a
                                                        href="blog-details.html"><time datetime="2022-01-01">Jan 1,
                                                            2022</time></a></li>
                                                <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a
                                                        href="blog-details.html">12 Comments</a></li>
                                            </ul>
                                        </div>

                                        <div class="content">
                                            <p>
                                                Similique neque nam consequuntur ad non maxime aliquam quas. Quibusdam animi
                                                praesentium. Aliquam et laboriosam eius aut nostrum quidem aliquid dicta.
                                                Et eveniet enim. Qui velit est ea dolorem doloremque deleniti aperiam unde
                                                soluta. Est cum et quod quos aut ut et sit sunt. Voluptate porro consequatur
                                                assumenda perferendis dolore.
                                            </p>

                                            <div class="read-more">
                                                <a href="blog-details.html">Read More</a>
                                            </div>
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
