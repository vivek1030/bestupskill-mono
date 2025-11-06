<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    // Show signup form
    public function showRegister()
    {
        return view('auth.signup');
    }

    // Handle Registration
    public function register(Request $request)
    {
        try {
            // Validate user input
            $request->validate([
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
            ]);

            User::create([
                'username' => $request->email,
                'email' => $request->email,
                'password' => $request->password,
            ]);

            return redirect()
                ->route('login')
                ->with('success', '✅ Account created successfully! You can now log in.');
        }

        // Handle validation errors
        catch (ValidationException $e) {
            return back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', '⚠️ Please fix the highlighted errors and try again.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', '🚫 Something went wrong while creating your account. Please try again later.');
        }
    }


    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or inactive account.',
        ]);
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
