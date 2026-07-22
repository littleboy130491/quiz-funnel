<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Choice extends Model
{
    protected $fillable = ['question_id', 'label', 'value', 'description', 'media_path', 'score', 'branch_to_step_id', 'is_exclusive', 'sort_order'];

    protected $casts = ['score' => 'array', 'is_exclusive' => 'boolean'];
}
