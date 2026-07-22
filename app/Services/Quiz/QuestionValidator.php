<?php

namespace App\Services\Quiz;

use InvalidArgumentException;

class QuestionValidator
{
    public function validate(string $type, mixed $value, array $rules = []): bool
    {
        return match ($type) {
            'single_choice', 'yes_no', 'dropdown' => is_string($value) && $value !== '',
            'multiple_choice' => is_array($value) && count($value) >= ($rules['min'] ?? 0),
            'short_text', 'long_text', 'phone' => is_string($value) && (! ($rules['required'] ?? false) || trim($value) !== ''),
            'email' => is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
            'numeric', 'rating', 'slider' => is_numeric($value),
            'likert' => is_string($value) || is_numeric($value),
            'date' => is_string($value) && strtotime($value) !== false,
            'consent' => $value === true || $value === '1' || $value === 1,
            'information' => true,
            default => throw new InvalidArgumentException("Unsupported question type: {$type}"),
        };
    }
}
