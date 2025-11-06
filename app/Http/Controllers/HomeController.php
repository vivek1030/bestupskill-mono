<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * Display the homepage (public or user dashboard).
     */
    public function index()
    {
        return view('home');
    }
}
