@extends('layouts.landing')
@section('title', '404 - Page not found | ' . $_ENV['APP_NAME'])
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Page Not Found</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">404</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <section class="container py-5">

            <!-- Section Title -->
            <div class="container section-title">
                <h2>404</h2>
                <p>The page you are looking for does not exist or it has been moved or renamed.</p>
            </div>
            <!-- End Section Title -->
            <div class="container text-center">
                {{-- <img src="https://www.freeiconspng.com/uploads/maintenance-icon-32.jpg" width="350" alt="Vector Icon Maintenance"/> --}}
            </div>

        </section>
        <!-- /Starter Section Section -->

    </main>
@endsection
