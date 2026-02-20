@extends('dashboard.includes.layout')
@section('content')
<!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Edit Department</h1>
                        <p>Business plan draws on a wide range of knowledge from different business<br> disciplines.
                            Business draws on a wide range of different business .</p>
                    </div>
                    <!-- <ul class="breadcrumb-nav">
                        <li><a href="index-2.html">Home</a></li>
                        <li><a href="news-standard.html">Blog</a></li>
                        <li>Post a Job</li>
                    </ul> -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="d-flex align-items-center mb-4 pb-2 border-bottom">
                            <div class="bg-light bg-opacity-10 p-3 rounded-3 me-3">
                                <i class="fas fa-sitemap fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0">Department Information</h3>
                                <small class="text-muted">Fill in the details below to Update department</small>
                            </div>
                        </div>

                        <form method="post" action="{{ route('departments.update', $department->department_id) }}" enctype="multipart/form-data" class="row g-3 needs-validation">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <label class="form-label fw-semibold text-secondary">
                                        <i class="fas fa-tag me-2"></i>Department Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           name="department_name" 
                                           class="form-control form-control-lg border-2 shadow-none" 
                                           placeholder="e.g. Marketing or Operations"
                                           required 
                                           value="{{ old('department_name', $department->department_name) }}">
                                </div>

                                <div class="col-12 mb-4">
                                    <label class="form-label fw-semibold text-secondary">
                                        <i class="fas fa-align-left me-2"></i>Department Description <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="description" 
                                              class="form-control border-2 shadow-none" 
                                              rows="4" 
                                              placeholder="Briefly describe the responsibilities of this department..."
                                              required>{{ old('description', $department->description) }}</textarea>
                                </div>

                                <div class="col-12 mb-4">
                                    <label class="form-label fw-semibold text-secondary">
                                        <i class="fas fa-image me-2"></i>Department Logo
                                    </label>
                                    <div class="p-3 border border-2 border-dashed rounded-3 bg-light text-center">
                                        <input type="file" 
                                               id="img" 
                                               name="department_logo" 
                                               class="form-control" 
                                               accept="image/*" 
                                               value="{{ old('department_logo', $department->department_logo) }}">
                                        <div class="form-text mt-2">
                                            <i class="fas fa-info-circle"></i> Max file size: 2 MB. Recommended formate= PNG,JPG,JPEG.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mb-4">
                                    <div class="form-check border p-3 rounded-3 bg-light bg-opacity-50">
                                        <input type="checkbox" class="form-check-input ms-0" id="terms" name="terms" required checked>
                                        <label class="form-check-label ms-2" for="terms">
                                            I agree to the <a href="#" class="text-primary text-decoration-none fw-bold">Terms & Conditions</a> 
                                            and <a href="#" class="text-primary text-decoration-none fw-bold">Privacy Policy</a>.
                                        </label>
                                    </div>
                                </div>

                                
                                 <div class="col-lg-12">
                                        <button class="btn btn-primary btn-lg w-100 shadow-sm" type="submit">
                                            <i class="fa-solid fa-plus"></i> Update Department
                                        </button>
                                    </div>     
                                     
                                
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection