@extends('dashboard.includes.layout')
@section('content')

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Post a Job</h1>
                    <p>Fill in the details below to post a new job opening.</p>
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
                            <h3 class="title mb-4"><i class="fas fa-briefcase me-2 text-primary"></i>Job Information</h3>
                            
                            <form method="post" action="{{ route('jobs.store') }}" enctype="multipart/form-data" class="job-form">
                            @csrf


                                <div class="row">
                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Job title*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-heading text-muted"></i></span>
                                            <input class="form-control" type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. Senior Web Developer">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Website*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-globe text-muted"></i></span>
                                            <input class="form-control" type="url" name="website" required value="{{ old('website') }}" placeholder="https://example.com">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Category</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-layer-group text-muted"></i></span>
                                            <select class="form-select" name="category">
                                                <option value="UX/UI Designer">UX/UI Designer</option>
                                                <option value="Web Developer">Web Developer</option>
                                                <option value="Web Designer">Web Designer</option>
                                                <option value="Software Developer">Software Developer</option>
                                                <option value="SEO">SEO</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Job Type*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-clock text-muted"></i></span>
                                            <select class="form-select" name="job_type">
                                                <option value="Full Time">Full Time</option>
                                                <option value="Part Time">Part Time</option>
                                                <option value="Contract">Contract</option>
                                                <option value="Internship">Internship</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="f orm-label fw-bold">Department*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-building text-muted"></i></span>
                                            <select class="form-select" name="department_id" required>
                                                <option value="">Select Department</option>
                                                @foreach($departments as $department)
                                                    <option value="{{ $department->department_id }}">{{ $department->department_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 mb-3">
                                        <label class="form-label fw-bold">General Job Description*</label>
                                        <textarea class="form-control" name="job_description" rows="3" required placeholder="Describe the overall role...">{{ old('job_description') }}</textarea>
                                    </div>

                                    <div class="col-lg-12 mb-4">
                                        <label class="form-label fw-bold text-primary">Required Skills*</label>
                                        <div id="skills-container">
                                            <div class="input-group mb-2 repeater-item">
                                                <span class="input-group-text bg-white"><i class="fas fa-check-circle text-success"></i></span>
                                                <input type="text" name="skills[]" class="form-control" placeholder="Enter a required skill" required>
                                                <button type="button" class="btn btn-outline-danger" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addGenericItem('skills-container', 'skills[]')">
                                            <i class="fas fa-plus me-1"></i> Add Skills
                                        </button>
                                    </div>

                                    <div class="col-lg-12 mb-4">
                                        <label class="form-label fw-bold text-primary">Education Requirements*</label>
                                        <div id="edu-container">
                                            <div class="input-group mb-2 repeater-item">
                                                <span class="input-group-text bg-white"><i class="fas fa-graduation-cap text-info"></i></span>
                                                <input type="text" name="education[]" class="form-control" placeholder="e.g. Bachelor in CS" required>
                                                <button type="button" class="btn btn-outline-danger" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addGenericItem('edu-container', 'education[]')">
                                            <i class="fas fa-plus me-1"></i> Add Education Requirement
                                        </button>
                                    </div>

                                    <div class="col-lg-12 mb-4">
                                        <label class="form-label fw-bold text-primary">Experience Requirements*</label>
                                        <div id="exp-container">
                                            <div class="input-group mb-2 repeater-item">
                                                <span class="input-group-text bg-white"><i class="fas fa-briefcase text-warning"></i></span>
                                                <input type="text" name="experience[]" class="form-control" placeholder="e.g. 3 years in PHP" required>
                                                <button type="button" class="btn btn-outline-danger" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addGenericItem('exp-container', 'experience[]')">
                                            <i class="fas fa-plus me-1"></i> Add Experience Requirement
                                        </button>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Vacancy*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-users text-muted"></i></span>
                                            <input type="number" class="form-control" name="vacancy" required value="{{ old('vacancy') }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Salary (Optional)</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-money-bill-wave text-muted"></i></span>
                                            <input type="number" class="form-control" name="salary" value="{{ old('salary') }}" placeholder="Monthly Salary">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Location</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                            <input type="text" class="form-control" name="location" required value="{{ old('location') }}" placeholder="City, Country">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6 mb-3">
                                        <label class="form-label fw-bold">Application Deadline*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                                            <input type="date" class="form-control" name="deadline" required value="{{ old('deadline') }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-12 mb-4">
                                        <div class="p-3 border rounded bg-light">
                                            <label class="form-label fw-bold"><i class="fas fa-image me-2"></i>Company Logo</label>
                                            <input type="file" class="form-control" name="job_logo" accept="image/*" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <button class="btn btn-primary btn-lg w-100 shadow-sm" type="submit">
                                            <i class="fas fa-paper-plane me-2"></i> Post Job Now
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