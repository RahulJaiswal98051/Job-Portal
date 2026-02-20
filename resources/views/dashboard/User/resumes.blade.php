@extends('dashboard.includes.layout')

@section('content')
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Manage Resumes</h1>
                    <p>Review and organize candidate profiles and professional summaries effectively.</p>
                </div>
                <ul class="breadcrumb-nav list-inline">
                    <li class="list-inline-item"><a href="/">Home</a></li>
                    <li class="list-inline-item text-white">/ Manage Resumes</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="manage-resumes section bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-12">
                <div class="inner-content">
                    
                    @foreach($resumes as $resume)
                    <div class="card shadow-sm border-0 mb-4 p-3 rounded-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                
                                <div class="col-md-2 col-12 text-center mb-3 mb-md-0">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('storage/profile/' . $resume->profile) }}" 
                                             alt="Candidate" 
                                             class=" img-thumbnail border-2 border-primary p-1 shadow-sm" 
                                             style="width: 200px; height: 200px; object-fit: cover;">
                                    </div>
                                </div>

                                <div class="col-md-7 col-12">
                                    <div class="d-flex flex-column">
                                        <h3 class="h5 mb-1 fw-bold">
                                            <a href="#" class="text-dark text-decoration-none">{{ $resume->full_name }}</a>
                                        </h3>
                                        <span class="text-primary fw-medium small mb-2">{{ $resume->professional_summary }}</span>
                                        
                                        <div class="d-flex flex-wrap gap-3 mb-3">
                                            <small class="text-muted">
                                                <i class="lni lni-envelope me-1"></i> {{ $resume->email }}
                                            </small>
                                        </div>

                                        <div class="d-flex flex-wrap gap-3 mb-3">    
                                            <small class="text-muted">
                                                <i class="lni lni-map-marker me-1 text-danger"></i> {{ $resume->location ?? 'Location N/A' }}
                                            </small>
                                        </div>

                                        <div class="d-flex flex-wrap gap-1">
                                            @if($resume->skills && count($resume->skills) > 0)
                                                @foreach($resume->skills as $skill)
                                                    <span class="badge bg-light text-dark border fw-normal">{{ $skill->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted small italic">No skills listed</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 col-12 text-md-end mt-3 mt-md-0">
                                    <div class="d-grid d-md-flex justify-content-md-end gap-4">
                                        <a href="{{ route('resumes.show',  $resume->id) }}" class="btn btn-sm btn-outline-primary px-3 me-4 rounded-pill">
                                            <i class="lni lni-eye me-1"></i> View
                                        </a>
                                        <a href="{{ route('resumes.edit',  $resume->id) }}" class="btn btn-sm btn-primary px-3 ms-4 rounded-pill">
                                            <i class="lni lni-pencil me-1"></i> Edit
                                        </a>
                                        {{-- <form action="{{ route('resumes.destroy', $resume->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger px-3 rounded-pill" onclick="return confirm('Are you sure you want to delete this resume? This action also delete Applications associated with this resume.')">
                                                <i class="lni lni-trash me-1"></i> Delete
                                            </button>
                                        </form> --}}
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach


                </div>
            </div>
        </div>
    </div>
</div>
@endsection