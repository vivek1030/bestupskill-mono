<?php

namespace App\Repositories;

use Illuminate\Support\Str;
use App\Models\Course;
use App\Models\Lesson;

class CourseRepository
{
    protected $course;
    protected $lesson;

    public function __construct(Course $course, Lesson $lesson)
    {
        $this->course = $course;
        $this->lesson = $lesson;
    }

    /**
     * Get courses with optional pagination and conditions
     *
     * @param int $limit  Number of courses per page
     * @param int $page   Page number (for offset calculation)
     * @param array $conditions  Optional where conditions ['column' => 'value']
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getCourse(int $limit = 100, int $page = 1, array $conditions = [])
    {
        $offset = ($page - 1) * $limit;

        $query = $this->course->latest();

        // Apply conditions
        if (!empty($conditions)) {
            foreach ($conditions as $column => $value) {
                $query->where($column, $value);
            }
        }

        return $query->active()->offset($offset)->limit($limit)->get();
    }

    /**
     * Get all unique categories
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllCategories()
    {
        return $this->course
            ->distinct()
            ->orderBy(Course::CATEGORY)
            ->pluck(Course::CATEGORY);
    }

    /**
     * Search courses by title using LIKE
     *
     * @param string $title
     * @param int $limit
     * @param int $page
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchByTitle(string $title, int $limit = 100, int $page = 1)
    {
        $offset = ($page - 1) * $limit;

        return $this->course
            ->where(Course::TITLE, 'LIKE', '%' . $title . '%')
            ->active()
            ->latest()
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    /**
     * Get a single course by exact title
     *
     * @param string $title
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
     * Get all lessons for a specific course
     *
     * @param int $courseId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLessonsByCourseId(int $courseId)
    {
        return $this->lesson
            ->where(Lesson::COURSE_ID, $courseId)
            ->orderBy(Lesson::ORDER)
            ->get();
    }
}
