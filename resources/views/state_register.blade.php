

@extends('layouts.landing')

@section('title', 'Home | ' . $_ENV['APP_NAME'])

@section('content')
<div class="container">
    <h2 class="text-center">Register in {{ $state }}</h2>
    <form action="#" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="mb-3">
            <label for="lga" class="form-label">LGA</label>
            <input type="text" class="form-control" id="lga" name="lga" required>
        </div>

        <div class="mb-3">
            <label for="ward" class="form-label">Ward</label>
            <input type="text" class="form-control" id="ward" name="ward" required>
        </div>

        <div class="mb-3">
            <label for="tel" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="tel" name="tel" required>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Current Location</label>
            <input type="text" class="form-control" id="location" name="location" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>

        <div class="mb-3">
            <label for="voter_card" class="form-label">Upload Voter’s Card</label>
            <input type="file" class="form-control" id="voter_card" name="voter_card" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

@endsection