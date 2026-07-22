<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchingRule extends Model
{
    protected $fillable = ['quiz_id', 'step_id', 'conditions', 'target_step_id', 'priority'];

    protected $casts = ['conditions' => 'array'];
}
