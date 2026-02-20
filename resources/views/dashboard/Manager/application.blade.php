@extends('dashboard.includes.layout')

@section('content')
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Manage Applications</h1>
                    <p>Review candidate profiles alongside the specific job details they applied for.</p>
                </div>
                <ul class="breadcrumb-nav list-inline">
                    <li class="list-inline-item"><a href="/">Home</a></li>
                    <li class="list-inline-item text-white"> Manage Applications</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="manage-resumes section bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                
                @foreach($candidates as $candidate)
                <div class="card shadow-sm border-0 mb-4 overflow-hidden rounded-3">
                    <div class="card-body p-0">
                        <div class="row g-0 align-items-stretch">
                            
                            <div class="col-lg-7 p-4 bg-white border-end">
                                <div class="d-flex align-items-start gap-4">
                                    
                                    <div class="flex-shrink-0">
                                        <img src="{{  asset('storage/profile/' . $candidate->resume->profile)}}" 
                                            alt="Candidate" 
                                            class="img-thumbnail border-2 border-primary p-1 shadow-sm m-4" 
                                            style="width: 200px; height: 200px; object-fit: cover;">
                                    </div>

                                    <div class="flex-grow-1">
                                        <h3 class="h5 mb-1 fw-bold">
                                            <a href="#" class="text-dark text-decoration-none">{{$candidate->resume->full_name }}</a>
                                        </h3>
                                        <p class="fw-medium small mb-2">
                                            {{ $candidate->resume ? ($candidate->resume->professional_summary ?? 'No professional summary provided') : 'No resume available' }}
                                        </p>
                                        
                                        <div class="d-flex flex-column gap-1 mb-3">
                                            <small class="text-muted">
                                                <i class="lni lni-envelope me-2"></i>  {{ $candidate->resume->email }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="lni lni-map-marker me-2 text-danger"></i>  {{ $candidate->user->address ?? 'Location N/A' }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="lni lni-calendar me-2 text-info"></i>Applied:  {{ $candidate->created_at->format('d M Y') }}
                                            </small>
                                        </div>

                                        <div class="d-flex flex-wrap gap-1 mb-3">
                                            @if($candidate->resume && $candidate->resume->skills->count())
                                                @foreach($candidate->resume->skills as $skill)
                                                    <span class="badge bg-light text-dark border fw-normal me-2">{{ $skill->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted small italic">No skills listed</span>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-wrap gap-1 mb-3">
                                            @if($candidate->resume && $candidate->resume->projects->count())
                                                @foreach($candidate->resume->resumes_projects as $project)
                                                    <span class="badge bg-light text-dark border fw-normal me-2">{{ $project->title }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted small italic">No projects listed</span>
                                            @endif
                                        </div>

                                        <div class="d-flex align-items-center gap-2 mt-3">
                                            <form action="{{ route('applicants.update', $candidate->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                    @foreach(['applied', 'shortlisted', 'interview', 'offer', 'rejected', 'hired'] as $status)
                                                        <option value="{{ $status }}" {{ $candidate->status === $status ? 'selected' : '' }}>
                                                            {{ ucfirst($status) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                            </form>

                                            @if($candidate->resume)
                                                <a href="{{ route('resumes.show',  $candidate->resume->id)  }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill">View Profile</a>
                                            @else
                                                <span class="text-muted small">No Resume Available</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5 p-4 bg-light d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center mb-3">
                                        @if($candidate->job->job_logo)
                                            <div class="flex-shrink-0 m-3">
                                                <img src="{{ asset('storage/jobs_logo/' . $candidate->job->job_logo) }}" 
                                                     alt="Logo" class="rounded border p-1 bg-white" style="width: 50px; height: 50px; object-fit: contain;">
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="text-primary mb-0 small">Applying for:</h6>
                                            <h5 class="fw-bold mb-0 text-dark">{{ $candidate->job->title }}</h5>
                                        </div>
                                    </div>

                                    <p class="text-muted small mb-3">
                                        <strong>Job Summary:</strong><br>
                                        {{ Str::limit(strip_tags($candidate->job->job_description), 140) }}
                                    </p>
                                </div>

                                <div class="pt-3 border-top">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="small">
                                            <span class="me-3 d-block d-md-inline mb-1 mb-md-0">
                                                <i class="lni lni-briefcase text-primary me-1"></i> {{ $candidate->job->job_type ?? 'Full Time' }}
                                            </span>
                                            <span>
                                                <i class="lni lni-wallet text-success me-1"></i> {{ $candidate->job->salary ?? 'Negotiable' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="d-grid">
                                        {{-- <button class="btn btn-success rounded-3 px-4">Manage Application</button> --}}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach

                <div class="d-flex justify-content-center mt-5">
                    {{ $candidates->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection