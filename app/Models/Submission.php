<?php

namespace App\Models;

use App\Enums\SubmissionStatus;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = ['quiz_version_id', 'public_token', 'status', 'current_step_id', 'respondent', 'result_snapshot', 'started_at', 'completed_at'];

    protected $casts = [
        'status' => SubmissionStatus::class,
        'respondent' => 'array',
        'result_snapshot' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}
