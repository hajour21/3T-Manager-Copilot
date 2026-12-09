<?php

namespace App\DTOs;

final readonly class ChatGatewayResponse
{
    public function __construct(
        public string $status,
        public ?string $answer = null,
        public array $data = [],
        public ?array $clarification = null,
        public array $warnings = [],
        public array $trace = [],
    ) {}
}
