<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Step extends Model
{
    protected $fillable = ['quiz_id', 'section_id', 'type', 'title', 'body', 'settings', 'sort_order', 'counts_toward_progress'];

    protected $casts = ['settings' => 'array', 'counts_toward_progress' => 'boolean'];
}
