@extends('layouts.dashboard')

@section('title', 'Admin Dashboard | ' . $_ENV['APP_NAME'])

@section('content')

    <!-- Start Breadcrumbbar -->
    <div class="breadcrumbbar">
        <div class="row align-items-center">
            <div class="col-md-8 col-lg-8">
                <h4 class="page-title">Welcome, {{ auth()->user()->name }}</h4>
                <div class="breadcrumb-list">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Home</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbbar -->
    <!-- Start Contentbar -->
    <div class="contentbar">
        <!-- Start row -->

        <!-- Start Contentbar -->
        <div class="contentbar">
            <!-- Start row -->
            <div class="row">
                <!-- Start col -->
                <div class="col-lg-12 col-xl-3">
                    <div class="card m-b-30 border-info">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Leaders</h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4>{{ $leaders }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End col -->
                <!-- Start col -->
                <div class="col-lg-12 col-xl-3">
                    <div class="card m-b-30 border-info">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Members</h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4>{{ $totalMembers }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End col -->
                <!-- Start col -->
                <div class="col-lg-12 col-xl-3">
                    <div class="card m-b-30 border-info">
                        <div class="card-header">
                            <h5 class="card-title mb-0">National Excos</h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4>{{ $nexco }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End col -->
                <!-- Start col -->
                <div class="col-lg-12 col-xl-3">
                    <div class="card m-b-30 border-info">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Sub-National Excos</h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4>{{ $snexco }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End col -->
                <!-- Start col -->
                <div class="col-lg-12 col-xl-3">
                    <div class="card m-b-30 border-info">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Regional Excos</h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4>{{ $regexco }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End col -->
                @if(auth()->user()->role == 'admin' || auth()->user()->role == 'super admin')
                <!-- Start col -->
                <div class="col-lg-12 col-xl-3">
                    <div class="card m-b-30 border-success">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Posts</h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4>{{$totalPosts}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End col -->

                <!-- Start col -->
                {{-- <div class="col-lg-12 col-xl-3">
                    <div class="card m-b-30 border-warning">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Mail Subscribers</h5>
                        </div>
                        <div class="card-body pb-0">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4>0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <!-- End col -->
                @endif
            </div>
            <!-- End row -->

            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'super admin')
            <!-- Start row -->
            <div class="row mt-4">
                <!-- Start col -->
                <div class="col-lg-12">
                    <div class="card m-b-30">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h5 class="card-title mb-0">Recent Posts</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-stripped" id="data-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Author</th>
                                            <th>Category</th>
                                            <th>Date Published</th>
                                            <th>Views</th>
                                            <th>Unpublish</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            @if($posts)
                                                @foreach ($posts as $rec)
                                                    @if(auth()->user()->role != 'member')
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td><a href="/property/{{$rec->link}}" target="_blank">{{$rec->title}}</a></td>
                                                        <td>{{$rec->user->fname}} {{$rec->user->lname}}</td>
                                                        <td>{{$rec->category->title}}</td>
                                                        <td>{{$rec->created_at}}</td>
                                                        <td>{{$rec->views}}</td>
                                                        <td><button onclick="setDraft('{{$rec->id}}')" class="btn btn-warning">Unpub</button></td>
                                                        <td><a href="/dashboard/editPost/{{$rec->id}}"><button class="btn btn-success">Edit</button></a></td>
                                                        <td>
                                                            <form method="post" id="form-{{$rec->id}}" action="{{ route('post.destroy', $rec->id) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                            <button onclick="deletePost({{ $rec->id }})" class="btn btn-danger">Delete</button>
                                                        </td>
                                                    </tr>
                                                    @else
                                                        @if(auth()->user()->id == $rec->user->id)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td><a href="/property/{{$rec->link}}" target="_blank">{{$rec->title}}</a></td>
                                                            <td>{{$rec->user->fname}} {{$rec->user->lname}}</td>
                                                            <td>{{$rec->category->title}}</td>
                                                            <td>{{$rec->created_at}}</td>
                                                            <td>{{$rec->views}}</td>
                                                            <td><button onclick="setDraft('{{$rec->id}}')" class="btn btn-warning">Unpub</button></td>
                                                            <td><a href="/dashboard/editPost/{{$rec->id}}"><button class="btn btn-success">Edit</button></a></td>
                                                            <td>
                                                                <form method="post" id="form-{{$rec->id}}" action="{{ route('post.destroy', $rec->id) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                </form>
                                                                <button onclick="deletePost({{ $rec->id }})" class="btn btn-danger">Delete</button>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            @endif
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End col -->
            </div>
            <!-- End row -->
            @endif
        </div>

    </div>
    <!-- End Contentbar -->

    @push('scripts')
    <script>
        function deletePost(val)
        {
            if(confirm("Are you sure you want to delete this post?")){
                document.getElementById('form-' + val).submit();
            }
        }
    </script>
    @endpush

@endsection
