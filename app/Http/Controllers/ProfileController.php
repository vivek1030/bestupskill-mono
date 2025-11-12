<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        return view('profile.dashboard');
    }

    public function editProfile()
    {
        return view('profile.edit');
    }
}
