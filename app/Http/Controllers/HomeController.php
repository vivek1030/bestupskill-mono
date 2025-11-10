<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{

    /**
     * Method index
     *
     * @return void
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Method aboutPage
     *
     * @return void
     */
    public function aboutPage()
    {
        return view('about');
    }

    /**
     * Method termsPage
     *
     * @return void
     */
    public function termsPage()
    {
        return view('terms');
    }
    
    /**
     * Method privacyPage
     *
     * @return void
     */
    public function privacyPage()
    {
        return view('privacy');
    }
}
