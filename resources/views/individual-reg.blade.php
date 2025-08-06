@extends('layouts.landing')

@section('title', 'Register | ' . $_ENV['APP_NAME'])

@section('content')

<main class="main">

    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">National</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home.index') }}">Home</a></li>
                    <li>Registration</li>
                    <li class="current">Individual Registration</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="section container py-5">
        <div class="row">
            <div class="col-md-8 m-auto">
                @include('includables.notifications')
                <div class="container">
                    <h2 class="text-center">Fill in your details below</h2>
                    <form action="{{route('handleRegistration')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input name="state" value="{{ $state }}" type="hidden">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="lga" class="form-label">LGA</label>
                            <input type="text" class="form-control" id="lga" name="lga" required>
                        </div>

                        <div class="mb-3">
                            <label for="ward" class="form-label">Ward</label>
                            <input type="text" class="form-control" id="ward" name="ward" required>
                        </div>

                        <div class="mb-3">
                            <label for="tel" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="tel" name="tel" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Current Location</label>
                            <input type="text" class="form-control" id="location" name="location" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>

                        <div class="mb-3">
                            <label for="voter_card" class="form-label">Upload Voter's Card</label>
                            <input type="file" class="form-control" id="voter_card" name="voter_card" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="cpassword" name="password_confirmation" required>
                        </div>

                        <div class="mb-3">
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
