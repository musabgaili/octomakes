<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'organisation', 'email', 'phone', 'topic', 'message', 'lang', 'source'])]
class Lead extends Model
{
    //
}
