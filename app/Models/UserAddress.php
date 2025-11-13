<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $table = 'user_addresses';

    public const ID = 'id';

    public const USER_ID = 'user_id';

    public const STREET_ADDRESS = 'street_address';

    public const CITY = 'city';

    public const STATE = 'state';

    public const POSTAL_CODE = 'postal_code';

    public const COUNTRY = 'country';

    public const ADDRESS_TYPE = 'address_type';

    protected $fillable = [
        self::ID,
        self::USER_ID,
        self::STREET_ADDRESS,
        self::CITY,
        self::STATE,
        self::POSTAL_CODE,
        self::COUNTRY,
        self::ADDRESS_TYPE,
    ];
}
