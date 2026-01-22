<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscription extends Model
{
    protected $table = 'newsletter_subscriptions';

    public const ID = 'id';

    public const EMAIL = 'email';

    public const STATUS = 'status';

    public const SOURCE = 'source';

    protected $fillable = [
        self::EMAIL,
        self::STATUS,
        self::SOURCE,
    ];
}
