@extends('layouts')

@section('content')

<!-- Include Header -->
@include('partials.header')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center py-5">
                    <h1 class="display-4 text-primary fw-bold">Welcome, {{ Auth::user()->name }} 👋</h1>
                    <p class="lead text-muted mt-3">You are logged in as <strong>{{ Auth::user()->roles->pluck('name')->first() }}</strong></p>
                    
                    <!-- <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-lg mt-4">
                        <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
