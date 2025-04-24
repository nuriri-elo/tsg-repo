@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Regions</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">Regions</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="container py-5">

            <h2 class="text-center mb-4">Select Your Region</h2>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <a href="{{ route('state.register', ['state' => 'Region']) }}?type=zone&designation=Regional Exco" class="text-decoration-none">
                    <div class="card shadow-sm text-center p-3">
                        <h5 class="card-title">Regional Exco</h5>
                    </div>
                </a>
            </div>

            <div class="row">
                @foreach ($regions as $state)
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                        <a href="{{ route('state.register', ['state' => $state]) }}?type=zone" class="text-decoration-none">
                            <div class="card shadow-sm text-center p-4">
                                <h5 class="card-title">{{ $state }}</h5>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

@endsection
