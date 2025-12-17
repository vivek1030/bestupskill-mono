<?php

namespace App\Http\Controllers;

class CodeController extends Controller
{
    public function showCodingLanguage()
    {
        return view('playground.list');
    }

    public function showBySlug($slug)
    {
        return view('playground.code');
    }
}
