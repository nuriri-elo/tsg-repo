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
                        <li class="breadcrumb-item active" aria-current="page">Team Profile</li>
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
                        <h5 class="card-title p-3">Team Profile</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{route('admin.updateProfile')}}">
                            @csrf
                            <input type="hidden" name="user_id" value="{{$profile->user_id}}">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="org-name" class="form-label">Name of Organization</label>
                                    <input type="text" class="form-control" value="{{$profile->organization}}" id="org-name" name="orgName" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="org-hqtr" class="form-label">Organization HDQTR</label>
                                    <input type="text" class="form-control" value="{{$profile->headquarter}}" id="org-hqtr" name="orgHeadquarter" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="org-address" class="form-label">Address of Organization</label>
                                    <input type="text" class="form-control" value="{{$profile->org_address}}" id="org-address" name="orgAddress" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-2">
                                    <label>Name:</label>
                                    <input type="text" name="name" value="{{$profile->user->name}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Email:</label>
                                    <input type="text" readonly name="email" value="{{$profile->user->email}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Phone:</label>
                                    <input type="text" name="tel" value="{{$profile->user->phone}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Role:</label>
                                    <input type="text" readonly name="role" value="{{$profile->user->role}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>State:</label>
                                    <input type="text" name="state" value="{{$profile->state}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>LGA:</label>
                                    <input type="text" name="lga" value="{{$profile->lga}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label>Ward:</label>
                                    <input type="text" name="ward" value="{{$profile->ward}}" class="form-control">
                                </div>

                                <div class="form-group mb-2">
                                    <label for="voter_card" class="form-label">New Voter's Card (Image only)</label>
                                    <input type="file" class="form-control" id="voter_card" name="voter_card">
                                </div>

                                <div class="form-group mb-2">
                                    <button class="btn btn-primary" type="submit">Make Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End col -->

            <div class="col-lg-5">
                <div class="card m-b-30">
                    <div class="card-header">
                        <h5 class="card-title">Uploaded Voters ID</h5>
                    </div>
                    <div class="card-body">
                        <img src="{{ asset('storage/members_ids/'.$profile->vid) }}" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
        <!-- End row -->

    </div>
    <!-- End Contentbar -->

@endsection


