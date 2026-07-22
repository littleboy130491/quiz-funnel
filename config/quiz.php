<?php

return [
    'session_token_length' => 48,
    'abandoned_session_days' => 14,
    'progress_modes' => ['hidden', 'step_count', 'percentage', 'section'],
    'question_types' => [
        'single_choice', 'multiple_choice', 'yes_no', 'short_text', 'long_text',
        'email', 'phone', 'numeric', 'rating', 'likert', 'slider', 'dropdown',
        'date', 'consent', 'information',
    ],
    'ai' => [
        'provider' => 'openrouter',
        'default_model' => env('OPENROUTER_DEFAULT_MODEL'),
        'fallback_model' => env('OPENROUTER_FALLBACK_MODEL'),
        'timeout' => (int) env('AI_REQUEST_TIMEOUT', 60),
        'max_tokens_per_task' => (int) env('AI_MAX_TOKENS_PER_TASK', 8000),
        'human_review_required' => true,
    ],
];
