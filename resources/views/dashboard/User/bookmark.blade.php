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
                                <h4><a href="job-details.html">{{ $bookmark->job->title }}</a></h4>
                                <p>{{ $bookmark->job->job_description }}</p>
                                <ul>
                                    <li><i class="lni lni-website"></i><a href="#"> {{ $bookmark->job->website }}</a></li>
                                    <li><i class="fa-solid fa-money-bill"> NPR </i>{{ $bookmark->job->salary ?? 'Salary Not Defined' }}</li>
                                    <li><i class="lni lni-map-marker"></i> {{ $bookmark->job->location }}</li>
                                </ul>
                            </div>
                            <div class="job-button">
                                <ul>
                                    <li><a href="{{ route('jobs.show', $bookmark->job->job_id) }}">Details</a></li>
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

        <!-- Pagination -->
        {{-- <div class="row">
            <div class="col-12">
                <div class="pagination center wow fadeInUp" data-wow-delay=".3s">
                    <ul class="pagination-list">
                        <li><a href="#"><i class="lni lni-arrow-left"></i></a></li>
                        <li class="active"><a href="#">1</a></li>
                        <li><a href="#">2</a></li>
                        <li><a href="#">3</a></li>
                        <li><a href="#">4</a></li>
                        <li><a href="#"><i class="lni lni-arrow-right"></i></a></li>
                    </ul>
                </div>
            </div>
        </div> --}}
        <!--/ End Pagination -->
    </div>
</section>
<!-- /End Find Job Area -->

@endsection