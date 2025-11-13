<?php

namespace App\Models;

use App\Enums\GenderType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class UserProfile extends Model
{
    use HasFactory;

    protected $table = 'user_profiles';

    // Column constants
    public const ID = 'id';

    public const USER_ID = 'user_id';

    public const BIO = 'bio';

    public const FIRST_NAME = 'first_name';

    public const LAST_NAME = 'last_name';

    public const PHONE_NUMBER = 'phone_number';

    public const DATE_OF_BIRTH = 'date_of_birth';

    public const GENDER = 'gender';

    protected $fillable = [
        self::ID,
        self::USER_ID,
        self::BIO,
        self::FIRST_NAME,
        self::LAST_NAME,
        self::PHONE_NUMBER,
        self::DATE_OF_BIRTH,
        self::GENDER,
    ];

    protected $casts = [
        self::GENDER => GenderType::class,
    ];

    /**
     * Boot method to validate gender before saving.
     */
    protected static function booted(): void
    {
        static::saving(function ($model) {
            $genderValue = $model->gender instanceof GenderType
                ? $model->gender->value
                : $model->gender;

            if (! in_array($genderValue, array_column(GenderType::cases(), 'value'), true)) {
                throw ValidationException::withMessages([
                    'gender' => 'Invalid gender value',
                ]);
            }
        });
    }
}
