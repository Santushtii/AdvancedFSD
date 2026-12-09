<?php

namespace App\Http\Controllers;

// Import the required classes
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Display the login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        // Validate the email and password fields
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to authenticate using the supplied credentials
        if (Auth::attempt($credentials)) {

            // Regenerate the session ID for security
            $request->session()->regenerate();

            // Redirect the authenticated user to the dashboard
            return redirect('/courses');
        }

        // Return an error if the credentials are incorrect
        return back()->withErrors([
            'email' => 'The provided credentials are incorrect.',
        ])->onlyInput('email');
    }

    // Display the registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration form submission
    public function register(Request $request)
    {
        // Validate the registration details
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Create a new user in the database
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],

            // Hash the password before saving it
            'password' => Hash::make($validated['password']),

            // Give every newly registered user the regular user role
            'role' => 'user',
        ]);

        // Automatically log in the newly registered user
        Auth::login($user);

        // Regenerate the session for security
        $request->session()->regenerate();

        // Redirect the user after successful registration
        return redirect('/courses');
    }

    // Handle logout request
    public function logout(Request $request)
    {
        // Log out the currently authenticated user
        Auth::logout();

        // Invalidate the current session
        $request->session()->invalidate();

        // Generate a new CSRF token
        $request->session()->regenerateToken();

        // Redirect to the login page
        return redirect('/login');
    }
}
