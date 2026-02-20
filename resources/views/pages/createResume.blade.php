@extends('dashboard.includes.layout')

@section('content')

@php
$isEdit = isset($resume);
@endphp

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">{{ $isEdit ? 'Edit Resume' : 'Create Resume' }}</h1>
                    <p>Business plan draws on a wide range of knowledge.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="fas fa-file-alt"></i> {{ $isEdit ? 'Edit Your Resume' : 'Create Your Resume' }}</h3>
                </div>
                <div class="card-body">
                   {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                     <ul class="mb-0">
                     @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                        @endforeach
                         </ul>
                     </div>
                    @endif

                {{-- Session Error --}}
                    @if (session('error'))
                    <div class="alert alert-danger">
                     {{ session('error') }}
                        </div>
                        @endif


                    <form action="{{ $isEdit ? route('resumes.update', $resume->id) : route('resumes.store') }}" method="POST" enctype="multipart/form-data" id="resumeForm">
                        @csrf
                        @if($isEdit)
                            @method('PUT')
                        @endif
                        
                        <!-- Personal Information -->
                        <div class="section-card mb-4">
                            <h4 class="section-title"><i class="fas fa-user"></i> Personal Information</h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="full_name" value="{{ $isEdit ? old('full_name', $resume->full_name) : old('full_name') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" value="{{ $isEdit ? old('email', $resume->email) : old('email') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone *</label>
                                    <input type="tel" class="form-control" name="phone" value="{{ $isEdit ? old('phone', $resume->phone) : old('phone') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Location</label>
                                    <input type="text" class="form-control" name="location" value="{{ $isEdit ? old('location', $resume->location) : old('location') }}">
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" class="form-control" name="postal_code" value="{{ $isEdit ? old('postal_code', $resume->postal_code) : old('postal_code') }}">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Professional Summary</label>
                                    <textarea class="form-control" name="professional_summary" rows="4" placeholder="Brief overview of your professional background and career objectives">{{ $isEdit ? old('professional_summary', $resume->professional_summary) : old('professional_summary') }}</textarea>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">LinkedIn URL</label>
                                    <input type="url" class="form-control" name="linkedin" placeholder="https://linkedin.com/in/yourprofile" value="{{ $isEdit ? old('linkedin', $resume->linkedin) : old('linkedin') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">GitHub URL</label>
                                    <input type="url" class="form-control" name="github" placeholder="https://github.com/yourusername" value="{{ $isEdit ? old('github', $resume->github) : old('github') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Portfolio URL</label>
                                    <input type="url" class="form-control" name="portfolio" placeholder="https://yourwebsite.com" value="{{ $isEdit ? old('portfolio', $resume->portfolio) : old('portfolio') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Profile </label>
                                    @if($isEdit && $resume->profile)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/profile/' . $resume->profile) }}" alt="Profile" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                                            <p class="text-muted small">Current profile image</p>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control" name="profile" placeholder="choose Your profile">
                                </div>
                            </div>
                        </div>

                        <!-- Education -->
                        <div class="section-card mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="section-title mb-0"><i class="fas fa-graduation-cap"></i> Education</h4>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addEducation()">
                                    <i class="fas fa-plus"></i> Add Education
                                </button>
                            </div>
                            <div id="educationContainer"></div>
                        </div>

                        <!-- Experience -->
                        <div class="section-card mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="section-title mb-0"><i class="fas fa-briefcase"></i> Work Experience</h4>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addExperience()">
                                    <i class="fas fa-plus"></i> Add Experience
                                </button>
                            </div>
                            <div id="experienceContainer"></div>
                        </div>

                        <!-- Skills -->
                        <div class="section-card mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="section-title mb-0"><i class="fas fa-cogs"></i> Skills</h4>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSkill()">
                                    <i class="fas fa-plus"></i> Add Skill
                                </button>
                            </div>
                            <div id="skillsContainer"></div>
                        </div>

                        <!-- Projects -->
                        <div class="section-card mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="section-title mb-0"><i class="fas fa-project-diagram"></i> Projects</h4>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addProject()">
                                    <i class="fas fa-plus"></i> Add Project
                                </button>
                            </div>
                            <div id="projectsContainer"></div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn- {{ $isEdit ? 'btn-success' : 'primary' }} btn-lg">
                                <i class="fas {{ $isEdit ? 'fa-sync-alt' : 'fa-save' }}"></i> {{ $isEdit ? 'Update Resume' : 'Create Resume' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .section-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #0d6efd;
    }
    .section-title {
        color: #0d6efd;
        font-weight: 600;
    }
    .dynamic-item {
        background: white;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 5px;
        border: 1px solid #dee2e6;
        position: relative;
    }
    .remove-btn {
        position: absolute;
        top: 10px;
        right: 10px;
    }
</style>

<script>
let educationCount = 0;
let experienceCount = 0;
let skillCount = 0;
let projectCount = 0;

@if($isEdit && $resume->educations->count() > 0)
    // Load existing educations
    @foreach($resume->educations as $education)
        addEducation(
            '{{ $education->degree }}',
            '{{ $education->institution }}',
            '{{ $education->location ?? '' }}',
            '{{ $education->start_date ?? '' }}',
            '{{ $education->end_date ?? '' }}',
            '{{ $education->gpa ?? '' }}',
            '{{ $education->description ?? '' }}',
            {{ $education->is_current ? 'true' : 'false' }}
        );
    @endforeach
@else
    addEducation();
@endif

@if($isEdit && $resume->experiences->count() > 0)
    // Load existing experiences
    @foreach($resume->experiences as $experience)
        addExperience(
            '{{ $experience->job_title }}',
            '{{ $experience->company }}',
            '{{ $experience->location ?? '' }}',
            '{{ $experience->start_date ?? '' }}',
            '{{ $experience->end_date ?? '' }}',
            '{{ $experience->description ?? '' }}',
            {{ $experience->is_current ? 'true' : 'false' }}
        );
    @endforeach
@else
    addExperience();
@endif

@if($isEdit && $resume->skills->count() > 0)
    // Load existing skills
    @foreach($resume->skills as $skill)
        addSkill(
            '{{ $skill->name }}',
            '{{ $skill->proficiency }}',
            '{{ $skill->category ?? '' }}'
        );
    @endforeach
@else
    addSkill();
@endif

@if($isEdit && $resume->projects->count() > 0)
    // Load existing projects
    @foreach($resume->projects as $project)
        addProject(
            '{{ $project->title }}',
            '{{ $project->description ?? '' }}',
            '{{ $project->url ?? '' }}',
            '{{ $project->github_url ?? '' }}'
        );
    @endforeach
@endif

function addEducation(degree = '', institution = '', location = '', startDate = '', endDate = '', gpa = '', description = '', isCurrent = false) {
    const html = `
        <div class="dynamic-item" id="education-${educationCount}">
            <button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeItem('education-${educationCount}')">
                <i class="fas fa-times"></i>
            </button>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Degree *</label>
                    <input type="text" class="form-control" name="educations[${educationCount}][degree]" value="${degree}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Institution *</label>
                    <input type="text" class="form-control" name="educations[${educationCount}][institution]" value="${institution}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" class="form-control" name="educations[${educationCount}][location]" value="${location}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Start Date *</label>
                    <input type="date" class="form-control" name="educations[${educationCount}][start_date]" value="${startDate}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control" name="educations[${educationCount}][end_date]" value="${endDate}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">GPA</label>
                    <input type="number" step="0.01" min="0" max="4" class="form-control" name="educations[${educationCount}][gpa]" value="${gpa}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="educations[${educationCount}][description]" rows="2">${description}</textarea>
                </div>
                <div class="col-md-12">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="educations[${educationCount}][is_current]" value="1" ${isCurrent ? 'checked' : ''}>
                        <label class="form-check-label">Currently Studying</label>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.getElementById('educationContainer').insertAdjacentHTML('beforeend', html);
    educationCount++;
}

function addExperience(jobTitle = '', company = '', location = '', startDate = '', endDate = '', description = '', isCurrent = false) {
    const html = `
        <div class="dynamic-item" id="experience-${experienceCount}">
            <button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeItem('experience-${experienceCount}')">
                <i class="fas fa-times"></i>
            </button>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Job Title *</label>
                    <input type="text" class="form-control" name="experiences[${experienceCount}][job_title]" value="${jobTitle}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Company *</label>
                    <input type="text" class="form-control" name="experiences[${experienceCount}][company]" value="${company}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" class="form-control" name="experiences[${experienceCount}][location]" value="${location}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Start Date *</label>
                    <input type="date" class="form-control" name="experiences[${experienceCount}][start_date]" value="${startDate}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control" name="experiences[${experienceCount}][end_date]" value="${endDate}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="experiences[${experienceCount}][description]" rows="3">${description}</textarea>
                </div>
                <div class="col-md-12">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="experiences[${experienceCount}][is_current]" value="1" ${isCurrent ? 'checked' : ''}>
                        <label class="form-check-label">Current Position</label>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.getElementById('experienceContainer').insertAdjacentHTML('beforeend', html);
    experienceCount++;
}

function addSkill(name = '', proficiency = 'intermediate', category = '') {
    const html = `
        <div class="dynamic-item" id="skill-${skillCount}">
            <button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeItem('skill-${skillCount}')">
                <i class="fas fa-times"></i>
            </button>
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label">Skill Name *</label>
                    <input type="text" class="form-control" name="skills[${skillCount}][name]" value="${name}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Proficiency *</label>
                    <select class="form-control" name="skills[${skillCount}][proficiency]" required>
                        <option value="beginner" ${proficiency === 'beginner' ? 'selected' : ''}>Beginner</option>
                        <option value="intermediate" ${proficiency === 'intermediate' ? 'selected' : ''}>Intermediate</option>
                        <option value="advanced" ${proficiency === 'advanced' ? 'selected' : ''}>Advanced</option>
                        <option value="expert" ${proficiency === 'expert' ? 'selected' : ''}>Expert</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" class="form-control" name="skills[${skillCount}][category]" placeholder="e.g., Programming" value="${category}">
                </div>
            </div>
        </div>
    `;
    document.getElementById('skillsContainer').insertAdjacentHTML('beforeend', html);
    skillCount++;
}

function addProject(title = '', description = '', url = '', githubUrl = '') {
    const html = `
        <div class="dynamic-item" id="project-${projectCount}">
            <button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeItem('project-${projectCount}')">
                <i class="fas fa-times"></i>
            </button>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Project Title *</label>
                    <input type="text" class="form-control" name="projects[${projectCount}][title]" value="${title}" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="projects[${projectCount}][description]" rows="3" required>${description}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Project URL</label>
                    <input type="url" class="form-control" name="projects[${projectCount}][url]" value="${url}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">GitHub URL</label>
                    <input type="url" class="form-control" name="projects[${projectCount}][github_url]" value="${githubUrl}">
                </div>
            </div>
        </div>
    `;
    document.getElementById('projectsContainer').insertAdjacentHTML('beforeend', html);
    projectCount++;
}

function removeItem(id) {
    document.getElementById(id).remove();
}
</script>
@endsection
