<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\BookMarkController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ForgotPasswoerdController;
use App\Http\Controllers\SiteSettingController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.login');  //home page need  to add
});

// Authentication Routes
Route::get('/login', [UserController::class, 'login'])->name('login')->middleware('guest');
Route::post('/loginSubmit', [UserController::class, 'loginSubmit'])->name('loginSubmit')->middleware('guest');
Route::get('/register', [UserController::class, 'register'])->name('register')->middleware('guest');
Route::post('/register', [UserController::class, 'store'])->name('register')->middleware('guest');

// Profile
Route::get('/profile', [UserController::class, 'editProfile'])
    ->name('profile.edit')
    ->middleware(['auth']);
Route::put('/profile', [UserController::class, 'updateProfile'])
    ->name('profile.update')
    ->middleware(['auth']);

Route::get('/logout', [UserController::class, 'logout'])
    ->name('logout')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,HR,Recruiter,Hiring Manager,Applicant']);

// Socialite Authentication
Route::get('/auth/google', [UserController::class, 'googlelogin'])->name('auth.google');
Route::get('/auth/google/callback', [UserController::class, 'googleAuthentication'])->name('auth.google.callback');

// Reset Password
Route::get('/forgot-password', [ForgotPasswoerdController::class, 'forgotPassword'])->name('forgot-password')->middleware('guest');
Route::post('/forgot-passwordSubmit', [ForgotPasswoerdController::class, 'forgotPasswordSubmit'])->name('forgot-passwordSubmit')->middleware('guest');
Route::get('/reset-password/{token}', [ForgotPasswoerdController::class, 'resetPassword'])->name('reset-password')->middleware('guest');
Route::post('/reset-password', [ForgotPasswoerdController::class, 'resetPasswordSubmit'])->name('reset-passwordSubmit')->middleware('guest');

// Site Settings
Route::get('/site-settings', [SiteSettingController::class, 'siteSettings'])->name('site-settings')->middleware('auth','accessibilityCheck:Super Admin');
Route::post('/site-settings', [SiteSettingController::class, 'siteSettingsSubmit'])->name('site-settings')->middleware('auth','accessibilityCheck:Super Admin');
 


// Dashboards

Route::get('/SuperAdmin', function() { return view('dashboard.Admin.admin'); })
    ->name('Superadmin')
    ->middleware(['auth','accessibilityCheck:Super Admin']);

Route::resource('applicants', ApplicantController::class)
    ->except(['show', 'update']) 
    ->middleware(['auth', 'accessibilityCheck:Applicant']);

Route::get('/admin', function() { return view('dashboard.Admin.admin'); })
    ->name('admin')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin']);
Route::get('/hr', function() { 
    return view('dashboard.hr'); })
    ->name('hr')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,HR']);
Route::get('/recruiter', function() { return view('dashboard.recruiter'); })
    ->name('recruiter')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,Recruiter']);
Route::get('/hiring_manager', function() { return view('dashboard.Manager.hiringManager'); })
    ->name('hiringManager')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,Hiring Manager']);


// Jobs
Route::get('jobs', [JobController::class, 'index'])
    ->name('jobs.index')
    ->middleware(['auth', 'accessibilityCheck:Super Admin,Admin,Hiring Manager,Applicant']);
Route::get('jobs/edit/{job}', [JobController::class, 'edit'])
    ->name('jobs.edit')
    ->middleware(['auth', 'accessibilityCheck:Super Admin,Admin,Hiring Manager']);
Route::resource('jobs', JobController::class)
    ->except(['index','show','edit'])
    ->middleware(['auth', 'accessibilityCheck:Super Admin,Admin,Hiring Manager']);
Route::get('jobs/{job}/apply', [JobController::class, 'selectResume'])
    ->name('jobs.selectResume')
    ->middleware(['auth', 'accessibilityCheck:Applicant']);
Route::post('jobs/{job}/apply', [JobController::class, 'applyWithResume'])
    ->name('jobs.apply')
    ->middleware(['auth', 'accessibilityCheck:Applicant']);

 // Bookmarked jobs    
Route::get('jobs/bookmark', [BookMarkController::class, 'index'])   // bookmarked jobs show to user
    ->name('jobs.bookmark')
    ->middleware(['auth', 'accessibilityCheck:Applicant']);
Route::post('jobs/bookmark/{job}', [BookMarkController::class, 'store'])
    ->name('jobs.bookmark.store')
    ->middleware(['auth', 'accessibilityCheck:Applicant']);
Route::get('jobs/{job}', [JobController::class, 'show'])
    ->name('jobs.show')
    ->middleware(['auth', 'accessibilityCheck:Super Admin,Admin,Hiring Manager,Applicant']);
Route::delete('jobs/bookmark/{bookmark}', [BookMarkController::class, 'destroy'])
    ->name('jobs.unbookmark')
    ->middleware(['auth', 'accessibilityCheck:Applicant']);

// Admin assignment to organization
Route::get('organizations/create-admin', [OrganizationController::class, 'createAdmin'])
    ->name('organizations.createAdmin')
    ->middleware(['auth','accessibilityCheck:Super Admin']);

Route::post('organizations/store-admin', [OrganizationController::class, 'storeAdmin'])
    ->name('organizations.storeAdmin')
    ->middleware(['auth','accessibilityCheck:Super Admin']);

//  organizations
Route::resource('organizations', OrganizationController::class)
    ->middleware(['auth','accessibilityCheck:Super Admin']);

// departmants
Route::resource('departments', DepartmentController::class)
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin']);
    
// memers
Route::resource('members', MemberController::class)
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,Hiring Manager']);


// Resumes
Route::resource('resumes', ResumeController::class)
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,HR,Recruiter,Hiring Manager,Applicant']);
Route::get('resumes/{resume}/download/pdf/{template}', [ResumeController::class, 'downloadPDF'])
    ->name('resumes.download.pdf')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,HR,Recruiter,Hiring Manager,Applicant']);
Route::get('resumes/{resume}/preview/{template}', [ResumeController::class, 'preview'])
    ->name('resumes.preview')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,HR,Recruiter,Hiring Manager,Applicant']);
Route::get('resumeslist', [ResumeController::class, 'showResumeList'])
    ->name('resumeslist')
    ->middleware(['auth','accessibilityCheck:Applicant']);

    
// show applications to manage the applications
Route::get('applicants/{applicant}', [ApplicantController::class, 'show'])
    ->name('applicants.show')
    ->middleware(['auth', 'accessibilityCheck:Super Admin,Admin,HR,Recruiter,Hiring Manager']);
Route::put('applicants/{applicant}', [ApplicantController::class, 'update'])
    ->name('applicants.update')
    ->middleware(['auth', 'accessibilityCheck:Super Admin,Admin,HR,Recruiter,Hiring Manager']);



// Unauthorized Error Pages
Route::get('/unauthorized', function() { return view('pages.unauthorized'); })
    ->name('unauthorized')
    ->middleware(['auth','accessibilityCheck:Super Admin,Admin,HR,Recruiter,Hiring Manager,Applicant']);
