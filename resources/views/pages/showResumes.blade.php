@extends('dashboard.includes.layout')

@section('content')

<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Your Resume</h1>
                    <p>Preview and download your professional resume</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0"><i class="fas fa-file-alt"></i> Resume Preview</h3>
                    <div>
                        <button onclick="downloadActiveResume()" class="btn btn-light btn-sm">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                    </div>
                </div>
            </div>

            <!-- Template Preview Tabs -->
            <ul class="nav nav-tabs mb-3" role="tablist" id="templateTabs">
                <li class="nav-item">
                    <button class="nav-link active" id="modern-tab-btn" data-bs-toggle="tab" data-toggle="tab" data-bs-target="#modern-tab" data-target="#modern-tab" type="button" role="tab" aria-controls="modern-tab" aria-selected="true" onclick="updateActiveTab('modern')" style="border-radius: 0;">
                        <i class="fas fa-rocket"></i> Modern Template
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="classic-tab-btn" data-bs-toggle="tab" data-toggle="tab" data-bs-target="#classic-tab" data-target="#classic-tab" type="button" role="tab" aria-controls="classic-tab" aria-selected="false" onclick="updateActiveTab('classic')" style="border-radius: 0;">
                        <i class="fas fa-file-alt"></i> Classic Template
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <!-- Modern Template Preview -->
                <div class="tab-pane fade show active" id="modern-tab" role="tabpanel" aria-labelledby="modern-tab-btn">
                    <div class="preview-container">
                        <iframe id="modern-iframe" src="{{ route('resumes.preview', ['resume' => $resume->id, 'template' => 'modern']) }}" title="Modern Resume"></iframe>
                    </div>
                </div>

                <!-- Classic Template Preview -->
                <div class="tab-pane fade" id="classic-tab" role="tabpanel" aria-labelledby="classic-tab-btn">
                    <div class="preview-container">
                        <iframe id="classic-iframe" src="{{ route('resumes.preview', ['resume' => $resume->id, 'template' => 'classic']) }}" title="Classic Resume"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .preview-container iframe {
        width: 100%;
        height: 1150px; /* A4 Ratio approx */
        border: 1px solid #e0e0e0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-radius: 4px;
        background: #555; /* Dark background to make the white resume pop */
    }
</style>

<script>
    function downloadActiveResume() {
        // Determine which tab is active
        const modernTab = document.getElementById('modern-tab');
        const classicTab = document.getElementById('classic-tab');
        
        let activeIframeId = '';
        
        // Check visibility or class
        if (modernTab.classList.contains('active')) {
            activeIframeId = 'modern-iframe';
        } else if (classicTab.classList.contains('active')) {
            activeIframeId = 'classic-iframe';
        }
        
        if (activeIframeId) {
            const iframe = document.getElementById(activeIframeId);
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } else {
                alert('Resume content is not ready yet. Please wait a moment.');
            }
        }
    }
    
    // Optional: Keep track of active tab in case BS classes lag
    let activeTabName = 'modern';
    function updateActiveTab(name) {
        activeTabName = name;
    }
</script>

@endsection