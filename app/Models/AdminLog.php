<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['actor', 'target', 'action'])]
class AdminLog extends Model
{
    public const UPDATED_AT = null;

    public static function record(User $actor, User $target, string $action): void
    {
        static::create(['actor' => $actor->username, 'target' => $target->username, 'action' => $action]);
    }
}
