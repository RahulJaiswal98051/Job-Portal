<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Organization;
use App\Models\Department;
class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (auth()->user()->role == 'Admin') {
            $members = User::with('department')->where('organization_id', session('organization_id'))->paginate(10);
        } else {
            $members = User::with('department')->where('department_id', session('department_id'))
            ->where('role', '!=', 'Admin')->paginate(10);
        }
        return view('pages.manageMember', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (auth()->user()->role == 'Admin') {
            $departments = Department::where('organization_id', session('organization_id'))->get();
            return view('pages.addMember', compact('departments'));
        }
        return view('pages.addMember');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'password_confirmation' => 'required|same:password',
            'role' => 'required',
            'gender' => 'required',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->gender = $request->gender;

        if (auth()->user()->role == 'Admin') {
            $user->organization_id = session('organization_id');
            $user->department_id = $request->department_id;
        } else {
            $user->organization_id = session('organization_id');
            $user->department_id = session('department_id');
        }

        if($request->hasFile('profile_image')) {
            $profile = $request->file('profile_image');
            $filename = date('YmdHis') . "_". $profile->getClientOriginalName();
            $profile->storeAs('profile', $filename, 'public');
            $user->profile = $filename;
        }

        $user->save();

        return redirect()->route('members.index')->with('success', 'Member added successfully');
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
        $member = User::findOrFail($id);
        return view('pages.addMember', compact('member'));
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
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required',
            'gender' => 'required',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->gender = $request->gender;

        if($request->hasFile('profile_image')) {
            $profile = $request->file('profile_image');
            $filename = date('YmdHis') . "_". $profile->getClientOriginalName();
            $profile->storeAs('profile', $filename, 'public');
            $user->profile = $filename;
        }

        $user->save();
        return redirect()->route('members.index')->with('success', 'Member updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $member = User::findOrFail($id);
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted successfully');
    }
}
