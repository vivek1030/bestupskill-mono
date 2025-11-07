<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Topic extends Model
{
    use HasFactory;

    protected $table = 'topics';

    // Column constants
    public const ID   = 'id';
    public const LESSON_ID   = 'lesson_id';
    public const TITLE       = 'title';
    public const DESCRIPTION = 'description';
    public const CONTENT     = 'content';
    public const ORDER       = 'order';
    public const ADDED_BY    = 'added_by';

    protected $fillable = [
        self::ID,
        self::LESSON_ID,
        self::TITLE,
        self::DESCRIPTION,
        self::CONTENT,
        self::ORDER,
        self::ADDED_BY,
    ];

    /**
     * Generate a URL-friendly slug from the topic title
     *
     * @return string
     */
    public function getSlug(): string
    {
        return Str::slug($this->{self::TITLE});
    }
}
