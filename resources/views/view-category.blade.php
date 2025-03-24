@extends('layouts.landing')

@section('title', $category->title.' | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Category</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">{{$category->title}}</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <section class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h4>Posts in {{$category->title}} Category:</h4>
                        <div class="row">

                            <div class="col-lg-8">

                                <!-- Blog Posts Section -->
                                <section id="blog-posts" class="blog-posts section">

                                    <div class="container">

                                        <div class="row gy-4">
                                            @if($posts)
                                                @foreach($posts as $post)
                                                <div class="col-lg-12">
                                                    <article>

                                                        <div class="post-img">
                                                            <img src="{{asset('storage/images/'.$post->thumbnail)}}" alt="" class="img-fluid">
                                                        </div>

                                                        <h2 class="title">
                                                            <a href="/b/{{ $post->link }}">{{$post->title}}</a>
                                                        </h2>

                                                        <div class="meta-top">
                                                            <ul>
                                                                <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a
                                                                        href="#">{{$post->user->name}}</a></li>
                                                                <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a
                                                                        href="#"><time datetime="2022-01-01">{{$post->created_at}}</time></a></li>
                                                                <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a
                                                                        href="#">0 Comments</a></li>
                                                            </ul>
                                                        </div>

                                                        <div class="content">
                                                            {{ substr($post->excerpt, 0, 255) }}...
                                                            <div class="read-more">
                                                                <a href="/b/{{ $post->link }}">Read More</a>
                                                            </div>
                                                        </div>

                                                    </article>
                                                </div>
                                                <!-- End post list item -->
                                                @endforeach
                                            @endif
                                        </div>
                                        <!-- End blog posts list -->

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
                </div>
            </div>
        </section>
    </main>

@endsection
