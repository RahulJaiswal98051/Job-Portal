    <!-- Start Header Area -->
    <header class="header">
        <div class="navbar-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand logo" href="index-2.html">
                                <img class="navbar-logo" src= "{{ asset('storage/siteLogo/'.siteSetting('site_logo'))}}" alt="Logo" />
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
                                    <li class="nav-item"><a href="#">Members </a>
                                        <ul class="sub-menu">
                                            <li><a href={{ route('members.create') }}>Add Member</a></li>
                                            <li><a href={{ route('members.index') }}>Manage Members</a></li>
                                        </ul>
                                    </li>
                                    
                                    <li class="nav-item"><a href="#">Jobs </a>
                                        <ul class="sub-menu">
                                            <li><a href={{ route('jobs.create') }}>Add Job</a></li>
                                            <li><a href={{ route('jobs.index') }}>Manage Jobs</a></li>
                                        </ul>
                                    </li>
                                    
                                    <li class="nav-item"><a href="#">Applications</a>
                                        <ul class="sub-menu">
                                            <li><a href={{ route('applicants.show', auth()->user()->id) }}>Manage Applicants</a></li>
                                        </ul>
                                    </li>
                                    
                                  <li class="nav-item">
                                    <a href="{{ route('profile.edit') }}">My Profile</a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('logout') }}">logout</a>
                                </li>
                            </ul>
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