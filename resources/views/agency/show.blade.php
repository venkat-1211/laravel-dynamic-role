@extends('layouts')

@section('content')

@include('partials.header')

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">
            <i class="fas fa-building"></i> Agency Details
        </h2>
        <!-- <a href="{{ route('agencies.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Agencies
        </a> -->
    </div>

    <!-- Card Container -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-info-circle"></i> Agency Information</h4>
        </div>

        <div class="card-body p-4">
            <div class="row">
                <!-- Agency ID -->
                <div class="col-md-6 mb-3">
                    <p class="text-secondary mb-1"><strong>Agency ID:</strong></p>
                    <h5 class="fw-bold">{{ $agency->id }}</h5>
                </div>

                <!-- Agency Name -->
                <div class="col-md-6 mb-3">
                    <p class="text-secondary mb-1"><strong>Agency Name:</strong></p>
                    <h5 class="fw-bold">{{ $agency->name }}</h5>
                </div>

                <!-- Created At -->
                <div class="col-md-6 mb-3">
                    <p class="text-secondary mb-1"><strong>Created At:</strong></p>
                    <h5 class="text-success">@formatDate($agency->created_at)</h5>
                </div>

                <!-- Updated At -->
                <div class="col-md-6 mb-3">
                    <p class="text-secondary mb-1"><strong>Updated At:</strong></p>
                    <h5 class="text-warning">@formatDate($agency->updated_at)</h5>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
