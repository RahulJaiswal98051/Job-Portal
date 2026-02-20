@extends('dashboard.includes.layout')

@section('content')
@if(auth()->user()->role === 'Admin')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Job List</h5>
            <a href="{{ route('jobs.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Post New Job
            </a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Vacancy</th>
                        <th>Salary</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($jobs as $job)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($job->job_logo)
                                        <img src="{{ asset('storage/jobs_logo/' . $job->job_logo) }}" alt="Logo" class="rounded-circle me-3" width="30" height="30" style="object-fit: cover;">
                                    @else
                                        <div class="avatar avatar-xs me-3">
                                            <span class="avatar-initial rounded-circle bg-label-primary">{{ substr($job->title, 0, 2) }}</span>
                                        </div>
                                    @endif
                                    <strong>{{ $job->title }}</strong>
                                </div>
                            </td>
                            <td>{{ $job->category }}</td>
                            <td><span class="badge bg-label-info me-1">{{ $job->job_type }}</span></td>
                            <td>{{ $job->vacancy }}</td>
                            <td>{{ $job->salary ? 'NPR ' . $job->salary : 'Negotiable' }}</td>
                            <td>{{ \Carbon\Carbon::parse($job->deadline)->format('d M, Y') }}</td>
                            <td>
                                @if(\Carbon\Carbon::parse($job->deadline)->isPast())
                                    <span class="badge bg-label-danger">Expired</span>
                                @else
                                    <span class="badge bg-label-success">Active</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="ri-more-2-line"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('jobs.show', $job->job_id) }}">
                                            <i class="ri-eye-line me-1"></i> View
                                        </a>
                                        <a class="dropdown-item" href="{{ route('jobs.edit', $job->job_id) }}">
                                            <i class="ri-pencil-line me-1"></i> Edit
                                        </a>
                                        <a class="dropdown-item" href="{{ route('applicants.show', $job->job_id) }}">
                                            <i class="ri-user-search-line me-1"></i> Applicants
                                        </a>
                                        <form action="{{ route('jobs.destroy', $job->job_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="ri-delete-bin-6-line me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No jobs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
   <!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Job List</h1>
                        <p>Find the best jobs matching your skills and expertise.</p>
                    </div>
                    <ul class="breadcrumb-nav">
                        <li><a href="{{ url('#') }}">Home</a></li>
                        <li>Job List</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Find Job Area -->
    <section class="find-job job-list section">
        <div class="container">
            <div class="single-head">
                <div class="row">
                    @forelse($jobs as $job)
                        <div class="col-lg-6 col-12">
                            <div class="single-job">
                                <div class="job-image">
                                    <img src="{{ asset('storage/jobs_logo/' . $job->job_logo) }}" 
                                         alt="Job Image" 
                                         style="width: 50px; height: 50px; object-fit: contain;">
                                </div>

                                <div class="job-content">
                                    <h4><a href="{{ route('jobs.show', $job->job_id) }}">{{ $job->title }}</a></h4>
                                    <p>{{ \Illuminate\Support\Str::limit($job->job_description, 100) }}</p>
                                    <ul>
                                        <li><i class="lni lni-website"></i><a href="#"> {{ $job->website }}</a></li>
                                        <li><i class="fa-solid fa-money-bill"></i> {{ $job->salary ? 'NPR ' . $job->salary : 'Negotiable' }}</li>
                                        <li><i class="lni lni-map-marker"></i> {{ $job->location }}</li>
                                    </ul>
                                </div>
                                <div class="job-button">
                                    <ul>
                                        <li><a href="{{ route('jobs.show', $job->job_id) }}">Details</a></li>
                                        <li><span>{{ $job->job_type }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p>No jobs found.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    <!-- /End Find Job Area -->
@endif
@endsection
