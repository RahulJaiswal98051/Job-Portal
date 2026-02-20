@extends('dashboard.includes.layout')
@section('content')
<!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Create Organization</h1>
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

   <section class="job-post section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h3 class="card-title mb-0 fs-4 fw-bold text-primary">
                            <i class="fas fa-building me-2"></i>Organization Information
                        </h3>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form method="post" action="{{ route('organizations.store') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row g-4">
                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Organization Name*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-university"></i></span>
                                            <input class="form-control" type="text" name="organization_name" placeholder="e.g. Acme Corp" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Address*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-map-marker-alt"></i></span>
                                            <input class="form-control" type="text" name="address" placeholder="123 Business St, City" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Website</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-globe"></i></span>
                                            <input class="form-control" type="url" name="website" placeholder="https://example.com">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Email*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" name="email" placeholder="contact@org.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Contact Phone*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-phone"></i></span>
                                            <input type="text" class="form-control" name="contact" placeholder="+1 234 567 890" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Industry Category</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-tag"></i></span>
                                            <input type="text" class="form-control" name="industry_category" placeholder="e.g. Technology, Health">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Organization Description*</label>
                                        <textarea name="description" class="form-control" rows="4" placeholder="Describe your organization's mission and goals..." required></textarea>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="upload-box p-4 border rounded-3 bg-light text-center">
                                        <label for="img" class="form-label d-block fw-bold text-dark mb-2">
                                            <i class="fas fa-cloud-upload-alt fa-2x text-primary d-block mb-2"></i>
                                            Upload Organization Logo
                                        </label>
                                        <input type="file" id="img" name="logo" accept="image/*" class="form-control" required>
                                        <small class="text-muted mt-2 d-block">Maximum file size: 2 MB (JPG, PNG)</small>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check custom-checkbox">
                                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                                        <label class="form-check-label text-muted" for="terms">
                                            By clicking checkbox, you agree to our 
                                            <a href="#" class="text-decoration-none text-primary fw-semibold">Terms & Conditions</a> 
                                            and <a href="#" class="text-decoration-none text-primary fw-semibold">Privacy Policy.</a>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 text-end mt-4">
                                    <button class="btn btn-primary btn-lg px-5 shadow-sm" type="submit">
                                        <i class="fas fa-plus-circle me-2"></i>Create Organization
                                    </button>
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