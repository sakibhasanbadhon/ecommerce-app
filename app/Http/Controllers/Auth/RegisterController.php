<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class RegisterController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'accepted'
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Log the user in
        Auth::login($user);

        // Create token for API authentication
        $token = $user->createToken('auth-token')->plainTextToken;
        
        // Store in session for Foodpanda
        session([
            'shared_auth_token' => $token,
            'user_email' => $user->email,
            'user_name' => $user->name
        ]);

        // Try to auto-login to Foodpanda
        try {
            Http::post(env('FOODPANDA_APP_URL', 'http://localhost:8001') . '/api/shared-login', [
                'token' => $token,
                'email' => $user->email,
                'name' => $user->name
            ]);
        } catch (\Exception $e) {
            // Log error but don't break registration
            \Log::warning('Foodpanda auto-login after registration failed: ' . $e->getMessage());
        }

        // Redirect to dashboard with success message
        return redirect()->intended('/dashboard')
            ->with('success', 'Registration successful! Welcome to Ecommerce.');
    }
}