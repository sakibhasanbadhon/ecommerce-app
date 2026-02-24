<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            
            // Create token (optional but useful for API)
            $token = $user->createToken('auth-token')->plainTextToken;
            
            // Store in session
            session([
                'shared_auth_token' => $token,
                'user_email' => $user->email,
                'user_name' => $user->name
            ]);

            return redirect('/dashboard')
                ->with('success', 'Login successful! You are also logged into Foodpanda via shared session.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->tokens()->delete();
        }
        
        session()->flush();
        Auth::logout();
        
        return redirect('/');
    }
}