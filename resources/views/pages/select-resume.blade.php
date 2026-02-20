@extends('dashboard.includes.layout')
@section('content')

    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Select Resume</h1>
                        <p>Choose a resume to apply for this job.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Select Resume -->
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Apply for: {{ $job->title }}</h5>
                        </div>
                        <div class="card-body">
                            @if($resumes->count() > 0)
                                <p class="mb-4">Please select a resume to submit with your application:</p>

                                <form action="{{ route('jobs.apply', $job->job_id) }}" method="POST">
                                    @csrf

                                    <div class="row">
                                        @foreach($resumes as $resume)
                                            <div class="col-md-6 mb-3">
                                                <div class="card h-100">
                                                    <div class="card-body">
                                                        <!-- Profile Image Section -->
                                                        <div class="text-center mb-3">
                                                            @if($resume->profile)
                                                                <img src="{{ asset('storage/profile/' . $resume->profile) }}" 
                                                                     alt="{{ $resume->full_name }}" 
                                                                     class="rounded-circle"
                                                                     style="width: 80px; height: 80px; object-fit: cover;">
                                                            @else
                                                                <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white"
                                                                     style="width: 80px; height: 80px; font-size: 24px; margin: 0 auto;">
                                                                    {{ strtoupper(substr($resume->full_name, 0, 1)) }}{{ strpos($resume->full_name, ' ') ? strtoupper(substr($resume->full_name, strpos($resume->full_name, ' ')+1, 1)) : '' }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="form-check text-center">
                                                            <input class="form-check-input" type="radio" name="resume_id" id="resume_{{ $resume->id }}" value="{{ $resume->id }}" required>
                                                            <label class="form-check-label" for="resume_{{ $resume->id }}">
                                                                <strong>{{ $resume->full_name }}</strong>
                                                                @if($resume->professional_summary)
                                                                    <br><small class="text-muted">{{ Str::limit($resume->professional_summary, 100) }}</small>
                                                                @endif
                                                            </label>
                                                        </div>
                                                        <div class="mt-2 text-center">
                                                            <small class="text-muted">
                                                                <i class="fas fa-envelope"></i> {{ $resume->email }}<br>
                                                                <i class="fas fa-phone"></i> {{ $resume->phone }}<br>
                                                                <i class="fas fa-map-marker-alt"></i> {{ $resume->location }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-paper-plane me-2"></i> Submit Application
                                        </button>
                                        <a href="{{ route('jobs.show', $job->job_id) }}" class="btn btn-secondary btn-lg ms-2">
                                            <i class="fas fa-arrow-left me-2"></i> Back to Job Details
                                        </a>
                                    </div>
                                </form>
                            @else
                                <div class="text-center">
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                        <h5>No Resumes Found</h5>
                                        <p>You need to create a resume before you can apply for jobs.</p>
                                        <a href="{{ route('resumes.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> Create Resume
                                        </a>
                                    </div>
                                    <a href="{{ route('jobs.show', $job->job_id) }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i> Back to Job Details
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Select Resume -->
@endsection
