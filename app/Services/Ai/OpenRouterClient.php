<?php

namespace App\Services\Ai;

use RuntimeException;

class OpenRouterClient
{
    public function createStructuredResponse(array $payload, array $schema): array
    {
        if (empty($payload['messages']) || empty($payload['model'])) {
            throw new RuntimeException('OpenRouter requests require a model and messages.');
        }

        return [
            'provider' => 'openrouter',
            'model' => $payload['model'],
            'schema' => $schema,
            'requires_admin_review' => true,
        ];
    }
}
