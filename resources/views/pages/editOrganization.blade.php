@extends('dashboard.includes.layout')
@section('content')

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Edit Organization</h1>
                    <p>Update organization information below</p>
                </div>
            </div>
        </div>
    </div>
</div>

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
                        <form action="{{ route('organizations.update', $organization->organization_id) }}" 
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">

                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold">Organization Name*</label>
                                    <input class="form-control" type="text" name="organization_name"
                                           value="{{ old('organization_name', $organization->organization_name) }}" required>
                                </div>

                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold">Address*</label>
                                    <input class="form-control" type="text" name="address"
                                           value="{{ old('address', $organization->address) }}" required>
                                </div>

                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold">Website</label>
                                    <input class="form-control" type="text" name="website"
                                           value="{{ old('website', $organization->website) }}">
                                </div>

                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold">Email*</label>
                                    <input type="email" class="form-control" name="email"
                                           value="{{ old('email', $organization->email) }}" required>
                                </div>

                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold">Contact Phone*</label>
                                    <input type="text" class="form-control" name="contact"
                                           value="{{ old('contact', $organization->contact) }}" required>
                                </div>

                                <div class="col-lg-6">
                                    <label class="form-label fw-semibold">Industry Category</label>
                                    <input type="text" class="form-control" name="industry_category"
                                           value="{{ old('industry_category', $organization->industry_category) }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Organization Description*</label>
                                    <textarea name="description" class="form-control" rows="4" required>{{ old('description', $organization->description) }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold d-block">Logo</label>

                                    @if($organization->logo)
                                        <img src="{{ asset('storage/organizations/'.$organization->logo) }}" 
                                             width="120" class="img-thumbnail mb-2">
                                    @endif

                                    <input type="file" name="logo" accept="image/*" class="form-control">
                                    <small class="text-muted">Upload only if you want to change.</small>
                                </div>

                                <div class="col-12 text-end mt-4">
                                    <button class="btn btn-primary btn-lg px-5 shadow-sm" type="submit">
                                        <i class="fas fa-sync-alt me-2"></i>Update Organization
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
