<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultProfile extends Model
{
    protected $fillable = ['quiz_id', 'name', 'summary', 'rules', 'priority', 'content', 'next_actions'];

    protected $casts = ['rules' => 'array', 'content' => 'array', 'next_actions' => 'array'];
}
