<?php

namespace App\Services;

final class ClarificationService
{
    public function required(string $field, string $question, array $options): array
    {
        return ['field' => $field, 'question' => $question, 'options' => array_values($options), 'required' => true];
    }
}
