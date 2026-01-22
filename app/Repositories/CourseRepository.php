<?php

namespace App\Repositories;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Topic;
use Illuminate\Support\Str;

/**
 * CourseRepository
 */
class CourseRepository
{
    protected $course;

    protected $lesson;

    protected $topic;

    public function __construct(Course $course, Lesson $lesson, Topic $topic)
    {
        $this->course = $course;
        $this->lesson = $lesson;
        $this->topic = $topic;
    }

    /**
     * Get courses with optional pagination and conditions
     *
     * @param  int  $limit  Number of courses per page
     * @param  int  $page  Page number (for offset calculation)
     * @param  array  $conditions  Optional where conditions ['column' => 'value']
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getCourse(int $limit = 100, int $page = 1, array $conditions = [], bool $onlyActive = true)
    {
        $offset = ($page - 1) * $limit;

        $query = $this->course->latest();

        // Apply conditions
        if (! empty($conditions)) {
            foreach ($conditions as $column => $value) {
                $query->where($column, $value);
            }
        }

        // Apply active filter if requested
        if ($onlyActive) {
            $query->active();
        }

        return $query->offset($offset)->limit($limit)->get();
    }

    /**
     * Method getCourseById
     *
     * @param  int  $id  [explicite description]
     * @return void
     */
    public function getCourseById(int $id)
    {
        return $this->course->find($id);
    }

    /**
     * Method getAllCategories
     *
     * @param  $limit  $limit [explicite description]
     * @return void
     */
    public function getAllCategories($limit = null)
    {
        $query = $this->course
            ->distinct()
            ->orderBy(Course::CATEGORY);

        if ($limit) {
            $query->limit($limit);
        }

        return $query->pluck(Course::CATEGORY);
    }

    /**
     * Search courses by title using LIKE
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchByTitle(string $title, int $limit = 100, int $page = 1)
    {
        $offset = ($page - 1) * $limit;
        $searchTerm = '%'.strtolower(trim($title)).'%';

        return $this->course
            ->whereRaw('LOWER(title) LIKE ?', [$searchTerm])
            ->active()
            ->latest()
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    /**
     * Get a single course by exact title
     *
     * @return Course|null
     */
    public function getCourseByTitle(string $title)
    {
        return $this->course
            ->whereRaw('LOWER(title) = ?', [Str::lower($title)])
            ->active()
            ->first();
    }

    /**
     * Get all lessons by course ID with optional selected columns
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLessonsByCourseId(int $courseId, array $columns = ['*'])
    {
        return $this->lesson
            ->where(Lesson::COURSE_ID, $courseId)
            ->orderBy(Lesson::ORDER) // optional ordering
            ->get($columns);
    }

    /**
     * Method getLessonByCourseIdAndTitle
     *
     * @param  int  $courseId  [explicite description]
     * @param  string  $title  [explicite description]
     * @return void
     */
    public function getLessonByCourseIdAndTitle(int $courseId, string $title)
    {
        return $this->lesson
            ->where(Lesson::COURSE_ID, $courseId)
            ->whereRaw('LOWER(title) = ?', [Str::lower($title)])
            ->first();
    }

    /**
     * Get a single topic by its ID
     *
     * @return Topic|null
     */
    public function getTopicById(int $topicId, array $columns = ['*'])
    {
        return $this->topic
            ->select($columns)
            ->where(Topic::ID, $topicId)
            ->first();
    }

    /**
     * Get all topics for specific lessons
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTopicsByLessonIds(array $lessonIds, array $columns = ['*'])
    {
        return $this->topic
            ->whereIn(Topic::LESSON_ID, $lessonIds)
            ->orderBy(Topic::ORDER)
            ->get($columns);
    }

    /**
     * Method getLessonsWithTopicsMap
     *
     * @param  int  $courseId  [explicite description]
     * @return void
     */
    public function getLessonsWithTopicsMap(int $courseId)
    {
        // Fetch lessons with only required columns
        $lessons = $this->getLessonsByCourseId($courseId, [Lesson::ID, Lesson::TITLE]);
        if ($lessons->isEmpty()) {
            return [];
        }

        $lessonIds = $lessons->pluck(Lesson::ID)->toArray();

        // Fetch topics for all lessons at once
        $topicsCollection = $this->getTopicsByLessonIds($lessonIds, [Topic::ID, Topic::LESSON_ID, Topic::TITLE]);

        // Group topics by lesson_id
        $topicsByLesson = $topicsCollection
            ->groupBy(Topic::LESSON_ID)
            ->map(fn ($topics) => $topics->map(fn ($topic) => [
                'topicId' => $topic->id,
                'topicTitle' => $topic->title,
            ])->toArray())
            ->toArray();

        // Map lessons with their topics
        return $lessons->map(fn ($lesson) => [
            'lessonId' => $lesson->id,
            'lessonTitle' => $lesson->title,
            'topics' => $topicsByLesson[$lesson->id] ?? [],
        ])->toArray();
    }
}
