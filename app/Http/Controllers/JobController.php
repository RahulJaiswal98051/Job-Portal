<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Job;
use App\Models\Application;
use App\Models\Resume;
use App\Models\Department;
use function Symfony\Component\String\u;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'Applicant') {
            $jobs = Job::where('deadline', '>', now())->
            orderBy('created_at', 'desc')->get();
        } elseif ($user->role === 'Admin') {
            $jobs = Job::where('organization_id', $user->organization_id)
                       ->where('deadline', '>', now())->
                       orderBy('created_at', 'desc')->get();
        } else {
            $jobs = Job::where('organization_id', $user->organization_id)
                       ->where('department_id', $user->department_id)
                       ->where('deadline', '>', now())->
                       orderBy('created_at', 'desc')->get();
        }
        return view('pages.alljob', compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = auth()->user();
        
        // Get departments for admin's organization
        $departments = [];
        if ($user->organization_id) {
            $departments = Department::where('organization_id', $user->organization_id)
                ->orderBy('department_name', 'asc')
                ->get();
        }
        
        return view('pages.postjob', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $validated
     * @return \Illuminate\Http\RedirectResponse
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required',
        'website' => 'required|url',
        'category' => 'required',
        'department_id' => 'nullable|exists:departments,department_id',
        'job_type' => 'required',
        'job_description' => 'required',
        'skills' => 'required|array|min:1',
        'education' => 'required|array|min:1',
        'experience' => 'required|array|min:1',
        'vacancy' => 'required|numeric',
        'salary' => 'nullable|numeric',
        'location' => 'required',
        'deadline' => 'required|date',
        'job_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('job_logo') && $image = $request->file('job_logo')) {
        $filename = date('YmdHis') . "_" . $image->getClientOriginalName();
        $path = $image->storeAs('jobs_logo', $filename, 'public');
        $validated['job_logo'] = $filename;
    }

    $job = new Job();
    $job->title = $validated['title'];
    $job->website = $validated['website'];
    $job->category = $validated['category'];
    $job->job_type = $validated['job_type'];
    $job->job_description = $validated['job_description'];
    $job->skills = $validated['skills'];
    $job->education = $validated['education'];
    $job->experience = $validated['experience'];
    $job->vacancy = $validated['vacancy'];
    $job->salary = $validated['salary'];
    $job->location = $validated['location'];
    $job->deadline = $validated['deadline'];
    $job->job_logo = $validated['job_logo'] ?? null;
    $job->organization_id = $request->session()->get('organization_id');
    $job->department_id = $validated['department_id'] ?? session()->get('department_id');
    $job->save();

    return redirect()->route('jobs.index')->with('success', 'Job posted successfully.');
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\View\View
     */
    public function show($id)
    {
        $job = Job::findOrFail($id);
        return view('pages.jobdetails', compact('job'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id)
    {
        $job= Job::findOrFail($id);
        return view('pages.editjob',compact('job'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $validated
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $job_id): RedirectResponse
    {
        $job = Job::findOrFail($job_id);

    if (auth()->user()->role === 'Applicant') {
        $job->update([
            'status' => 'applied'
        ]);
        return redirect()
            ->route('applicant')
            ->with('success', 'Job applied successfully.');
    }
    else {

     $request->validate([
    'title' => 'required',
    'website' => 'required|url',
    'category' => 'required',
    'job_type' => 'required',
    'job_description' => 'required',
    'skills' => 'required|array|min:1',
    'education' => 'required|array|min:1',
    'experience' => 'required|array|min:1',
    'vacancy' => 'required|numeric',
    'salary' => 'nullable|numeric',
    'location' => 'required',
    'deadline' => 'required|date',
    'job_logo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

     
$updateData =  $request->only([
    'title', 'website', 'category', 'job_type', 'job_description',
    'skills', 'education', 'experience',
    'vacancy', 'salary', 'location', 'deadline'
]);

if ($request->hasFile('job_logo')) {
    $image = $request->file('job_logo');
    $filename = date('YmdHis') . "_". $image->getClientOriginalName();
    $path = $image->storeAs('jobs_logo', $filename, 'public');
    $updateData['job_logo'] = $filename;
}
     $job->update($updateData);
    return redirect()->route('jobs.index')->with('success', 'Job updated successfully.');
    }

    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id): RedirectResponse
{
    $user = auth()->user();

    // Check if user role is either Admin or Hiring Manager
    if (in_array($user->role, ['Admin', 'Hiring Manager'])) {
        $job = Job::findOrFail($id);

        // Verify that the job belongs to the same organization as the user
        if ($job->organization_id == $user->organization_id) {
            $job->delete();
            return redirect()->route('jobs.index')
                             ->with('success', 'Job deleted successfully.');
        } else {
            return redirect()->route('jobs.index')
                             ->with('error', 'You are not authorized to delete this job.');
        }
    }

    return redirect()->route('jobs.index')
                     ->with('error', 'You are not authorized to delete jobs.');
}


    public function selectResume($job_id)
    {
        $job = Job::findOrFail($job_id);
        $user = auth()->user();

        // Check if user has already applied for this job
        $existingApplication = Application::where('user_id', $user->id)
            ->where('job_id', $job_id)
            ->first();

        if ($existingApplication) {
            return redirect()->route('jobs.index')->with('error', 'You have already applied for this job.');
        }

        // Get user's resumes
        $resumes = Resume::where('user_id', $user->id)->get();

        return view('pages.select-resume', compact('job', 'resumes'));
    }

    public function applyWithResume(Request $request, $job_id)
    {
        $request->validate([
            'resume_id' => 'required|exists:resumes,id'
        ]);

        $job = Job::findOrFail($job_id);
        $user = auth()->user();

        // Check if user has already applied for this job
        $existingApplication = Application::where('user_id', $user->id)
            ->where('job_id', $job_id)
            ->first();

        if ($existingApplication) {
            return redirect()->route('jobs.index')->with('error', 'You have already applied for this job.');
        }

        // Verify the resume belongs to the user
        $resume = Resume::where('id', $request->resume_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        Application::create([
            'user_id' => $user->id,
            'job_id' => $job_id,
            'resume_id' => $request->resume_id,
            'department_id' => $job->department_id,
            'organization_id' => $job->organization_id,
            'status' => 'applied'
        ]);

        return redirect()->route('jobs.index')->with('success', 'You have successfully applied for this job.');
    }


}
