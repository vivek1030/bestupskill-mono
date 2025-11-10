<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\RoleEnum;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    public const ID         = 'id';
    public const USERNAME   = 'username';
    public const EMAIL      = 'email';
    public const PASSWORD   = 'password';
    public const ROLE       = 'role';
    public const IS_ACTIVE  = 'is_active';
    public const PROVIDER   = 'provider';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    protected $fillable = [
        self::USERNAME,
        self::EMAIL,
        self::PASSWORD,
        self::ROLE,
        self::IS_ACTIVE,
        self::PROVIDER,
    ];

    // Hide sensitive attributes
    protected $hidden = [
        self::PASSWORD
    ];

    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes[self::PASSWORD] = bcrypt($value);
        }
    }

    protected $casts = [
        self::ROLE => RoleEnum::class
    ];
}
