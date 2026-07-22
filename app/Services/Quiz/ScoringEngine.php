<?php

namespace App\Services\Quiz;

class ScoringEngine
{
    public function score(array $answers, array $rules): array
    {
        $totals = [];

        foreach ($rules as $rule) {
            $questionId = $rule['question_id'] ?? null;
            if ($questionId === null || ! array_key_exists($questionId, $answers)) {
                continue;
            }

            $category = $rule['category'] ?? 'default';
            $operation = $rule['operation'] ?? 'add';
            $points = (float) ($rule['points'] ?? 0);
            $totals[$category] ??= 0.0;

            if ($operation === 'assign') {
                $totals[$category] = $points;
            } elseif ($operation === 'subtract') {
                $totals[$category] -= $points;
            } else {
                $totals[$category] += $points;
            }
        }

        return $totals;
    }
}
