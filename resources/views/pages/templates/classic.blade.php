<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $resume->full_name }} - Resume</title>
    <style>
        @page {
            size: A4;
            margin: 0.5in;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            line-height: 1.3;
            color: #000;
            background: white;
            margin: 0;
            padding: 0;
        }
        .resume-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding-top: 40px;
        }
        a {
            color: #000;
            text-decoration: none;
        }
        
        /* Header */
        .header {
            text-align: center;
            margin-bottom: 16px;
        }
        .name {
            font-size: 20pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }
        .contact-info {
            font-size: 10.5pt;
        }
        .separator {
            margin: 0 4px;
        }

        /* Sections */
        .section {
            margin-bottom: 14px;
        }
        .section-title {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            margin-bottom: 8px;
            padding-bottom: 2px;
            letter-spacing: 0.5px;
        }

        /* Items */
        .item {
            margin-bottom: 10px;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .item-title {
            font-weight: bold;
            font-size: 11pt;
        }
        .item-subtitle {
            font-style: italic;
            font-size: 11pt;
        }
        .item-date, .item-location {
            font-size: 11pt;
            text-align: right;
        }
        .item-location {
            font-style: italic;
        }
        
        /* Lists */
        ul {
            margin: 4px 0 0 18px;
            padding: 0;
        }
        li {
            margin-bottom: 2px;
        }
        p {
            margin: 4px 0;
            text-align: justify;
        }

        /* Skills */
        .skills-line {
            margin-bottom: 4px;
        }
        .skill-category {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="resume-container">
        <!-- Header -->
        <div class="header">
            <div class="name">{{ $resume->full_name }}</div>
            <div class="contact-info">
                {{ $resume->email }}
                @if($resume->phone) <span class="separator">|</span> {{ $resume->phone }} @endif
                @if($resume->location) <span class="separator">|</span> {{ $resume->location }} @endif
                @if($resume->linkedin) 
                    <span class="separator">|</span> <a href="{{ $resume->linkedin }}">LinkedIn</a> 
                @endif
                @if($resume->github) 
                    <span class="separator">|</span> <a href="{{ $resume->github }}">GitHub</a> 
                @endif
                @if($resume->portfolio) 
                    <span class="separator">|</span> <a href="{{ $resume->portfolio }}">Portfolio</a> 
                @endif
            </div>
        </div>

        <!-- Education (Harvard style puts Education first typically for new grads, but strict reverse chrono is also fine. Keeping generic order) -->
        @if($resume->educations->count() > 0)
        <div class="section">
            <div class="section-title">Education</div>
            @foreach($resume->educations as $edu)
            <div class="item">
                <div class="item-row">
                    <div class="item-title">{{ $edu->institution }}</div>
                    <div class="item-location">{{ $edu->location }}</div>
                </div>
                <div class="item-row">
                    <div class="item-subtitle">{{ $edu->degree }} @if($edu->gpa) (GPA: {{ $edu->gpa }}) @endif</div>
                    <div class="item-date">
                        {{ $edu->start_date->format('M Y') }} &ndash; 
                        {{ $edu->is_current ? 'Present' : ($edu->end_date ? $edu->end_date->format('M Y') : 'Present') }}
                    </div>
                </div>
                @if($edu->description)
                <div class="item-description">
                    @php
                        $lines = explode("\n", $edu->description);
                    @endphp
                    @if(count($lines) > 1)
                        <ul>@foreach($lines as $line) @if(trim($line)) <li>{{ trim($line, "•- \t") }}</li> @endif @endforeach</ul>
                    @else
                        <p>{{ $edu->description }}</p>
                    @endif
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Experience -->
        @if($resume->experiences->count() > 0)
        <div class="section">
            <div class="section-title">Experience</div>
            @foreach($resume->experiences as $exp)
            <div class="item">
                <div class="item-row">
                    <div class="item-title">{{ $exp->company }}</div>
                    <div class="item-location">{{ $exp->location }}</div>
                </div>
                <div class="item-row">
                    <div class="item-subtitle">{{ $exp->job_title }}</div>
                    <div class="item-date">
                        {{ $exp->start_date->format('M Y') }} &ndash; 
                        {{ $exp->is_current ? 'Present' : ($exp->end_date ? $exp->end_date->format('M Y') : 'Present') }}
                    </div>
                </div>
                @if($exp->description)
                <div class="item-description">
                    @php
                        $lines = explode("\n", $exp->description);
                    @endphp
                    @if(count($lines) > 1)
                        <ul>@foreach($lines as $line) @if(trim($line)) <li>{{ trim($line, "•- \t") }}</li> @endif @endforeach</ul>
                    @else
                        <p>{{ $exp->description }}</p>
                    @endif
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Projects -->
        @if($resume->projects->count() > 0)
        <div class="section">
            <div class="section-title">Projects</div>
            @foreach($resume->projects as $project)
            <div class="item">
                <div class="item-row">
                    <div class="item-title">{{ $project->title }}</div>
                    <div class="item-date">
                        @if($project->url) <a href="{{ $project->url }}">Link</a> @endif
                        @if($project->url && $project->github_url) | @endif
                        @if($project->github_url) <a href="{{ $project->github_url }}">GitHub</a> @endif
                    </div>
                </div>
                <div class="item-description">
                     @php
                        $lines = explode("\n", $project->description);
                    @endphp
                    @if(count($lines) > 1)
                        <ul>@foreach($lines as $line) @if(trim($line)) <li>{{ trim($line, "•- \t") }}</li> @endif @endforeach</ul>
                    @else
                        <p>{{ $project->description }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Skills -->
        @if($resume->skills->count() > 0)
        <div class="section">
            <div class="section-title">Skills</div>
            @php
                $skillsByCategory = $resume->skills->groupBy('category');
            @endphp
            @if($skillsByCategory->count() > 0)
                @foreach($skillsByCategory as $category => $skills)
                <div class="skills-line">
                    <span class="skill-category">{{ $category ?: 'Technical Skills' }}:</span>
                    {{ $skills->pluck('name')->join(', ') }}
                </div>
                @endforeach
            @else
                 <div class="skills-line">
                    <span class="skill-category">Skills:</span>
                    {{ $resume->skills->pluck('name')->join(', ') }}
                </div>
            @endif
        </div>
        @endif

        <!-- Professional Summary (Usually optional in Harvard style, but good to include if user added it) -->
        @if($resume->professional_summary)
        <div class="section">
            <div class="section-title">Professional Summary</div>
            <p>{{ $resume->professional_summary }}</p>
        </div>
        @endif

    </div>
</body>
</html>