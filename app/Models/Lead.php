<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'organisation', 'email', 'phone', 'topic', 'message', 'lang', 'source', 'is_spam', 'spam_reason'])]
class Lead extends Model
{
    protected function casts(): array
    {
        return [
            'is_spam' => 'boolean',
        ];
    }
}
