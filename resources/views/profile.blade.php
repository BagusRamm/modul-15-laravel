@extends('layouts.app')

@section('content')
    <div class="container-sm my-5">
        <div class="row justify-content-center">
            <div class="p-5 bg-light rounded-3 border col-md-8 col-lg-5">
                <div class="mb-3 text-center">
                    <i class="bi-person-circle fs-1"></i>
                    <h4>My Profile</h4>
                </div>
                <hr>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <h5 id="name">{{ Auth::user()->name }}</h5>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <h5 id="email">{{ Auth::user()->email }}</h5>
                </div>
                <hr>
                <div class="d-grid">
                    <a href="{{ route('home') }}" class="btn btn-outline-dark btn-lg mt-3">
                        <i class="bi-arrow-left-circle me-2"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
