<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Mail\ForgotPassword;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ForgotPasswoerdController extends Controller
{
    public function forgotPassword(){
        return view('email.forgot-password');
    }

    public function forgotPasswordSubmit(Request $request){
        
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $token = Str::random(64);

        DB::table('password_resets')->where('email', $request->email)->delete();
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        $email = $request->email;
        $token = $token;

        Mail::to($email)->send(new ForgotPassword($email, $token));
        return redirect(route('login'))->with('success', 'We have E-mailed your password reset link!');
    }

    public function resetPassword(Request $request){
        $token = $request->route('token');
        $email = $request->query('email');
        
        return view('email.reset-password', compact('token', 'email'));
    }

    public function resetPasswordSubmit(Request $request){
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
            'token' => 'required'
        ]);

        $passwordReset = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$passwordReset) {
            return redirect()->back()->with('error', 'Invalid token or email!');
        }

        $createdAt = Carbon::parse($passwordReset->created_at);
        if (Carbon::now()->diffInMinutes($createdAt) > 10) {
            return redirect()->back()->with('error', 'Token has expired!');
        }

        // Update the user's password
        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        
        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect(route('login'))->with('success', 'Password reset successfully! Please login with your new password.');
    }

}