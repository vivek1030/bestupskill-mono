<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Repositories\CourseRepository;
use Illuminate\Http\Request;

/**
 * HomeController
 */
class HomeController extends Controller
{
    protected $courseRepo;

    /**
     * Method __construct
     *
     * @param  CourseRepository  $courseRepo  [explicite description]
     * @return void
     */
    public function __construct(CourseRepository $courseRepo)
    {
        $this->courseRepo = $courseRepo;
    }

    /**
     * Method index
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function index(Request $request)
    {
        // Get all unique categories for the filter pills
        $categories = $this->courseRepo->getAllCategories();

        // Get 2 specific categories for the large Explore cards
        // In a real app, you might have a 'is_featured' flag on a Category model.
        // For now, we'll take the first 2 unique categories.
        $featuredCategories = $categories->take(2);

        $categorySlug = $request->query('cat', null);
        $filters = [];

        if (! empty($categorySlug)) {
            $filters[Course::CATEGORY] = $categorySlug;
        }

        $courses = $this->courseRepo->getCourse(6, 1, $filters);

        return view('home', [
            'courses' => $courses,
            'categories' => $categories, // Renamed from 'category' to 'categories' for clarity
            'featuredCategories' => $featuredCategories,
            'currentCategory' => $categorySlug,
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
