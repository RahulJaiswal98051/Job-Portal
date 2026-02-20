@extends('layouts.user')
@section('content')
   <!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Job List</h1>
                        <p>Business plan draws on a wide range of knowledge from different business<br> disciplines.
                            Business draws on a wide range of different business .</p>
                    </div>
                    <ul class="breadcrumb-nav">
                        <!-- <li><a href="index-2.html">Home</a></li> -->
                        <!-- <li><a href="news-standard.html">Blog</a></li> -->
                        <!-- <li>Job List</li> -->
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
                @forelse($bookmarks as $bookmark)
                    <div class="col-lg-6 col-12">
                        <div class="single-job">
                          <div class="job-image">
                        <img src="{{ asset('storage/jobs_logo/' . $bookmark->job->job_logo) }}" 
                         alt="Job Image" 
                        style="width: 50px; height: 50px; object-fit: contain;">
                        </div>

                            <div class="job-content">
                                <h4><a href="{{ route('jobs.show', $bookmark->job->job_id) }}">{{ $bookmark->job->title }}</a></h4>
                                <p>{{ $bookmark->job->job_description }}</p>
                                <ul>
                                    <li><i class="lni lni-website"></i><a href="#"> {{ $bookmark->job->website }}</a></li>
                                    <li><i class="fa-solid fa-money-bill"> NPR </i>{{ $bookmark->job->salary ?? 'Salary Not Defined' }}</li>
                                    <li><i class="lni lni-map-marker"></i> {{ $bookmark->job->location }}</li>
                                </ul>
                            </div>
                            <div class="job-button">
                                <ul>
                                   <li><a href="{{ route('jobs.show', $bookmark->job->job_id) }}" class="btn">Details</a></li>
                                    
                                    <form action="{{ route('jobs.unbookmark', $bookmark->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                    <button type="submit" class="btn"  onclick="return confirm('Are you sure you want to UnBookmark this job?')">UnBookmark</button>
                                    </form>
                                    <li><span>{{ $bookmark->job->job_type }}</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>No jobs found.</p>
                @endforelse
            </div>
        </div>
        </div>
    </div>
</section>
<!-- /End Find Job Area -->

@endsection