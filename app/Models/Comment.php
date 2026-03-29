<?php

// Aula 05.7
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    protected $fillable = [
        'content',
    ];

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }
}
