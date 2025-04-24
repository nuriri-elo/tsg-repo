@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')

    <div class="container py-5">

        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <a href="{{ route('state.register', ['state' => 'Sub-National']) }}?type=state&designation=Sub-National Exco" class="text-decoration-none">
                <div class="card shadow-sm text-center p-3">
                    <h5 class="card-title">Sub-National Exco</h5>
                </div>
            </a>
        </div>

        <div class="row">
            <!-- Northern Region -->
            <div class="col-md-6">
                <h3 class="text-center">Northern Region</h3>
                <div class="list-group">
                    @foreach ($northernStates as $state)
                        <a href="{{ route('state.register', ['state' => $state]) }}?type=state"
                            class="list-group-item list-group-item-action">
                            {{ $state }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Southern Region -->
            <div class="col-md-6">
                <h3 class="text-center">Southern Region</h3>
                <div class="list-group">
                    @foreach ($southernStates as $state)
                        <a href="{{ route('state.register', ['state' => $state]) }}?type=state"
                            class="list-group-item list-group-item-action">
                            {{ $state }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
