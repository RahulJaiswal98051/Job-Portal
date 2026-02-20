@extends('dashboard.includes.layout')

@section('content')

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Edit Job</h1>
                    <p>Update the details below to modify this job posting.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="job-post section">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1 col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <div class="job-information">
                            <h3 class="title mb-4">
                                <i class="fas fa-edit me-2 text-primary"></i>Edit Job Information
                            </h3>
                            @if ($errors->any())
                            <div class="alert alert-danger">
                            <ul class="mb-0">
                             @foreach ($errors->all() as $error)
                             <li>{{ $error }}</li>
                             @endforeach
                            </ul>
                            </div>
                            @endif

                            <form action="{{ route('jobs.update', $job->job_id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')


                                <div class="row">
                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Job title*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-heading text-muted"></i></span>
                                            <input class="form-control" type="text" name="title" required value="{{ old('title', $job->title) }}" placeholder="e.g. Senior Web Developer">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Website*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-globe text-muted"></i></span>
                                            <input class="form-control" type="url" name="website" required value="{{ old('website', $job->website) }}" placeholder="https://example.com">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Category</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-layer-group text-muted"></i></span>
                                            <select class="form-select" name="category">
                                                
                                                @foreach(['UX/UI Designer', 'Web Developer', 'Web Designer', 'Software Developer', 'SEO'] as $cat)
                                                    <option value="{{ $cat }}" {{ old('category', $job->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Job Type*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-clock text-muted"></i></span>
                                            <select class="form-select" name="job_type">
                                                @foreach(['Full Time', 'Part Time', 'Contract', 'Internship'] as $type)
                                                    <option value="{{ $type }}" {{ old('job_type', $job->job_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 mb-3">
                                        <label class="form-label fw-bold">General Job Description*</label>
                                        
                                        <textarea class="form-control" name="job_description" rows="3" required placeholder="Describe the overall role...">{{ old('job_description', $job->job_description) }}</textarea>
                                    </div>

                                    
                                    <div class="col-lg-12 mb-4">
                                        <label class="form-label fw-bold text-primary">Required Skills*</label>
                                        <div id="skills-container">
                                            @php
                                                $currSkills = old('skills', $job->skills ?? []);
                                                if(empty($currSkills)) $currSkills = [''];
                                            @endphp

                                            @foreach($currSkills as $skill)
                                            <div class="input-group mb-2 repeater-item">
                                                <span class="input-group-text bg-white"><i class="fas fa-check-circle text-success"></i></span>
                                                <input type="text" name="skills[]" class="form-control" value="{{ $skill }}" placeholder="Enter a required skill" required>
                                                <button type="button" class="btn btn-outline-danger" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                                            </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addGenericItem('skills-container', 'skills[]')">
                                            <i class="fas fa-plus me-1"></i> Add Skills
                                        </button>
                                    </div>
                                    <div class="col-lg-12 mb-4">
                                        <label class="form-label fw-bold text-primary">Education Requirements*</label>
                                        <div id="edu-container">
                                            @php
                                                $currEdu = old('education', $job->education ?? []);
                                                if(empty($currEdu)) $currEdu = [''];
                                            @endphp
                                            
                                            @foreach($currEdu as $edu)
                                            <div class="input-group mb-2 repeater-item">
                                                <span class="input-group-text bg-white"><i class="fas fa-graduation-cap text-info"></i></span>
                                                <input type="text" name="education[]" class="form-control" value="{{ $edu }}" placeholder="e.g. Bachelor in CS" required>
                                                <button type="button" class="btn btn-outline-danger" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                                            </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addGenericItem('edu-container', 'education[]')">
                                            <i class="fas fa-plus me-1"></i> Add Education Requirement
                                        </button>
                                    </div>

                                    <div class="col-lg-12 mb-4">
                                        <label class="form-label fw-bold text-primary">Experience Requirements*</label>
                                        <div id="exp-container">
                                            @php
                                                $currExp = old('experience', $job->experience ?? []);
                                                if(empty($currExp)) $currExp = [''];
                                            @endphp

                                            @foreach($currExp as $exp)
                                            <div class="input-group mb-2 repeater-item">
                                                <span class="input-group-text bg-white"><i class="fas fa-briefcase text-warning"></i></span>
                                                <input type="text" name="experience[]" class="form-control" value="{{ $exp }}" placeholder="e.g. 3 years in PHP" required>
                                                <button type="button" class="btn btn-outline-danger" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                                            </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addGenericItem('exp-container', 'experience[]')">
                                            <i class="fas fa-plus me-1"></i> Add Experience Requirement
                                        </button>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Vacancy*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-users text-muted"></i></span>
                                            <input type="number" class="form-control" name="vacancy" required value="{{ old('vacancy', $job->vacancy) }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Salary (Optional)</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-money-bill-wave text-muted"></i></span>
                                            <input type="number" class="form-control" name="salary" value="{{ old('salary', $job->salary) }}" placeholder="Monthly Salary">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Location</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                            <input type="text" class="form-control" name="location" required value="{{ old('location', $job->location) }}" placeholder="City, Country">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Application Deadline*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                                           <input type="date" class="form-control" name="deadline"  required
                                        value="{{ old('deadline', \Carbon\Carbon::parse($job->deadline)->format('Y-m-d')) }}">

                                        </div>
                                    </div>

                                    <div class="col-lg-12 mb-4">
                                        <div class="p-3 border rounded bg-light">
                                            <label class="form-label fw-bold"><i class="fas fa-image me-2"></i>Company Logo</label>
                                            
                                            
                                            @if($job->job_logo)
                                                <div class="mb-2">
                                                    <img src="{{ asset('storage/jobs_logo/' . $job->job_logo) }}" alt="Current Logo" class="img-thumbnail" style="max-height: 100px;">
                                                    <small class="d-block text-muted">Current Logo</small>
                                                </div>
                                            @endif

                                            <input type="file" class="form-control" name="job_logo" accept="image/*">
                                            <small class="text-muted">Leave empty to keep the current logo.</small>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <button class="btn btn-primary btn-lg w-100 shadow-sm" type="submit">
                                            <i class="fas fa-sync-alt me-2"></i> Update Job
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
function addGenericItem(containerId, inputName) {
    const container = document.getElementById(containerId);
    
    let icon = 'fa-check-circle text-success';
    if(containerId === 'edu-container') icon = 'fa-graduation-cap text-info';
    if(containerId === 'exp-container') icon = 'fa-briefcase text-warning';

    const newItem = document.createElement('div');
    newItem.classList.add('input-group', 'mb-2', 'repeater-item');

    newItem.innerHTML = `
        <span class="input-group-text bg-white"><i class="fas ${icon}"></i></span>
        <input type="text" name="${inputName}" class="form-control" placeholder="Enter details..." required>
        <button type="button" class="btn btn-outline-danger" onclick="removeItem(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;

    container.appendChild(newItem);
}

function removeItem(button) {
    const item = button.closest('.repeater-item');
    const container = item.parentElement;
    
    if (container.querySelectorAll('.repeater-item').length > 1) {
        item.remove();
    } else {
        alert("At least one entry is required for this section.");
    }
}
</script>

@endsection