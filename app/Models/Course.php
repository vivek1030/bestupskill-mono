<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $table = 'courses';

    public const TITLE = 'title';
    public const DESCRIPTION = 'description';
    public const CATEGORY = 'category';
    public const DIFFICULTY_LEVEL = 'difficulty_level';
    public const IS_PAID = 'is_paid';
    public const IS_ACTIVE = 'is_active';
    public const ADDED_BY = 'added_by';

    // Fillable fields
    protected $fillable = [
        self::TITLE,
        self::DESCRIPTION,
        self::CATEGORY,
        self::DIFFICULTY_LEVEL,
        self::IS_PAID,
        self::IS_ACTIVE,
        self::ADDED_BY,
    ];

    /**
     * Course statuses
     */
    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;

    // Difficulty levels
    public const LEVEL_BEGINNER = 1;
    public const LEVEL_INTERMEDIATE = 2;
    public const LEVEL_HARD = 3;

    public const DIFFICULTY_LEVELS = [
        self::LEVEL_BEGINNER => 'Beginner',
        self::LEVEL_INTERMEDIATE => 'Intermediate',
        self::LEVEL_HARD => 'Hard',
    ];

    /**
     * Get difficulty label
     *
     * @return string
     */
    public function getDifficultyLevel(): string
    {
        return self::DIFFICULTY_LEVELS[$this->{self::DIFFICULTY_LEVEL}] ?? 'Unknown';
    }

    /**
     * Get title as slug
     *
     * @return string
     */
    public function getTitleSlug(): string
    {
        return Str::slug($this->{self::TITLE});
    }

    /**
     * Get category as slug
     *
     * @return string
     */
    public function getCategorySlug(): string
    {
        return Str::slug($this->{self::CATEGORY});
    }

    /**
     * Scope for active courses
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', self::STATUS_ACTIVE);
    }
}
