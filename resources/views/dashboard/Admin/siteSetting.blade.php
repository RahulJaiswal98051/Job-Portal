@extends('layouts.admin')
@section('content')

    <!-- Start Dashboard Section -->
    <section class="dashboard-section section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Title -->
                    <div class="section-title">
                        <h2>Site Settings</h2>
                        <p>Manage your site settings and preferences</p>
                    </div>
                    <!-- End Section Title -->
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-8 col-12">
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h3>General Settings</h3>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            <form action="{{ route('site-settings') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-4">
                                    <label for="site_name" class="form-label">Site Name </label>
                                    <input type="text" 
                                           class="form-control @error('site_logo') is-invalid @enderror" 
                                           id="site_name" 
                                           name="site_name" 
                                           value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                                           placeholder="Select logo">
                                           @error('site_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group mb-4">
                                    <label for="site_logo" class="form-label">Site Logo </label>
                                    <input type="file" 
                                           class="form-control @error('site_logo') is-invalid @enderror" 
                                           id="site_logo" 
                                           name="site_logo" 
                                           value="{{ old('site_logo', $settings['site_logo'] ?? '') }}"
                                           placeholder="Select logo"
                                           accept="image/*"
                                           onchange="previewLogo(event)">
                                           @error('site_logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">Maximum file size: 2 MB (JPG, JPEG, PNG, SVG, GIF)</small>
                                </div>
                                
                                <!-- Logo Preview Section -->
                                <div class="form-group mb-4">
                                    <label class="form-label">Logo Preview</label>
                                    <div class="logo-preview-container p-3 border rounded bg-light">
                                        <!-- Current Logo Preview -->
                                        @if(!empty($settings['site_logo']))
                                            <div class="current-logo mb-3">
                                                <p class="text-muted mb-2">Current Logo:</p>
                                                <img src="{{ asset('storage/siteLogo/' . $settings['site_logo']) }}" 
                                                     alt="Current Logo" 
                                                     class="img-thumbnail" 
                                                     style="max-height: 150px; max-width: 250px;">
                                            </div>
                                        @endif
                                        
                                        <!-- New Logo Preview (shown when selecting a new file) -->
                                        <div class="new-logo-preview" id="newLogoPreview" style="display: none;">
                                            <p class="text-muted mb-2">New Logo Preview:</p>
                                            <img id="logoPreviewImg" 
                                                 src="" 
                                                 alt="Logo Preview" 
                                                 class="img-thumbnail" 
                                                 style="max-height: 150px; max-width: 250px;">
                                        </div>
                                        
                                        <!-- No Logo State -->
                                        @if(empty($settings['site_logo']))
                                            <div class="no-logo-message" id="noLogoMessage">
                                                <p class="text-muted mb-0">No logo uploaded yet. Upload a logo to see preview.</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $settings['email'] ?? '') }}"
                                           placeholder="Enter email address">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group mb-4">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              id="address" 
                                              name="address" 
                                              rows="3"
                                              placeholder="Enter address">{{ old('address', $settings['address'] ?? '') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label for="contact" class="form-label">Contact Number</label>
                                    <input type="text" 
                                           class="form-control @error('contact') is-invalid @enderror" 
                                           id="contact" 
                                           name="contact" 
                                           value="{{ old('contact', $settings['contact'] ?? '') }}"
                                           placeholder="Enter contact number">
                                    @error('contact')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <hr class="my-4">
                                <h4 class="mb-3">Social Media Links</h4>

                                <div class="form-group mb-4">
                                    <label for="facebook" class="form-label">
                                        <i class="lni lni-facebook-original"></i> Facebook
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="lni lni-link"></i></span>
                                        <input type="url" 
                                               class="form-control @error('facebook') is-invalid @enderror" 
                                               id="facebook" 
                                               name="facebook" 
                                               value="{{ old('facebook', $settings['facebook'] ?? '') }}"
                                               placeholder="https://facebook.com/yourpage">
                                    </div>
                                    @error('facebook')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label for="twitter" class="form-label">
                                        <i class="lni lni-twitter-original"></i> Twitter
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="lni lni-link"></i></span>
                                        <input type="url" 
                                               class="form-control @error('twitter') is-invalid @enderror" 
                                               id="twitter" 
                                               name="twitter" 
                                               value="{{ old('twitter', $settings['twitter'] ?? '') }}"
                                               placeholder="https://twitter.com/yourhandle">
                                    </div>
                                    @error('twitter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label for="instagram" class="form-label">
                                        <i class="lni lni-instagram"></i> Instagram
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="lni lni-link"></i></span>
                                        <input type="url" 
                                               class="form-control @error('instagram') is-invalid @enderror" 
                                               id="instagram" 
                                               name="instagram" 
                                               value="{{ old('instagram', $settings['instagram'] ?? '') }}"
                                               placeholder="https://instagram.com/yourpage">
                                    </div>
                                    @error('instagram')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label for="linkedin" class="form-label">
                                        <i class="lni lni-linkedin-original"></i> LinkedIn
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="lni lni-link"></i></span>
                                        <input type="url" 
                                               class="form-control @error('linkedin') is-invalid @enderror" 
                                               id="linkedin" 
                                               name="linkedin" 
                                               value="{{ old('linkedin', $settings['linkedin'] ?? '') }}"
                                               placeholder="https://linkedin.com/company/yourcompany">
                                    </div>
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="lni lni-save"></i> Save Settings
                                    </button>
                                    <a href="{{ route('admin') }}" class="btn btn-secondary ms-2">
                                        <i class="lni lni-arrow-left"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
               
            </div>
        </div>
    </section>
    <!-- End Dashboard Section -->

@endsection
