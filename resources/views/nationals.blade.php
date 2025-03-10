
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





</main>




@endsection