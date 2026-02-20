<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Department;
class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
{
    // dd(session('organization_id'));

    $departments = Department::where('organization_id', session('organization_id'))->paginate(10);
    return view('pages.manageDepartment', compact('departments'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.createDepartment');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_name' => 'required',
            'description' => 'required',

        ]);
   if ($request->hasFile('department_logo')) {
        $department_logo = $request->file('department_logo');
        $logo = date('YmdHis') . "_". $department_logo->getClientOriginalName();
        $department_logo->storeAs('department_logo', $logo, 'public');
    }
        $Department = new Department();
        $Department->department_name = $validated['department_name'];
        $Department->description = $request->input('description');
        $Department->logo = $logo;
        $Department->organization_id = $request->session()->get('organization_id');
        $Department->save();
        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
        $department = Department::findOrFail($id);
        return view('pages.editDepartment',compact('department'));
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
    $department = Department::findOrFail($id);
    
    $validated = $request->validate([
        'department_name' => 'required',
        'description' => 'required',
        'department_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
    ]);

    if ($request->hasFile('department_logo')) {
        if( $department->department_logo && Storage::disk('public')->exists('department_logo/' . $department->department_logo)) {
            Storage::disk('public')->delete('department_logo/' . $department->department_logo);
        }

        $image = $request->file('department_logo');
        $filename = date('YmdHis') ."_". $image->getClientOriginalName();
        $image->storeAs('department_logo', $filename, 'public');
        $department->logo = $filename;
    }

    $department->department_name = $validated['department_name'];
    $department->description = $request->input('description');
    $department->save();

    return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}
