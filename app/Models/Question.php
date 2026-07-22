<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['step_id', 'type', 'label', 'help_text', 'validation', 'is_required'];

    protected $casts = ['validation' => 'array', 'is_required' => 'boolean'];
}
