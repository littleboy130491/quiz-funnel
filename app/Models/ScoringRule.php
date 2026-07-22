<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoringRule extends Model
{
    protected $fillable = ['quiz_id', 'question_id', 'choice_id', 'category', 'operation', 'points', 'conditions'];

    protected $casts = ['conditions' => 'array'];
}
