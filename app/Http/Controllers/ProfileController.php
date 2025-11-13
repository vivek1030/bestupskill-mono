<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function dashboard()
    {
        return view('profile.dashboard');
    }

    public function editProfile()
    {
        $user = Auth::user();

        return view('profile.edit');
    }
}
