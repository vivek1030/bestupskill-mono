<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\CourseRepository;
use Illuminate\Support\Str;
use App\Models\Course;

/**
 * CourseController
 */
class CourseController extends Controller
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
     * Display a paginated list of courses.
     *
     * @param  \Illuminate\Http\Request  $request  Incoming HTTP request containing filters and pagination options.
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {

        $categories = $this->courseRepo->getAllCategories();

        // Get query params
        $categorySlug = $request->query('type', null);
        $search = $request->query('search', null);

        $activeTab = $categorySlug ?? 'All';

        $filters = [];

        if ($categorySlug) {
            $filters[Course::CATEGORY] = $categorySlug;
        }

        if ($search) {
            $courses = $this->courseRepo->searchByTitle($search);
        } else {
            $courses = $this->courseRepo->getCourse(100, 1, $filters);
        }

        return view('course.courses', [
            'courses' => $courses,
            'categories' => $categories,
            'activeTab' => $activeTab
        ]);
    }

    /**
     * Method showDetails
     *
     * @param $slug $slug [explicite description]
     *
     * @return void
     */
    public function showDetails($slug)
    {
        $title = Str::title(str_replace('-', ' ', $slug));
        $courseDetails = $this->courseRepo->getCourseByTitle($title);
        if (!$courseDetails) {
            abort(404, 'Course not found');
        }
        $lessons = $this->courseRepo->getLessonsByCourseId($courseDetails->id);
        return view('course.details', [
            'course' => $courseDetails,
            'lessons' => $lessons
        ]);
    }

    /**
     * Method showDoc
     *
     * @param Request $request [explicite description]
     * @param $courseSlug $courseSlug [explicite description]
     * @param $lessonTitle $lessonTitle [explicite description]
     *
     * @return void
     */
    public function showDoc(Request $request, $courseSlug, $lessonTitle)
    {
        $courseTitle  = Str::title(str_replace('-', ' ', $courseSlug));
        $courseDetails = $this->courseRepo->getCourseByTitle($courseTitle);
        if (!$courseDetails) {
            abort(404, 'Course not found');
        }

        $allLessonMap = $this->courseRepo->getLessonsWithTopicsMap($courseDetails->id);

        $topicId = $request->query('topic', null);
        if (empty($topicId)) {
            $lesson = collect($allLessonMap)
                ->first(fn($l) => $l['lessonTitle'] === $lessonTitle);

            $topicId = $lesson['topics'][0]['topicId'] ?? null;
            if (empty($topicId)) {
                abort(404, 'Course not found');
            }
        }

        $topic =  $this->courseRepo->getTopicById($topicId);

        if (!$topic) {
            abort(404, 'Course not found');
        }

        return view('course.reference', [
            'topic' => $topic,
            'currentLesson' => $lessonTitle,
            'courseSlug' => $courseSlug,
            'lessonMap' => $allLessonMap
        ]);
    }
}
