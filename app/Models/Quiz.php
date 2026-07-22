<?php

namespace App\Models;

use App\Enums\QuizStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'status', 'branding', 'published_version_id'];

    protected $casts = [
        'status' => QuizStatus::class,
        'branding' => 'array',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(QuizVersion::class);
    }
}
