<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resume;
use App\Mail\Application;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;



class ResumeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    $resumes = Resume::where('user_id', Auth::id())->get();
        return view('resumes.index', compact('resumes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       return view('pages.createResume');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
  
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'location' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'professional_summary' => 'nullable|string',
            'linkedin' => 'nullable|url',
            'github' => 'nullable|url',
            'portfolio' => 'nullable|url',
            'educations' => 'nullable|array',
            'experiences' => 'nullable|array',
            'skills' => 'nullable|array',
            'projects' => 'nullable|array',
            'profile' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            
        ]);

        if ($profile= $request->file('profile')) {
    $profileImage = date('YmdHis'). "_". $profile->getClientOriginalName();
    $path = $profile->storeAs('profile', $profileImage, 'public');
    $validated['profile'] = $profileImage;
    }
        $resume = Resume::create([
            'user_id' => auth()->id(),
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'professional_summary' => $validated['professional_summary'] ?? null,
            'linkedin' => $validated['linkedin'] ?? null,
            'github' => $validated['github'] ?? null,
            'portfolio' => $validated['portfolio'] ?? null,
            'profile' => $validated['profile'] ?? null,
        ]);

        // Save educations
        
        if (!empty($validated['educations'])) {
            foreach ($validated['educations'] as $index => $education) {
                $resume->educations()->create([
                    'degree' => $education['degree'],
                    'institution' => $education['institution'],
                    'location' => $education['location'] ?? null,
                    'start_date' => $education['start_date'],
                    'end_date' => $education['end_date'] ?? null,
                    'gpa' => $education['gpa'] ?? null,
                    'description' => $education['description'] ?? null,
                    'is_current' => isset($education['is_current']) ? true : false,
                    'order' => $index,
                ]);
            }
        }

        // Save experiences
        if (!empty($validated['experiences'])) {
            foreach ($validated['experiences'] as $index => $experience) {
                $resume->experiences()->create([
                    'job_title' => $experience['job_title'],
                    'company' => $experience['company'],
                    'location' => $experience['location'] ?? null,
                    'start_date' => $experience['start_date'],
                    'end_date' => $experience['end_date'] ?? null,
                    'description' => $experience['description'] ?? null,
                    'is_current' => isset($experience['is_current']) ? true : false,
                    'order' => $index,
                ]);
            }
        }

        // Save skills
        if (!empty($validated['skills'])) {
            foreach ($validated['skills'] as $index => $skill) {
                $resume->skills()->create([
                    'name' => $skill['name'],
                    'proficiency' => $skill['proficiency'],
                    'category' => $skill['category'] ?? null,
                    'order' => $index,
                ]);
            }
        }

        // Save projects
        if (!empty($validated['projects'])) {
            foreach ($validated['projects'] as $index => $project) {
                $resume->projects()->create([
                    'title' => $project['title'],
                    'description' => $project['description'],
                    'url' => $project['url'] ?? null,
                    'github_url' => $project['github_url'] ?? null,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('resumes.show', $resume->id);
    }

public function show(Resume $resume)
    {
        $resume->load(['educations', 'experiences', 'skills', 'projects']);
        return view('pages.showResumes', compact('resume'));
    }




    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $resume = Resume::with(['educations', 'experiences', 'skills', 'projects'])->findOrFail($id);
        
        // Check if the user owns this resume
        if ($resume->user_id !== auth()->id()) {
            return redirect()->route('unauthorized')->with('error', 'Unauthorized action.');
        }
        
        return view('pages.createResume', compact('resume'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'location' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'professional_summary' => 'nullable|string',
            'linkedin' => 'nullable|url',
            'github' => 'nullable|url',
            'portfolio' => 'nullable|url',
            'educations' => 'nullable|array',
            'experiences' => 'nullable|array',
            'skills' => 'nullable|array',
            'projects' => 'nullable|array',
            'profile' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $resume = Resume::findOrFail($id);
        
        // Check if the user owns this resume
        if ($resume->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Handle profile image update
        if ($profile = $request->file('profile')) {
            $profileImage = date('YmdHis') . "_" . $profile->getClientOriginalName();
            $path = $profile->storeAs('profile', $profileImage, 'public');
            $validated['profile'] = $profileImage;
        } else {
            // Keep existing profile
            $validated['profile'] = $resume->profile;
        }

        // Update resume basic info
        $resume->update([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'professional_summary' => $validated['professional_summary'] ?? null,
            'linkedin' => $validated['linkedin'] ?? null,
            'github' => $validated['github'] ?? null,
            'portfolio' => $validated['portfolio'] ?? null,
            'profile' => $validated['profile'] ?? null,
        ]);

        // Delete old related records and create new ones
        $resume->educations()->delete();
        $resume->experiences()->delete();
        $resume->skills()->delete();
        $resume->projects()->delete();

        // Save educations
        if (!empty($validated['educations'])) {
            foreach ($validated['educations'] as $index => $education) {
                $resume->educations()->create([
                    'degree' => $education['degree'],
                    'institution' => $education['institution'],
                    'location' => $education['location'] ?? null,
                    'start_date' => $education['start_date'],
                    'end_date' => $education['end_date'] ?? null,
                    'gpa' => $education['gpa'] ?? null,
                    'description' => $education['description'] ?? null,
                    'is_current' => isset($education['is_current']) ? true : false,
                    'order' => $index,
                ]);
            }
        }

        // Save experiences
        if (!empty($validated['experiences'])) {
            foreach ($validated['experiences'] as $index => $experience) {
                $resume->experiences()->create([
                    'job_title' => $experience['job_title'],
                    'company' => $experience['company'],
                    'location' => $experience['location'] ?? null,
                    'start_date' => $experience['start_date'],
                    'end_date' => $experience['end_date'] ?? null,
                    'description' => $experience['description'] ?? null,
                    'is_current' => isset($experience['is_current']) ? true : false,
                    'order' => $index,
                ]);
            }
        }

        // Save skills
        if (!empty($validated['skills'])) {
            foreach ($validated['skills'] as $index => $skill) {
                $resume->skills()->create([
                    'name' => $skill['name'],
                    'proficiency' => $skill['proficiency'],
                    'category' => $skill['category'] ?? null,
                    'order' => $index,
                ]);
            }
        }

        // Save projects
        if (!empty($validated['projects'])) {
            foreach ($validated['projects'] as $index => $project) {
                $resume->projects()->create([
                    'title' => $project['title'],
                    'description' => $project['description'],
                    'url' => $project['url'] ?? null,
                    'github_url' => $project['github_url'] ?? null,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('resumes.show', $resume->id)->with('success', 'Resume updated successfully!');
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

    public function downloadPdf(Resume $resume, Request $request)
    {
        $template = $request->get('template', 'modern'); // modern or classic
        $resume->load(['educations', 'experiences', 'skills', 'projects']);
        
        $pdf = Pdf::loadView("pages.templates.$template", compact('resume'))
            ->setPaper('a4', 'portrait');
        
        return $pdf->download($resume->full_name . '_Resume.pdf');
    }

    public function preview(Resume $resume, $template)
    {
        if (!in_array($template, ['modern', 'classic'])) {
            abort(404);
        }
        $resume->load(['educations', 'experiences', 'skills', 'projects']);
        return view("pages.templates.$template", compact('resume'));
    }


public function showResumeList(Resume $resume)
{
    $resumes = Resume::with(['educations', 'experiences', 'skills', 'projects'])->where('user_id', Auth::id())->get();
    return view('dashboard.User.resumes', compact('resumes'));
}

}