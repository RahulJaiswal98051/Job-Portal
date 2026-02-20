<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Application;
use App\Models\User;
use App\Model\jobs;

use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationStatusUpdated;

class ApplicantController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $jobs = Job::paginate(6);
        return view('dashboard.User.applicant', compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = auth()->user();

        $query = Application::with(['job', 'resume','resume.skills','resume.projects']);

        if ($user->role === 'Admin') {
            // Admin sees all applications in their organization
            $query->where('organization_id', $user->organization_id);
        } elseif ($user->role === 'Hiring Manager') {
            // Hiring manager sees applications in their department
            $query->where('department_id', $user->department_id);
         } 
         //else {
        //     // Role other than admin or hiring manager sees their own applications
        //     $query->where('department_id', $user->department_id);
        // }

        $candidates = $query->paginate(6);
        return view('dashboard.Manager.application', compact('candidates'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:applied,shortlisted,interview,offer,rejected,hired'
        ]);

        $application = Application::findOrFail($id);
        $oldStatus = $application->status;
        $newStatus = $request->input('status');

        $application->status = $newStatus;
        $application->save();

        // Send Email Notification
        if ($oldStatus !== $newStatus) {
            $applicantName = $application->resume ? $application->resume->full_name : $application->user->name;
            $applicantEmail = $application->resume ? $application->resume->email : $application->user->email;
            $jobTitle = $application->job->title;

            Mail::to($applicantEmail)->send(new ApplicationStatusUpdated($applicantName, $applicantEmail, $oldStatus, $newStatus, $jobTitle));
        }

        return redirect()->back()->with('success', 'Status updated and applicant notified successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
