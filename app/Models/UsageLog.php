<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsageLog extends Model
{
    protected $fillable = ['provider', 'model', 'task_type', 'prompt_tokens', 'completion_tokens', 'estimated_cost', 'status', 'related_type', 'related_id'];
}
