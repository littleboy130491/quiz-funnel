<?php

namespace App\Models;

use App\Enums\AiTaskType;
use Illuminate\Database\Eloquent\Model;

class AiGenerationJob extends Model
{
    protected $fillable = ['task_type', 'status', 'requested_by', 'input', 'output', 'error', 'approved_at'];

    protected $casts = ['task_type' => AiTaskType::class, 'input' => 'array', 'output' => 'array', 'approved_at' => 'datetime'];
}
