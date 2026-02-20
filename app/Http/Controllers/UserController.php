<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class UserController extends Controller
{
    public function register(){
        return view('pages.register');
    }


     public function googlelogin(){

        return Socialite::driver('google')->redirect();
    }

    public function googleAuthentication() {
        $user = Socialite::driver('google')->user();
        // dd($user);

        $isUser = User::where('email', $user->email)->first();

        if ($isUser) {
            Auth::login($isUser);

            switch(Auth::user()->role){
          case 'Super Admin':
                return redirect()->route('Superadmin')->with('success', 'Login successfully');
                      
          case 'Admin':
             session([
                 'organization_id' => auth()->user()->organization_id,
             ]);
                return redirect()->route('admin')->with('success', 'Login successfully');
            case 'HR':
                 session([
                'organization_id' => auth()->user()->organization_id,
                'department_id'   => auth()->user()->department_id,
            ]);
                return redirect()->route('hr')->with('success', 'Login successfully');
            case 'Recruiter':
                 session([
                'organization_id' => auth()->user()->organization_id,
                'department_id'   => auth()->user()->department_id,
            ]);
                return redirect()->route('recruiter')->with('success', 'Login successfully');
            case 'Hiring Manager':
                 session([
                'organization_id' => auth()->user()->organization_id,
                'department_id'   => auth()->user()->department_id,
            ]);
                return redirect()->route('hiringManager')->with('success', 'Login successfully');
            case 'Applicant':
                return redirect()->route('applicants.index')->with('success', 'Login successfully');
        }
        } else {
            $newUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'password' => Hash::make('str::random(10)'),
                'role' => 'Applicant',
            ]);

            Auth::login($newUser);
            return redirect()->route('applicants.index')->with('success', 'Login successfully');
        }
    }

    public function store(Request $request){
    
    $request->validate([
    'name' => 'required',
    'email' => 'required|email',
    'gender' => 'required',
    'password' => 'required|confirmed',
    'password_confirmation' => 'required|same:password',
    'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
]);


if ($request->email) {
    $user = User::where('email', $request->email)->first();
    if ($user) {
        return redirect(route('register'))->with('error', 'Email already exists');
    }
}

$input['profile'] = null;
       if ($image = $request->file('profile')) {
    $profileImage = date('YmdHis') ."_". $image->getClientOriginalName();
    $path = $image->storeAs('profile', $profileImage, 'public');
    $input['profile'] = $profileImage;
}
         $user = new User;
         $user->name = $request->name;
         $user->email = $request->email;
         $user->password = Hash::make($request->password);
         $user->profile = $input['profile'];
         $user->gender = $request->gender;
         $user->save();
         return redirect()-> route('login')-> with ('success', 'Registration successfully');
            
    }
    public function login(){
        return view('pages.login');
    }

    public function loginSubmit(Request $request){
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);
    
    $credentials = $request->only('email','password');

    if (auth()->attempt($credentials)) {

        $request->session()->regenerate(); 

        // Store session info
        session([
            'user_id' => auth()->user()->id,
            'role'   => auth()->user()->role,
        ]);

        if(auth()->user()->role !== 'Applicant'){
            session([
                'organization_id' => auth()->user()->organization_id,
                'department_id'   => auth()->user()->department_id,
            ]);
        }

        switch (auth()->user()->role) {
            case 'Super Admin':
                return redirect()->route('Superadmin')->with('success', 'Login successfully');
                   
            case 'Admin':
                return redirect()->route('admin')->with('success', 'Login successfully');
            case 'HR':
                return redirect()->route('hr')->with('success', 'Login successfully');
            case 'Recruiter':
                return redirect()->route('recruiter')->with('success', 'Login successfully');
            case 'Hiring Manager':
                return redirect()->route('hiringManager')->with('success', 'Login successfully');
            case 'Applicant':
                return redirect()->route('applicants.index')->with('success', 'Login successfully');
        }
    }

    return back()->with('error', 'Invalid email or password')->withInput();
}




    public function editProfile(){
        $user = auth()->user();
        return view('pages.profile', compact('user'));
    }

    public function updateProfile(Request $request){
        $user = auth()->user(); 
        
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user->name = $request->name;
        $user->gender = $request->gender;
        if ($image = $request->file('profile')) {
            if ($user->profile) {
                $oldPath = storage_path('app/public/profile/' . $user->profile);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            $profileImage = date('YmdHis') . "_" . $image->getClientOriginalName();
            $path = $image->storeAs('profile', $profileImage, 'public');
            $user->profile = $profileImage;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully');
    }

    public function logout(){
        auth()->logout();
        session()->flush();
        return redirect()->route('login')->with('success', 'Logout successfully');
    }

}
