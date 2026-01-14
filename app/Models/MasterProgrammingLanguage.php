<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterProgrammingLanguage extends Model
{
    protected $table = 'master_programming_language';

    public const ID = 'id';

    public const NAME = 'name';

    public const LANGUAGE = 'language';

    public const SAMPLE_CODE = 'sample_code';

    public const VERSION = 'version';

    protected $fillable = [
        self::NAME,
        self::LANGUAGE,
        self::SAMPLE_CODE,
        self::VERSION,
    ];
}
