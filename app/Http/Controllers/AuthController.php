<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

use App\Models\User;

class AuthController extends Controller
{
    /**
     * Method showRegister
     *
     * @return void
     */
    public function showRegister()
    {
        return view('auth.signup');
    }

    /**
     * Method register
     *
     * @param Request $request [explicite description]
     *
     * @return void
     */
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
        } catch (ValidationException $e) {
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

    /**
     * Method showLogin
     *
     * @return void
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Method login
     *
     * @param Request $request [explicite description]
     *
     * @return void
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or inactive account.',
        ]);
    }

    /**
     * Method logout
     *
     * @param Request $request [explicite description]
     *
     * @return void
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    /**
     * Method googleOauthRedirect
     *
     * @return void
     */
    public function googleOauthRedirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Method googleOauthCallback
     *
     * @return void
     */
    public function googleOauthCallback()
    {
        try {

            $googleUser = Socialite::driver('google')->user();
            $user = User::firstOrCreate(
                [USER::EMAIL => $googleUser->getEmail()],
                [
                    USER::USERNAME => $googleUser->getEmail(),
                    USER::PASSWORD => bcrypt(Str::random(32)),
                    USER::PROVIDER => 'GOOGLE'
                ]
            );

            Auth::loginUsingId($user->id, true);

            return redirect()->intended('/');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Google login failed. Please try again.');
        }
    }
}
