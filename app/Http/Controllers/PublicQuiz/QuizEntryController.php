<?php

namespace App\Http\Controllers\PublicQuiz;

class QuizEntryController
{
    public function show(string $slug): array
    {
        return ['view' => 'quiz.entry', 'slug' => $slug];
    }
}
