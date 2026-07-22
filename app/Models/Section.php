<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = ['quiz_id', 'title', 'description', 'sort_order', 'progress_mode'];
}
