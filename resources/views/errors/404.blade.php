@extends('layouts.landing')
@section('title', 'Site under maintenance | ' . $_ENV['APP_NAME'])
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1>Page not found</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">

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

    <div class="container copyright text-center mt-4">
        <p>&copy; <strong>HavenCrestHousing.co.uk</strong> | {{ date('Y') }} <span>All Rights Reserved</span></p>
    </div>

    </body>

    </html>
@endsection
