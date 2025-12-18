<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function courseDetails()
    {
        return view('admin.courselist');
    }
}
