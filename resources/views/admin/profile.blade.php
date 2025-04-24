@extends('layouts.dashboard')

@section('title', 'Admin | '.$_ENV['APP_NAME'])

@section('content')

    <!-- Start Breadcrumbbar -->
    <div class="breadcrumbbar">
        <div class="row align-items-center">
            <div class="col-md-8 col-lg-8">
                <div class="breadcrumb-list">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('admin.home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbbar -->
    @include('includables.notifications')
    <!-- Start Contentbar -->
    <div class="contentbar">

        <!-- Start row -->
        <div class="row">
            <!-- Start col -->
            <div class="col-lg-7">
                <div class="card m-b-30">
                    <div class="card-header">
                        <h5 class="card-title">My Profile</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{route('admin.updateProfile')}}">
                            @csrf
                            <input type="hidden" name="user_id" value="{{auth()->user()->id}}">
                            <div class="col-md-12">
                                <div class="form-group mb-2">
                                    <label>Name:</label>
                                    <input type="text" name="name" value="{{auth()->user()->name}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Email:</label>
                                    <input type="text" readonly name="email" value="{{auth()->user()->email}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Phone:</label>
                                    <input type="text" name="phone" value="{{auth()->user()->phone}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Role:</label>
                                    <input type="text" readonly name="role" value="{{auth()->user()->role}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>State:</label>
                                    <input type="text" name="state" value="{{$profile ? $profile->state : null}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>LGA:</label>
                                    <input type="text" name="lga" value="{{$profile ? $profile->lga : null}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Ward:</label>
                                    <input type="text" name="ward" value="{{$profile ? $profile->ward : null}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Voter's Card ID:</label>
                                    <input type="text" name="voter_card" value="{{$profile ? $profile->vid : null}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End col -->

        </div>
        <!-- End row -->

    </div>
    <!-- End Contentbar -->

@endsection


