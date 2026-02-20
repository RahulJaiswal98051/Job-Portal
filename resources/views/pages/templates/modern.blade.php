<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $resume->full_name }} - Resume</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $resume->full_name }} - Resume</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        @page {
            size: A4;
            margin: 0;
            padding: 0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background: #fff;
            color: #333;
            line-height: 1.6;
        }
        .resume-container {
            width: 100%;
            height: 100vh; /* For web review */
            min-height: 1100px; /* For A4 sizing approx */
            display: flex;
        }
        
        /* Sidebar */
        .sidebar {
            width: 32%;
            background: #2c3e50; /* Professional Dark Blue/Gray */
            color: #ecf0f1;
            padding: 40px 25px;
            text-align: left;
        }
        .profile-section {
            text-align: center;
            margin-bottom: 50px;
        }
        .profile-initials {
            width: 200px;
            height: 200px;
            background: #ecf0f1;
            color: #2c3e50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            margin: 0 auto 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden; /* Ensures image stays circular */
        }
        .profile-initials img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .sidebar-title {
            text-transform: uppercase;
            font-size: 16px;
            letter-spacing: 1px;
            font-weight: 700;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding-bottom: 10px;
            color: #ecf0f1;
        }
        
        .contact-info {
            margin-bottom: 30px;
            font-size: 14px;
        }
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .contact-item i {
            width: 20px;
            margin-right: 10px;
            color: #3498db;
        }
        .contact-item a {
            color: #ecf0f1;
            text-decoration: none;
        }

        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .skill-tag {
            background: rgba(255,255,255,0.1);
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 50px 40px;
            background: #fff;
        }
        .header-name {
            font-size: 38px;
            font-weight: 300;
            color: #2c3e50;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header-subtitle {
            font-size: 18px;
            color: #7f8c8d;
            margin-bottom: 40px;
            font-weight: 400;
            letter-spacing: 1px;
        }
        
        .main-section {
            margin-bottom: 35px;
        }
        .main-title {
            font-size: 20px;
            color: #2c3e50;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #3498db; /* Accent color */
            padding-bottom: 5px;
            margin-bottom: 20px;
            display: inline-block;
        }
        
        .timeline-item {
            margin-bottom: 25px;
            position: relative;
        }
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 5px;
        }
        .item-role {
            font-size: 16px;
            font-weight: 700;
            color: #34495e;
        }
        .item-company {
            font-size: 15px;
            color: #3498db;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .item-date {
            font-size: 13px;
            color: #7f8c8d;
            font-weight: 500;
        }
        .item-description {
            font-size: 14px;
            color: #555;
            text-align: justify;
        }
        .item-description ul {
            padding-left: 20px;
            margin-top: 5px;
        }
        .item-description li {
            margin-bottom: 4px;
        }
        
        .project-link {
            font-size: 13px;
            color: #3498db;
            text-decoration: none;
            margin-right: 15px;
        }
        .project-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="resume-container">
        <div class="sidebar">
            <div class="profile-section">
                <div class="profile-initials">
                    @if($resume->profile)
                        <img src="{{ asset('storage/profile/' . $resume->profile) }}" alt="{{ $resume->full_name }}">
                    @else
                        {{ strtoupper(substr($resume->full_name, 0, 1)) }}{{ strpos($resume->full_name, ' ') ? strtoupper(substr($resume->full_name, strpos($resume->full_name, ' ')+1, 1)) : '' }}
                    @endif
                </div>
            </div>

            <div class="contact-info">
                <div class="sidebar-title">Contact</div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>{{ $resume->email }}</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>{{ $resume->phone }}</span>
                </div>
                @if($resume->location)
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $resume->location }}</span>
                </div>
                @endif
                @if($resume->linkedin)
                <div class="contact-item">
                    <i class="fab fa-linkedin"></i>
                    <a href="{{ $resume->linkedin }}" target="_blank">LinkedIn</a>
                </div>
                @endif
                @if($resume->github)
                <div class="contact-item">
                    <i class="fab fa-github"></i>
                    <a href="{{ $resume->github }}" target="_blank">GitHub</a>
                </div>
                @endif
                @if($resume->portfolio)
                <div class="contact-item">
                    <i class="fas fa-globe"></i>
                    <a href="{{ $resume->portfolio }}" target="_blank">Portfolio</a>
                </div>
                @endif
            </div>

            @if($resume->skills->count() > 0)
            <div class="skills-section">
                <div class="sidebar-title">Skills</div>
                @php
                    $skillsByCategory = $resume->skills->groupBy('category');
                @endphp
                @foreach($skillsByCategory as $category => $skills)
                    @if($category)
                    <div style="margin-bottom: 10px; font-size: 12px; color: #bdc3c7; text-transform:uppercase; font-weight:bold;">{{ $category }}</div>
                    @endif
                    <div class="skill-tags" style="margin-bottom: 20px;">
                        @foreach($skills as $skill)
                        <span class="skill-tag">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="main-content">
            <h1 class="header-name">{{ $resume->full_name }}</h1>
            @if($resume->experiences->first())
                <div class="header-subtitle">{{ $resume->experiences->first()->job_title }}</div>
            @endif

            @if($resume->professional_summary)
            <div class="main-section">
                <div class="main-title">Profile</div>
                <p style="color: #555; font-size: 14px; text-align: justify;">
                    {{ $resume->professional_summary }}
                </p>
            </div>
            @endif

            @if($resume->experiences->count() > 0)
            <div class="main-section">
                <div class="main-title">Experience</div>
                @foreach($resume->experiences as $exp)
                <div class="timeline-item">
                    <div class="item-header">
                        <div class="item-role">{{ $exp->job_title }}</div>
                        <div class="item-date">
                            {{ $exp->start_date->format('M Y') }} – 
                            {{ $exp->is_current ? 'Present' : ($exp->end_date ? $exp->end_date->format('M Y') : 'Present') }}
                        </div>
                    </div>
                    <div class="item-company">
                        {{ $exp->company }} @if($exp->location) | {{ $exp->location }} @endif
                    </div>
                    <div class="item-description">
                         @php
                            $lines = explode("\n", $exp->description);
                        @endphp
                        @if(count($lines) > 1)
                            <ul>@foreach($lines as $line) @if(trim($line)) <li>{{ trim($line, "•- \t") }}</li> @endif @endforeach</ul>
                        @else
                            {{ $exp->description }}
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            @if($resume->educations->count() > 0)
            <div class="main-section">
                <div class="main-title">Education</div>
                @foreach($resume->educations as $edu)
                <div class="timeline-item">
                    <div class="item-header">
                        <div class="item-role">{{ $edu->institution }}</div>
                        <div class="item-date">
                            {{ $edu->start_date->format('Y') }} – 
                            {{ $edu->is_current ? 'Present' : ($edu->end_date ? $edu->end_date->format('Y') : 'Present') }}
                        </div>
                    </div>
                    <div class="item-company">
                        {{ $edu->degree }} @if($edu->gpa) (GPA: {{ $edu->gpa }}) @endif
                    </div>
                    <div class="item-description">
                        {{ $edu->description }}
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            @if($resume->projects->count() > 0)
            <div class="main-section">
                <div class="main-title">Projects</div>
                @foreach($resume->projects as $project)
                <div class="timeline-item">
                    <div class="item-header">
                        <div class="item-role">{{ $project->title }}</div>
                    </div>
                    <div class="item-description" style="margin-bottom: 8px;">
                        {{ $project->description }}
                    </div>
                    <div>
                        @if($project->url)
                        <a href="{{ $project->url }}" class="project-link" target="_blank"><i class="fas fa-link"></i> View Project</a>
                        @endif
                        @if($project->github_url)
                        <a href="{{ $project->github_url }}" class="project-link" target="_blank"><i class="fab fa-github"></i> Source Code</a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</body>
</html>