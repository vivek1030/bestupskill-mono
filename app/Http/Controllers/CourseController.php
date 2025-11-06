<?php

namespace App\Http\Controllers;

class CourseController extends Controller
{
    /**
     * Display the homepage (public or user dashboard).
     */
    public function index()
    {
        return view('course.courses');
    }

    public function show($slug)
    {
        return view('course.details');
    }
}
