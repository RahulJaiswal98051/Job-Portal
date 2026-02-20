@extends('layouts.admin')
@section('content')

<!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Assign Admin</h1>
                        <p>Assign an admin user to an organization.</p>
                    </div>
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
                            <i class="fas fa-user-shield me-2"></i>Admin Information
                        </h3>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form method="post" action="{{ route('organizations.storeAdmin') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row g-4">
                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Name*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-user"></i></span>
                                            <input class="form-control" type="text" name="name" placeholder="Enter admin name" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Email*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" name="email" placeholder="admin@example.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Password*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-lock"></i></span>
                                            <input class="form-control" type="password" name="password" placeholder="Enter password" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold"> Confirm Password*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-lock"></i></span>
                                            <input class="form-control" type="password" name="confirm_password" placeholder="Confirm password" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Gender*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-venus-mars"></i></span>
                                            <select class="form-select" name="gender" required>
                                                <option value="">Select Gender</option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Organization*</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-building"></i></span>
                                            <select class="form-select" name="organization_id" id="organization_id" required>
                                                <option value="">Select Organization</option>
                                                @foreach($organizations as $org)
                                                    <option value="{{ $org->organization_id }}">{{ $org->organization_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">Profile Image</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-muted"><i class="fas fa-image"></i></span>
                                            <input type="file" class="form-control" name="profile" accept="image/*">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 text-end mt-4">
                                    <a href="{{ route('organizations.index') }}" class="btn btn-secondary btn-lg px-5 me-2">
                                        <i class="fas fa-times-circle me-2"></i>Cancel
                                    </a>
                                    <button class="btn btn-primary btn-lg px-5 shadow-sm" type="submit">
                                        <i class="fas fa-plus-circle me-2"></i>Assign Admin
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
