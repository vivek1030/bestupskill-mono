<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\NewsletterSubscription;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use App\Repositories\CourseRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminCourseController extends Controller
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
        $stats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'total_posts' => Post::count(),
            'total_newsletter' => NewsletterSubscription::count(),
        ];

        // Fetch recent activities
        $recentUsers = User::latest()->take(3)->get()->map(function ($user) {
            return [
                'type' => 'user',
                'title' => 'New user registration',
                'description' => ($user->username ?? 'A new user').' just signed up',
                'date' => $user->created_at,
                'color' => 'teal',
            ];
        });

        $recentCourses = Course::latest()->take(3)->get()->map(function ($course) {
            return [
                'type' => 'course',
                'title' => 'New course added',
                'description' => '"'.$course->title.'" has been published',
                'date' => $course->created_at,
                'color' => 'indigo',
            ];
        });

        $recentPosts = Post::latest()->take(3)->get()->map(function ($post) {
            return [
                'type' => 'post',
                'title' => 'New article published',
                'description' => '"'.$post->title.'" is now live',
                'date' => $post->created_at,
                'color' => 'blue',
            ];
        });

        $activities = $recentUsers->concat($recentCourses)->concat($recentPosts)
            ->sortByDesc('date')
            ->take(6);

        $topCourses = Course::latest()->take(3)->get();

        return view('admin.dashboard', compact('stats', 'activities', 'topCourses'));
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

    /**
     * Method createCourse
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function createCourse(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'difficulty' => 'required|integer|in:1,2,3',
            'is_paid' => 'required|boolean',
        ]);

        Course::create([
            Course::TITLE => $request->title,
            Course::CATEGORY => $request->category,
            Course::DESCRIPTION => $request->description,
            Course::DIFFICULTY_LEVEL => $request->difficulty,
            Course::IS_PAID => $request->is_paid,
            Course::IS_ACTIVE => Course::STATUS_INACTIVE,
            Course::ADDED_BY => Auth::user()->id,
        ]);

        return redirect()->back()->with('success', 'Course created successfully');
    }

    /**
     * Method courseEdit
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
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
     * Method courseDelete
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function courseDelete($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $lessons = Lesson::where(Lesson::COURSE_ID, $id)->get();
                if ($lessons->isNotEmpty()) {
                    foreach ($lessons as $lesson) {
                        Topic::where(Topic::LESSON_ID, $lesson->id)->delete();
                    }
                    // Delete all lessons
                    Lesson::where(Lesson::COURSE_ID, $id)->delete();
                }
                Course::where(Course::ID, $id)->delete();
            });

            return back()->with('success', 'Course deleted successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to delete course: '.$e->getMessage());
        }
    }

    /**
     * Method lessonDetails
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function lessonDetails($id)
    {
        $lesson = Lesson::find($id);
        $topics = $this->courseRepo->getTopicsByLessonIds([$id], [
            Topic::ID,
            Topic::TITLE,
            Topic::DESCRIPTION,
            Topic::CONTENT,
            Topic::ORDER,
        ]);

        if (empty($lesson)) {
            abort(404);
        }

        return view('admin.edit_lesson', [
            'lesson' => $lesson,
            'topics' => $topics,
        ]);
    }

    /**
     * Method lessonDelete
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function lessonDelete($id)
    {
        try {
            DB::transaction(function () use ($id) {
                Topic::where(Topic::LESSON_ID, $id)->delete();
                Lesson::where(Lesson::ID, $id)->delete();
            });

            return back()->with('success', 'Lesson deleted successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to delete lesson: '.$e->getMessage());
        }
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

    /**
     * Method createLesson
     *
     * @param  $courseId  $courseId [explicite description]
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function createLesson($courseId, Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'order' => 'required|integer',
        ]);

        Lesson::create([
            Lesson::COURSE_ID => $courseId,
            Lesson::TITLE => $request->title,
            Lesson::DESCRIPTION => $request->description,
            Lesson::ORDER => $request->order,
            Lesson::ADDED_BY => Auth::user()->id,
        ]);

        return redirect()->back()->with('success', 'Lesson updated successfully');
    }

    /**
     * Method lessonUpdate
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function lessonUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'order' => 'required|integer',
        ]);

        Lesson::where(Lesson::ID, $request->id)->update([
            Lesson::TITLE => $request->title,
            Lesson::DESCRIPTION => $request->description,
            Lesson::ORDER => $request->order,
        ]);

        return redirect()->back()->with('success', 'Lesson updated successfully');
    }

    /**
     * Method createTopic
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function createTopic(Request $request)
    {
        $request->validate([
            'lesson_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'order' => 'required|integer',
            'description' => 'required|string',
            'content' => 'required|string',
        ]);

        Topic::create([
            Topic::LESSON_ID => $request->lesson_id,
            Topic::TITLE => $request->title,
            Topic::DESCRIPTION => $request->description,
            Topic::CONTENT => $request->content,
            Topic::ORDER => $request->order,
            Topic::ADDED_BY => Auth::user()->id,
        ]);

        return redirect()->back()->with('success', 'Topic updated successfully');
    }

    /**
     * Method topicUpdate
     *
     * @param  $id  $id [explicite description]
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function topicUpdate($id, Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'required|integer',
            'description' => 'required|string',
            'content' => 'required|string',
        ]);

        $topic = Topic::findOrFail($id);

        $topic->update([
            Topic::TITLE => $request->title,
            Topic::DESCRIPTION => $request->description,
            Topic::CONTENT => $request->content,
            Topic::ORDER => $request->order,
        ]);

        return redirect()->back()->with('success', 'Topic updated successfully');
    }

    /**
     * Method topicDelete
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function topicDelete($id)
    {
        Topic::where(Topic::ID, $id)->delete();

        return redirect()->back()->with('success', 'Topic deleted successfully');
    }
}
