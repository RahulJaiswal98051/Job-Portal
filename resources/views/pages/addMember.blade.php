@extends('dashboard.includes.layout')

@section('content')
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">{{ isset($member) ? 'Update Member' : 'Create Member' }}</h1>
                    <p>{{ isset($member) ? 'Edit the details of an existing team member.' : 'Add a new team member and assign their specific role.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas {{ isset($member) ? 'fa-user-edit' : 'fa-user-plus' }} me-2"></i>
                        Member Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ isset($member) ? route('members.update', $member->id) : route('members.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($member))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $member->name ?? '') }}" placeholder="John Doe" required>
                                </div>
                                @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $member->email ?? '') }}" placeholder="example@mail.com" required>
                                </div>
                                @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            @if(!isset($member))
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                </div>
                                @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            @endif
                            @if(auth()->user()->role == 'Admin')
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Department</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                                    <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                        <option value="">Select Department</option>
                                        @foreach($departments ?? [] as $dept)
                                            <option value="{{ $dept->department_id }}" {{ old('department_id', $member->department_id ?? '') == $dept->department_id ? 'selected' : '' }}>{{ $dept->department_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('department_id') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            @endif
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Assign Role</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                                    <select name="role" class="form-select @error('role') is-invalid @enderror">
                                        <option value="Recruiter" {{ old('role', $member->role ?? '') == 'Recruiter' ? 'selected' : '' }}>Recruiter</option>
                                        <option value="Hiring Manager" {{ old('role', $member->role ?? '') == 'Hiring Manager' ? 'selected' : '' }}>Hiring Manager</option>
                                        <option value="HR" {{ old('role', $member->role ?? '') == 'HR' ? 'selected' : '' }}>HR</option>
                                        @if(auth()->user()->role == 'Admin')
                                            <option value="Admin" {{ old('role', $member->role ?? '') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                        @endif
                                    </select>
                                </div>
                                @error('role') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block fw-bold">Gender</label>
                                <div class="mt-2">
                                    @foreach(['male', 'female', 'other'] as $genderOption)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" value="{{ $genderOption }}" 
                                                {{ old('gender', $member->gender ?? 'male') == $genderOption ? 'checked' : '' }}>
                                            <label class="form-check-label">{{ ucfirst($genderOption) }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Profile Image</label>
                                @if(isset($member->profile))
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/profile/' . $member->profile) }}"
                                             alt="Profile Preview"
                                             class="img-thumbnail"
                                             style="height: 50px; width: 50px; object-fit: cover;">
                                    </div>
                                @endif

                                <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror">
                                <div class="form-text">Accepted: JPG, PNG, GIF (Max 2MB)</div>
                                @error('profile_image') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('members.index') }}" class="btn btn-light border px-4">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> {{ isset($member) ? 'Update Member' : 'Create Member' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection