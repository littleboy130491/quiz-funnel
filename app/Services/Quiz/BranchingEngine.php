<?php

namespace App\Services\Quiz;

class BranchingEngine
{
    public function resolveNextStep(array $steps, string|int $currentStepId, array $answers, array $rules): string|int|null
    {
        foreach ($rules as $rule) {
            if (($rule['step_id'] ?? null) !== $currentStepId) {
                continue;
            }

            if ($this->conditionsMatch($rule['conditions'] ?? [], $answers)) {
                return $rule['target_step_id'] ?? null;
            }
        }

        $ids = array_values(array_map(fn (array $step) => $step['id'], $steps));
        $index = array_search($currentStepId, $ids, true);

        return $index === false ? null : ($ids[$index + 1] ?? null);
    }

    private function conditionsMatch(array $conditions, array $answers): bool
    {
        foreach ($conditions as $condition) {
            $actual = $answers[$condition['question_id'] ?? ''] ?? null;
            $expected = $condition['value'] ?? null;
            $operator = $condition['operator'] ?? 'equals';

            $matches = match ($operator) {
                'equals' => $actual === $expected,
                'not_equals' => $actual !== $expected,
                'contains' => is_array($actual) && in_array($expected, $actual, true),
                default => false,
            };

            if (! $matches) {
                return false;
            }
        }

        return true;
    }
}
