@extends('dashboard.includes.layout')
@section('content')


    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Job Details</h1>
                        <p>Find the best jobs matching your skills and expertise.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Job Details -->
    <div class="job-details section">
        <div class="container">
            <div class="row mb-n5">
                <!-- Job List Details Start -->
                <div class="col-lg-8 col-12">
                    <div class="job-details-inner">
                        <div class="job-details-head row mx-0">
                            <div class="company-logo col-auto">
                                <div>   
                                <a href="#" style=" border-radius: 4px; overflow: hidden;"><img src="{{ asset('storage/jobs_logo/'.$job->job_logo) }}"
                                        alt="Company Logo" style="width: 80px; height: 80px; object-fit: contain;"></a></div>
                            </div>
                            <div class="salary-type col-auto order-sm-3">
                                <span class="salary-range"><i class="fa-solid fa-money-bill"> NPR </i>  {{ $job->salary }}</span>
                                <span class="badge badge-success">{{ $job->job_type }}</span>
                            </div>
                            <div class="content col">
                                <h5 class="title">{{ $job->title }}</h5>
                                <ul class="meta">
                                  
                                    <li><i class="lni lni-map-marker"></i> {{ $job->location }}</li>
                                </ul>
                            </div>
                        </div>
                        <div class="job-details-body">
                            <h6 class="mb-3">Job Description</h6>
                            <p>{{ $job->job_description }} </p>
                            
                         <h6 class="mb-3 mt-4">Required Skills</h6>
                            <ul>
                                @foreach ($job->skills as $skill)
                                <li>{{ $skill }}</li>
                                @endforeach
                            </ul>
                            
                            <h6 class="mb-3 mt-4">Education </h6>
                             <ul>
                                @foreach ($job->education as $education)
                                <li>{{ $education }}</li>
                                @endforeach
                            </ul>

                            <h6 class="mb-3 mt-4">Experience</h6>
                            <ul>
                                @foreach ($job->experience as $experience)
                                <li>{{ $experience }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Job List Details End -->
                <!-- Job Sidebar Wrap Start -->
                <div class="col-lg-4 col-12">
                    <div class="job-details-sidebar">
                        <!-- Sidebar (Apply Buttons) Start -->
                        <div class="sidebar-widget">
                            <div class="inner">
                                <div class="row m-n2 button">
                                    <div class="col-xl-auto col-lg-12 col-sm-auto col-12 p-2">
                                        @if(auth()->user()->role == 'Applicant')
                                        <form action="{{ route('jobs.bookmark.store', $job->job_id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="d-block btn"><i class="lni lni-bookmark"></i> Bookmark Jobs</a></</button>
                                        </form>
                                        @else
                                        <form action="{{ route('jobs.destroy', $job->job_id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="d-block btn btn-danger" onclick="return confirm('Are you sure you want to delete this job?')">
                                                <i class="lni lni-trash me-1"></i> Delete Job
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                    <div class="col-xl-auto col-lg-12 col-sm-auto col-12 p-2">
    @if(auth()->user()->role == 'Applicant')
        <!-- Show Apply button for applicants -->
        <a href="{{ route('jobs.selectResume', $job->job_id) }}" class="d-block btn btn-success">
            <i class="fas fa-check me-2"></i> Apply
        </a>
    @else
        <!-- Show Edit button for other roles -->
        <a href="{{ route('jobs.edit', $job->job_id) }}" class="d-block btn btn-success">
            <i class="fas fa-edit me-2"></i> Edit
        </a>
    @endif
</div>

                                </div>
                            </div>
                        </div>
                        <!-- Sidebar (Apply Buttons) End -->

                        <!-- Sidebar (Job Overview) Start -->
                        <div class="sidebar-widget">
                            <div class="inner">
                                <h6 class="title">Job Overview</h6>
                                <ul class="job-overview list-unstyled">
                                    <li><strong>Published on:</strong> {{ ($job->created_at)->format('d,M, Y') }}</li>
                                    <li><strong>Vacancy:</strong> {{ $job->vacancy }}</li>
                                    <li><strong>Employment Type:</strong> {{ $job->job_type }}</li>
                                    <li><strong>Job Location:</strong> {{ $job->location }}</li>
                                    <li><strong>Salary:</strong> {{ $job->salary }}</li>
                                    <li><strong>Gender:</strong> Any</li>
                                    <li><strong>Application Deadline:</strong> {{ ($job->deadline)->format('d,M, Y') }}</li>
                                </ul>
                            </div>
                        </div>
                        <!-- Sidebar (Job Overview) End -->

                        <!-- Sidebar (Job Location) Start -->
                        <div class="sidebar-widget">
                            <div class="inner">
                                <h6 class="title">Job Location</h6>
                                <div class="mapouter"><div class="gmap_canvas"><iframe width="100%" height="300" id="gmap_canvas" src="https://maps.google.com/maps?q=New%20York&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=&amp;output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><a href="https://123movies-to.com/">123movies old site</a><style>.mapouter{position:relative;text-align:right;height:300px;width:100%;}.gmap_canvas {overflow:hidden;background:none!important;height:300px;width:100%;}</style><a href="https://maps-google.github.io/embed-google-map/">embed google map</a></div></div>
                            </div>
                        </div>
                        <!-- Sidebar (Job Location) End -->
                    </div>
                </div>
                <!-- Job Sidebar Wrap End -->

            </div>
        </div>
    </div>
<!-- End Job Details -->

@endsection
