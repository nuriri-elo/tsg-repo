@extends('layouts.auth')

@section('title', 'Set New Password | '.$_ENV['APP_NAME'])

@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Set New Password') }}</div>

                <div class="card-body">
                    <div class="card">
                        <div class="card-body">
                            @if(Session::has('success'))
                                <div class="alert alert-success m-2" role="alert">
                                    {{ Session::get('success') }}
                                </div>
                            @endif
                            <form action="{{route('newPassword')}}" method="post">
                                @csrf
                                <input type="hidden" name="email" value="{{$email}}" class="form-control">
                                <input type="hidden" name="otp" value="{{$otp}}" class="form-control">

                                <div class="row text-center">
                                    <a href="/" class="logo d-flex align-items-center">
                                        <img src="{{asset('assets/img/tsg-logo.png')}}" class="img-fluid m-auto" style="height: 70px" alt="logo">
                                    </a>
                                </div>
                                <h4 class="text-primary my-4 text-center">Set New Password</h4>
                                <p class="mb-4 text-center">Use 8 or more characters with a mix of letters, numbers & symbols.</p>
                                <div class="form-group mt-2">
                                    <label>New Password</label>
                                    <input type="password" name="password" class="form-control" id="password" autocomplete="off" required>
                                </div>
                                <div class="form-group mt-2">
                                    <label>Confirm Password</label>
                                    <input type="password" name="cpassword" class="form-control" id="password" autocomplete="off" required>
                                </div>
                                <button type="submit" class="btn btn-success btn-lg btn-block font-18 mt-2">Change Password</button>
                            </form>
                            @if(Session::has('error'))
                                <div class="alert alert-danger m-2" role="alert">
                                    {{ Session::get('error') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
