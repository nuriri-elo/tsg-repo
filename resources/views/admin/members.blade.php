@extends('layouts.dashboard')

@section('title', 'Admin | '.$_ENV['APP_NAME'])

@section('content')

    <!-- Start Breadcrumbbar -->
    <div class="breadcrumbbar">
        <div class="row align-items-center">
            <div class="col-md-8 col-lg-8">
                <div class="breadcrumb-list">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('admin.home')}}">Admin</a></li>
                        <li class="breadcrumb-item">Members</li>
                        <li class="breadcrumb-item active" aria-current="page">Manage {{$sub_title ? $sub_title : 'Admins'}}</li>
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
            <div class="col-lg-12">
                <div class="card m-b-30">
                    <div class="card-header">
                        <h5 class="card-title p-3">{{$sub_title ? $sub_title : 'Admins'}}</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined On</th>
                                    <th>Info</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if($users)
                                        @foreach($users as $key => $user)
                                        @php
                                            $status = $user->isBlocked;
                                            if($status < 1){
                                                $stmt = "Approved";
                                            }else{
                                                $stmt = "Disapproved";
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{($key + 1)}}</td>
                                            <td>{{$user->name}}</td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->phone}}</td>
                                            <td>
                                                {{ucfirst($user->role)}}
                                            </td>
                                            <td>{{$stmt}}</td>
                                            <td>{{$user->created_at}}</td>
                                            <td><a href="javascript:void(0)"><btn class="btn btn-info" data-toggle="modal" data-target=".profile-modal" onclick="viewProfile({{$user->id}})"><i class="fa fa-eye"></i></btn></a></td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End col -->
            <!-- Start col -->
            <div class="col-lg-12">
                <div class="card m-b-30">
                    @if($users)
                    {{$users->links('pagination::bootstrap-5')}}
                    @endif
                </div>
            </div>
            <!-- End col -->
        </div>
        <!-- End row -->

    </div>
    <!-- End Contentbar -->

    <div class="modal fade profile-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Member Profile</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row" id="profile-screen"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        function viewProfile(id)
        {
            var url = '/dashboard/member-profile/' + id;
            $.get(url, function(response, status){
                $("#profile-screen").html(response);
            });
        }

        function makeAdmin(id)
        {
            var url = '/dashboard/make-admin/' + id;
            if(confirm("Are you sure you want to make this user a Super Admin?")){
                $.get(url, function(response, status){
                    response = JSON.parse(response);
                    if(response.status == 'success'){
                        Swal.fire('info', response.message, 'success');
                    }else{
                        Swal.fire('error', response.message, 'error');
                    }
                });
            }
        }

        function unblock(id)
        {
            var url = '/dashboard/approve-member/' + id;
            if(confirm("Are you sure you want to approve this account?")){
                $.get(url, function(response, status){
                    response = JSON.parse(response);
                    if(response.status == 'success'){
                        Swal.fire('info', response.message, 'success');
                    }else{
                        Swal.fire('error', response.message, 'error');
                    }
                });
            }
        }

        function block(id)
        {
            var url = '/dashboard/disapprove-member/' + id;
            if(confirm("Are you sure you want to disapprove this account?")){
                $.get(url, function(response, status){
                    response = JSON.parse(response);
                    if(response.status == 'success'){
                        Swal.fire('info', response.message, 'success');
                    }else{
                        Swal.fire('error', response.message, 'error');
                    }
                });
            }
        }
    </script>
@endpush
