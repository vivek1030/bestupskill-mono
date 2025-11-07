<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $table = 'lessons';

    public const ID          = 'id';
    public const COURSE_ID   = 'course_id';
    public const TITLE       = 'title';
    public const DESCRIPTION = 'description';
    public const ORDER       = 'order';
    public const ADDED_BY    = 'added_by';

    protected $fillable = [
        self::ID,
        self::COURSE_ID,
        self::TITLE,
        self::DESCRIPTION,
        self::ORDER,
        self::ADDED_BY,
    ];
}
