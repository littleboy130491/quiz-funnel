<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = ['submission_id', 'step_id', 'question_id', 'value', 'display_value', 'is_valid'];

    protected $casts = ['value' => 'array', 'is_valid' => 'boolean'];
}
