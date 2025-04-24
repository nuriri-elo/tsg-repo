@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">National</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">National</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="section container py-5">

            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <a href="{{ route('state.register', ['state' => 'National']) }}?type=state&designation=National Exco" class="text-decoration-none">
                    <div class="card shadow-sm text-center p-3">
                        <h5 class="card-title">National Exco</h5>
                    </div>
                </a>
            </div>

            <div class="row">
                @foreach ($states as $state)
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-3 mt-2">
                        <a href="{{ route('state.register', ['state' => $state]) }}?type=state"
                            class="text-decoration-none">
                            <div class="card shadow-sm text-center p-3">
                                <h5 class="card-title">{{ $state }}</h5>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

@endsection
