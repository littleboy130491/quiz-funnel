<?php

namespace App\Services\Quiz;

class ResultProfileSelector
{
    public function select(array $profiles, array $scores): ?array
    {
        usort($profiles, fn (array $a, array $b) => ($b['priority'] ?? 0) <=> ($a['priority'] ?? 0));

        foreach ($profiles as $profile) {
            if ($this->matches($profile['rules'] ?? [], $scores)) {
                return $profile;
            }
        }

        return null;
    }

    private function matches(array $rules, array $scores): bool
    {
        foreach ($rules as $category => $rule) {
            $score = $scores[$category] ?? 0;
            if (isset($rule['min']) && $score < $rule['min']) {
                return false;
            }
            if (isset($rule['max']) && $score > $rule['max']) {
                return false;
            }
        }

        return true;
    }
}
