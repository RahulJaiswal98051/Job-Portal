<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Organization;
class OrganizationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Controller
        $organizations = Organization::paginate(10);
        return view('pages.manageOrganization', compact('organizations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.createorganization');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'organization_name' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'contact' => 'required',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        

         if ($image = $request->file('logo')) {
    $logo = date('YmdHis') . '_' . $image->getClientOriginalName();
    $path = $image->storeAs('logo', $logo, 'public');
    $input['logo'] = $logo;
}

       $Organization = new Organization();
        $Organization->organization_name = $validated['organization_name'];
        $Organization->address = $validated['address'];
        $Organization->website = $request->input('website');
        $Organization->email = $validated['email'];     
        $Organization->contact = $validated['contact'];
        $Organization->logo = $input['logo'];
        $Organization->description = $request->input('description');
        $Organization->industry_category = $request->input('industry_category');
        $Organization->save();
        return redirect()->route('organizations.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $organization = Organization::find($id);
        return view('pages.organizationdetails');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $organization = Organization::find($id);
        return view('pages.editOrganization',compact('organization'));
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
        $organization = Organization::findOrFail($id);
       $validated = $request->validate([
            'organization_name' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'contact' => 'required',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
              if ($image = $request->file('logo')) {
                if ($organization->logo) {
            Storage::disk('public')->delete('logo/' . $organization->logo);
        }
    $logo = date('YmdHis') . '_' . $image->getClientOriginalName();
    $path = $image->storeAs('logo', $logo, 'public');
    $input['logo'] = $logo;
}
        

        $organization->organization_name = $validated['organization_name'];
        $organization->address = $validated['address'];
        $organization->website = $request->input('website');
        $organization->email = $validated['email'];
        $organization->contact = $validated['contact'];
        if (isset($input['logo'])) {
            $organization->logo = $input['logo'];
        }
        $organization->description = $request->input('description');
        $organization->industry_category = $request->input('industry_category');
        $organization->save();
        return redirect()->route('organizations.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $organization = Organization::findOrFail($id);
        $organization->delete();
        return redirect()->route('organizations.index')->with('success', 'Organization deleted successfully.');
    }
}
