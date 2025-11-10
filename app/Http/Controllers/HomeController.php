<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\CourseRepository;
use App\Models\Course;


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
     * @param Request $request [explicite description]
     *
     * @return void
     */
    public function index(Request $request)
    {
        $category = $this->courseRepo->getAllCategories(2);
        $categorySlug = $request->query('cat', null);
        $filters = [];

        if (!empty($categorySlug)) {
            $filters[Course::CATEGORY] = $categorySlug;
        }

        $courses = $this->courseRepo->getCourse(6, 1, $filters);

        return view('home', [
            'courses' => $courses,
            'category' => $category,
            'currentCategory' => $categorySlug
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
