@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Federal Government Ministries in Nigeria</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">FG Ministries</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-4">Federal Government Ministries in Nigeria</h2>
                <div class="row">
                    <!-- Ministry Item 1 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Finance</h5>
                            <a href="https://finance.gov.ng/" class="btn btn-info" target="_blank">Visit Website</a>
                        </div>
                    </div>

                    <!-- Ministry Item 2 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Education</h5>
                            <a href="https://education.gov.ng/" class="btn btn-info" target="_blank">Visit Website</a>
                        </div>
                    </div>

                    <!-- Ministry Item 3 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Health</h5>
                            <a href="https://health.gov.ng/" class="btn btn-info" target="_blank">Visit Website</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Works & Housing</h5>
                            <a href="https://worksandhousing.gov.ng/" class="btn btn-info" target="_blank">Visit
                                Website</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Science & Technology</h5>
                            <a href="https://scienceandtech.gov.ng/" class="btn btn-info" target="_blank">Visit
                                Website</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Agriculture</h5>
                            <a href="https://agriculture.gov.ng/" class="btn btn-info" target="_blank">Visit Website</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Interior</h5>
                            <a href="https://interior.gov.ng/" class="btn btn-info" target="_blank">Visit Website</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Information and Culture</h5>
                            <a href="https://fmic.gov.ng/" class="btn btn-info" target="_blank">Visit Website</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="card border-0 shadow-sm text-center p-3">
                            <h5 class="card-title">Ministry of Foriegn Affairs</h5>
                            <a href="https://foreignaffairs.gov.ng/" class="btn btn-info" target="_blank">Visit
                                Website</a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

@endsection
