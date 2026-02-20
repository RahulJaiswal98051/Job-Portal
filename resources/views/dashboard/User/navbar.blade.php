    <!-- Start Header Area -->
    <header class="header">
        <div class="navbar-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand logo" href="">
                                <img class="navbar-logo" src="{{ asset('storage/siteLogo/'.siteSetting('site_logo'))}}" alt="Logo" /> 
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse"
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <li class="nav-item">
                                        <a class="active" href={{ route('hiringManager') }}>Home</a>
                                       
                                    </li>
                                    <li class="nav-item"><a href="#">jobs</a>
                                        <ul class="sub-menu">
                                            <li><a href={{ route('jobs.index') }}>Browse Jobs</a></li>
                                            <li><a href={{ route('jobs.bookmark') }}>Bookmarked Jobs</a></li>
                                            <li><a href={{ asset('template/job-alerts.html') }}>Job Alerts</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav-item"><a href="#">Resume </a>
                                        <ul class="sub-menu">
                                            <li><a href={{ route('resumes.create') }}>Create Resume</a></li>
                                            <li><a href={{ route('resumeslist', auth()->user()->id) }}>Manage Resumes</a></li>
                                            {{-- <li><a href={{ asset('template/resume-details.html') }}>Resume Details</a></li> --}}
                                            {{-- <li><a href={{ asset('template/browse-resumes.html') }}>Browse Resumes</a></li> --}}
                                        </ul>
                                    </li> 
                            
                           
                               <li class="nav-item"> <a href={{ route('logout') }}>Logout</a></li>
                            </div>
                        </nav>
                        <!-- navbar -->
                    </div>
                </div>
                <!-- row -->
            </div>
            <!-- container -->
        </div>
        <!-- navbar area -->
    </header>
    <!-- End Header Area -->