<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Repositories\CourseRepository;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * courseRepo
     *
     * @var mixed
     */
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
     * Method dashboard
     *
     * @return void
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Method courseDetails
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function courseDetails(Request $request)
    {
        $pageSize = (int) $request->query('pageSize', 10);
        $page = (int) $request->query('page', 1);

        $condition = [];
        $totalRecords = 0;

        $categories = $this->courseRepo->getAllCategories();

        if ($request->has('search') && ! empty($request->search)) {
            $courses = $this->courseRepo->searchByTitle($request->search);
        } else {
            if ($request->has('category') && ! empty($request->category)) {
                $condition[Course::CATEGORY] = $request->category;
            }
            if ($request->has('status') && $request->status !== null) {
                $condition[Course::IS_ACTIVE] = $request->status;
            }
            $courses = $this->courseRepo->getCourse($pageSize, $page, $condition, false);
            $totalRecords = Course::where($condition)->count();
        }

        $totalPages = $totalRecords > 0 ? (int) ceil($totalRecords / $pageSize) : 1;
        $start = ($page - 1) * $pageSize + 1;
        $end = min($page * $pageSize, $totalRecords);

        return view('admin.courselist', [
            'courses' => $courses,
            'categories' => $categories,
            'totalRecords' => $totalRecords,
            'pageSize' => $pageSize,
            'page' => $page,
            'totalPages' => $totalPages,
            'start' => $start,
            'end' => $end,
        ]);
    }

    public function courseEdit($id)
    {
        $course = $this->courseRepo->getCourseById($id);
        $lessons = $this->courseRepo->getLessonsByCourseId($id);
        if (empty($course)) {
            abort(404);
        }

        return view('admin.edit_course', [
            'course' => $course,
            'lessons' => $lessons,
        ]);
    }

    /**
     * Method courseUpdate
     *
     * @param  $id  $id [explicite description]
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function courseUpdate($id, Request $request)
    {
        $data = [
            Course::TITLE => $request->title,
            Course::DESCRIPTION => $request->description,
            Course::CATEGORY => $request->category,
            Course::DIFFICULTY_LEVEL => $request->difficulty_level,
            Course::IS_ACTIVE => $request->has('is_active') ? 1 : 0,
            Course::IS_PAID => $request->has('is_paid') ? 1 : 0,
        ];

        Course::updateOrCreate(
            [Course::ID => $id],
            $data
        );

        return redirect()->back()->with('success', 'Course updated successfully');
    }
}
