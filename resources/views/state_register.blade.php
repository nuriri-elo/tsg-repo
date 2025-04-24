@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')

<main class="main">

    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">National</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home.index') }}">Home</a></li>
                    <li>Registration</li>
                    <li class="current">National</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="section container py-5">
        <div class="row">
            <div class="col-md-8 m-auto">
                @include('includables.notifications')
                <div class="container">
                    <h2 class="text-center">Register in {{ $state }}</h2>
                    <form action="{{route('handleRegistration')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input name="reg_type" value="leader" type="hidden">
                        @if($request->input('type') == 'state' && !isset($request->designation))
                        <input name="state" value="{{ $state }}" type="hidden">
                        @else
                        <div class="mb-3">
                            <label class="form-label">State</label>
                            <select name="state" class="form-select" id="state">
                                <option value="">Select State</option>
                                <option value="Abia">Abia</option>
                                <option value="Adamawa">Adamawa</option>
                                <option value="Akwa Ibom">Akwa Ibom</option>
                                <option value="Anambra">Anambra</option>
                                <option value="Bauchi">Bauchi</option>
                                <option value="Bayelsa">Bayelsa</option>
                                <option value="Benue">Benue</option>
                                <option value="Borno">Borno</option>
                                <option value="Cross_river">Cross River</option>
                                <option value="Delta">Delta</option>
                                <option value="Ebonyi">Ebonyi</option>
                                <option value="Edo">Edo</option>
                                <option value="Ekiti">Ekiti</option>
                                <option value="Enugu">Enugu</option>
                                <option value="Gombe">Gombe</option>
                                <option value="Imo">Imo</option>
                                <option value="Jigawa">Jigawa</option>
                                <option value="Kaduna">Kaduna</option>
                                <option value="Kano">Kano</option>
                                <option value="Katsina">Katsina</option>
                                <option value="Kebbi">Kebbi</option>
                                <option value="Kogi">Kogi</option>
                                <option value="Kwara">Kwara</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Nasarawa">Nasarawa</option>
                                <option value="Niger">Niger</option>
                                <option value="Ogun">Ogun</option>
                                <option value="Ondo">Ondo</option>
                                <option value="Osun">Osun</option>
                                <option value="Oyo">Oyo</option>
                                <option value="Plateau">Plateau</option>
                                <option value="Rivers">Rivers</option>
                                <option value="Sokoto">Sokoto</option>
                                <option value="Taraba">Taraba</option>
                                <option value="Yobe">Yobe</option>
                                <option value="Zamfara">Zamfara</option>
                                <option value="FCT">Federal Capital Territory (FCT)</option>
                            </select>
                        </div>
                        @endif
                        <div class="mb-3">
                            <label for="org-name" class="form-label">Name of Organization</label>
                            <input type="text" class="form-control" id="org-name" name="orgName" required>
                        </div>

                        <div class="mb-3">
                            <label for="org-hqtr" class="form-label">Organization HDQTR</label>
                            <input type="text" class="form-control" id="org-hqtr" name="orgHeadquarter" required>
                        </div>

                        <div class="mb-3">
                            <label for="org-address" class="form-label">Address of Organization</label>
                            <input type="text" class="form-control" id="org-address" name="orgAddress" required>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name of Leader</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="mb-3">
                            @php
                                if(isset($request->designation)){
                                    $designation = $request->designation;
                                }else{
                                    $designation = null;
                                }
                            @endphp
                            <label for="position" class="form-label">Designation of Leader</label>
                            <input type="text" name="position" value="{{$designation}}" class="form-control" id="position" required>
                        </div>

                        @if($request->input('type') == 'zone')
                        <input name="zone" value="{{ $state }}" type="hidden">
                        @else
                        <div class="mb-3">
                            <label for="zone" class="form-label">Geo Political Zone</label>
                            <select name="zone" class="form-select" id="zone">
                                <option value="">Select Geopolitical Zone</option>
                                <option value="North Central">North Central</option>
                                <option value="North East">North East</option>
                                <option value="North West">North West</option>
                                <option value="South East">South East</option>
                                <option value="South South">South South</option>
                                <option value="South West">South West</option>
                            </select>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="lga" class="form-label">LGA of Origin</label>
                            <input type="text" class="form-control" id="lga" name="lga" required>
                        </div>

                        <div class="mb-3">
                            <label for="st" class="form-label">State of Origin</label>
                            <select class="form-select" id="st" name="state_origin" required>
                                <option value="">Select State</option>
                                <option value="Abia">Abia</option>
                                <option value="Adamawa">Adamawa</option>
                                <option value="Akwa Ibom">Akwa Ibom</option>
                                <option value="Anambra">Anambra</option>
                                <option value="Bauchi">Bauchi</option>
                                <option value="Bayelsa">Bayelsa</option>
                                <option value="Benue">Benue</option>
                                <option value="Borno">Borno</option>
                                <option value="Cross_river">Cross River</option>
                                <option value="Delta">Delta</option>
                                <option value="Ebonyi">Ebonyi</option>
                                <option value="Edo">Edo</option>
                                <option value="Ekiti">Ekiti</option>
                                <option value="Enugu">Enugu</option>
                                <option value="Gombe">Gombe</option>
                                <option value="Imo">Imo</option>
                                <option value="Jigawa">Jigawa</option>
                                <option value="Kaduna">Kaduna</option>
                                <option value="Kano">Kano</option>
                                <option value="Katsina">Katsina</option>
                                <option value="Kebbi">Kebbi</option>
                                <option value="Kogi">Kogi</option>
                                <option value="Kwara">Kwara</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Nasarawa">Nasarawa</option>
                                <option value="Niger">Niger</option>
                                <option value="Ogun">Ogun</option>
                                <option value="Ondo">Ondo</option>
                                <option value="Osun">Osun</option>
                                <option value="Oyo">Oyo</option>
                                <option value="Plateau">Plateau</option>
                                <option value="Rivers">Rivers</option>
                                <option value="Sokoto">Sokoto</option>
                                <option value="Taraba">Taraba</option>
                                <option value="Yobe">Yobe</option>
                                <option value="Zamfara">Zamfara</option>
                                <option value="FCT">Federal Capital Territory (FCT)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="ward" class="form-label">Ward of Leader</label>
                            <input type="text" class="form-control" id="ward" name="ward" required>
                        </div>

                        <div class="mb-3">
                            <label for="tel" class="form-label">Phone Number of Leader</label>
                            <input type="tel" class="form-control" id="tel" name="tel" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Current Location of leader</label>
                            <input type="text" class="form-control" id="location" name="location" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email of leader</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>

                        <div class="mb-3">
                            <label for="voter_card" class="form-label">Voter's Card ID</label>
                            <input type="text" class="form-control" id="voter_card" name="voter_card" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="cpassword" name="password_confirmation" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
