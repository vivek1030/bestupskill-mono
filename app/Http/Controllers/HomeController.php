<?php

namespace App\Http\Controllers;

use App\Repositories\CourseRepository;

/**
 * HomeController
 */
class HomeController extends Controller
{
    protected $courseRepo;

    /**
     * Method __construct
     *
     * @param CourseRepository $courseRepo [explicite description]
     *
     * @return void
     */
    public function __construct(CourseRepository $courseRepo)
    {
        $this->courseRepo = $courseRepo;
    }

    /**
     * Method index
     *
     * @return void
     */
    public function index()
    {
        $courses = $this->courseRepo->getCourse(6);
        return view('home', [
            'courses' => $courses
        ]);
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
