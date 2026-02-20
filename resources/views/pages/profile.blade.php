@extends('dashboard.includes.layout')

@section('content')
@if(auth()->user()->role != 'Admin' || auth()->user()->role != 'Super Admin')
<!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        {{-- <h1 class="page-title">Edit Profile</h1>
                        <p>Update your personal information and profile picture</p> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

        <main>
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-header text-center">
                                <h4 class="mb-0">Edit Profile</h4>
                            </div>
                            <div class="card-body">
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <p>{{ $message }}</p>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Profile Image Preview -->
                                    <div class="text-center mb-4">
                                        @if($user->profile)
                                            <img src="{{ asset('storage/profile/' . $user->profile) }}" 
                                                 alt="Profile" 
                                                 class="rounded-circle"
                                                 style="width: 120px; height: 120px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center"
                                                 style="width: 120px; height: 120px;">
                                                <i class="fas fa-user text-white" style="font-size: 48px;"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                                        <small class="text-muted">Email cannot be changed</small>
                                    </div>

                                    <label>Gender</label>
                                    <select class="form-select mt-3" name="gender" required>
                                        <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ $user->gender == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>

                                    <div class="mb-3 mt-3">
                                        <label for="profile" class="form-label">Profile Image</label>
                                        <input type="file" id="profile" name="profile" class="form-control @error('profile') is-invalid @enderror" accept="image/*">
                                        @error('profile')
                                            <div class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                        <div class="form-text">Accepted: JPG, PNG, GIF, SVG (Max 2MB)</div>
                                    </div>

                                    <div class="d-grid gap-2 mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            Update Profile
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

@endsection
