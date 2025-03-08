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
                    <li class="breadcrumb-item">Settings</li>
                    <li class="breadcrumb-item active" aria-current="page">Site Settings</li>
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
        <div class="col-lg-8 col-md-12 m-auto">
            <div class="card mb-30">
                <div class="card-header">
                    <p>Last Modified: {{$data->updated_at ?? null}}</p>
                </div>
                <div class="card-body">
                    <form method="post" action="{{route('admin.saveSettings')}}" enctype="multipart/form-data">
                    <div class="row">
                        @csrf
                        <input type="hidden" name="id" value="{{$data->id ?? 0}}">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Site Title</label>
                                <input type="text" name="title" value="{{$data->title ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Site Description</label>
                                <textarea name="description" class="form-control">{{$data->description ?? null}}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Site Keywords</label>
                                <input type="text" name="keywords" value="{{$data->keywords ?? null}}" placeholder="enter keywords separated by comma" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Official Email</label>
                                <input type="email" name="email" value="{{$data->email ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Official Phone</label>
                                <input type="text" name="phone" value="{{$data->phone ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Vision</label>
                                <textarea name="vision" style="height:80px" class="form-control">{{$data->vision ?? null}}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Mission</label>
                                <textarea name="mission" style="height:80px" class="form-control">{{$data->mission ?? null}}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Core Values</label>
                                <textarea name="core_values" style="height:80px" class="form-control">{{$data->core_values ?? null}}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Facebook</label>
                                <input type="text" name="fb" value="{{$data->fb ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>X</label>
                                <input type="text" name="x" value="{{$data->x ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>IG</label>
                                <input type="text" name="ig" value="{{$data->ig ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>YouTube</label>
                                <input type="text" name="youtube" value="{{$data->youtube ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Bank Name</label>
                                <input type="text" name="bank_name" value="{{$data->bank_name ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Account Name</label>
                                <input type="text" name="account_name" value="{{$data->account_name ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Account Number</label>
                                <input type="text" name="account_number" value="{{$data->account_number ?? null}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" style="height:80px" class="form-control">{{$data->address ?? null}}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="submit" name="siteInfoBtn" class="btn btn-info" value="Save">
                            </div>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
