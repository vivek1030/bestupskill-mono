<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Topic;
use App\Repositories\CourseRepository;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminSmartCourseController extends Controller
{
    /**
     * courseRepo
     *
     * @var mixed
     */
    protected $courseRepo;

    /**
     * gemini
     *
     * @var mixed
     */
    protected $openRouterService;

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
     * Method smartCourseDetails
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function smartCourseDetails($id)
    {

        $course = Course::find($id);
        if (empty($course)) {
            abort(404);
        }

        $lessons = $this->courseRepo->getLessonsWithTopicsMap($id);

        return view('admin.smart_course', [
            'course' => $course,
            'lessons' => $lessons ?? [],
        ]);
    }

    /**
     * Method createSmartTopics
     *
     * @param  $id  $id [explicite description]
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function createSmartTopics($id, Request $request)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        try {
            $data = json_decode(trim($request->content), true);

            if (! is_array($data) || empty($data)) {
                throw new Exception('The JSON input format is invalid or empty.');
            }

            DB::transaction(function () use ($data, $id) {

                $lessonOrder = 1;

                foreach ($data as $lessonTitle => $lessonData) {

                    if (
                        ! isset($lessonData['desc']) ||
                        ! isset($lessonData['topics']) ||
                        ! is_array($lessonData['topics'])
                    ) {
                        throw new Exception("Invalid lesson structure for: {$lessonTitle}");
                    }

                    $lesson = Lesson::create([
                        Lesson::COURSE_ID => $id,
                        Lesson::TITLE => $lessonTitle,
                        Lesson::DESCRIPTION => $lessonData['desc'],
                        Lesson::ORDER => $lessonOrder++,
                        Lesson::ADDED_BY => Auth::id(),
                    ]);

                    $topicOrder = 1;
                    $topics = [];

                    foreach ($lessonData['topics'] as $topicTitle) {
                        $topics[] = [
                            Topic::LESSON_ID => $lesson->id,
                            Topic::TITLE => $topicTitle,
                            Topic::DESCRIPTION => $topicTitle,
                            Topic::ORDER => $topicOrder++,
                            Topic::ADDED_BY => Auth::id(),
                        ];
                    }

                    Topic::insert($topics);
                }
            });
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'content' => 'Error: '.$e->getMessage(),
                ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Topics list saved successfully.');
    }
}
