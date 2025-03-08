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
                    <li class="breadcrumb-item">Live Stream Media</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbbar -->
<!-- Start Contentbar -->
<div class="contentbar">
    <!-- Start row -->
    <div class="row">
        <!-- Start col -->
        <div class="col-12">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                    <form method="post" action="{{route('admin.saveLiveStream')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Media Title</label>
                            <input type="text" name="title" value="{{$liveMedia->title}}" required="required" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <label>Media Description</label>
                            <textarea name="description" required="required" class="form-control">{{$liveMedia->description}}</textarea>
                        </div>
                        <div class="form-group mb-2">
                            <label>Video ID(if on Youtube)</label>
                            <input type="text" name="video_id" value="{{$liveMedia->video_id}}" class="form-control">
                        </div>
                        <input type="hidden" value="{{$liveMedia->id}}" name="id">
                        <div class="form-group mb-2">
                            <label>Meeting Link (if Zoom or Google Meet)</label>
                            <input type="url" name="meeting_link" value="{{$liveMedia->meeting_link}}" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <label>Start Date</label>
                            <input type="datetime" name="start" value="{{$liveMedia->start}}" required="required" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <label>End Date</label>
                            <input type="datetime" name="end" value="{{$liveMedia->end}}" required="required" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <input type="submit" name="upload" class="btn btn-info" value="Update Live Stream">
                        </div>
                    </form>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="card m-b-30">
                        <div class="card-header">
                            <h2>Live Stream Media</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-lg-12 col-md-12 text-center mb-2">

                                    <iframe class="mt-3 w-100 embed-responsive-item" src="https://www.youtube.com/embed/{{$liveMedia->video_id}}" frameborder="0" allowfullscreen></iframe>

                                    <div class="row p-2 text-center">
                                        <div class="col-md-12 m-auto text-center">
                                            <p>{{$liveMedia->description}}</p>
                                            <p><a href="{{$liveMedia->meeting_link}}" target="_blank">Meeting Link</a></p>
                                            <p>Start: {{$liveMedia->start}}</p>
                                            <p>End: {{$liveMedia->end}}</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- End col -->
    </div>
    <!-- End row -->
</div>
<!-- End Contentbar -->

@endsection
