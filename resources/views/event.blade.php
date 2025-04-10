@extends('layouts.landing')

@section('title', 'Events | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Events</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">Events</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <section class="py-5">
            <div class="container">
                <div class="col-md-12">
                    <table class="table table-sm">
                        <thead>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                        </thead>
                        <tbody>
                            @if($events)
                                @foreach ($events as $key => $ev)
                                    <tr>
                                        <td>{{($key+1)}}</td>
                                        <td>{{$ev->name}}</td>
                                        <td>{{$ev->description}}</td>
                                        <td>{{$ev->start}}</td>
                                        <td>{{$ev->end}}</td>
                                        @if($ev->status == false)
                                        <td>Open</td>
                                        @else
                                        <td>Closed</td>
                                        @endif
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

@endsection
