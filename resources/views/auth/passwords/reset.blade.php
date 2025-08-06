@extends('layouts.auth')

@section('title', 'Reset Password | ' . $_ENV['APP_NAME'])

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 mt-4">
                <div class="card">
                    <div class="card-header">{{ __('Reset Password') }}</div>

                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-6 m-auto text-center">
                                <a href="{{route('home.index')}}">
                                    <img src="assets/img/tsg-logo.png" alt="logo" class="img-fluid m-auto" style="height: 70px">
                                </a>
                            </div>
                        </div>
                        @if (Session::has('success'))
                            <div class="alert alert-success m-2" role="alert">
                                {{ Session::get('success') }}
                            </div>
                        @endif
                        <form action="" method="post">
                            @csrf
                            <p class="mb-4 text-center mt-2">Enter the OTP that was sent to your email</p>
                            <div class="form-group mb-3">
                                <label class="form-label">Six-digit OTP</label>
                                <input type="number" name="otp" class="form-control" id="otp">
                            </div>
                            <button type="submit" class="btn btn-sm btn-success btn-lg btn-block font-18">Proceed</button>
                        </form>
                        @if (Session::has('error'))
                            <div class="alert alert-danger m-2" role="alert">
                                {{ Session::get('error') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
