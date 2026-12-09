<?php

namespace Tests\Unit\Services;

use App\Models\Conversation;
use App\Services\FastApiGateway;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FastApiGatewayTest extends TestCase
{
    public function test_valid_response_is_mapped_and_correlated(): void
    {
        config(['3t.ai.url' => 'http://fastapi.test', '3t.ai.token' => 'secret-token', '3t.ai.timeout' => 3]);
        Http::fake(['http://fastapi.test/*' => Http::response(['status' => 'success', 'answer' => 'Réponse validée', 'data' => ['x' => 1]], 200)]);

        $result = (new FastApiGateway)->answer(new Conversation(['id' => 'abc']), 'Question', ['recent' => []]);

        $this->assertSame('success', $result->status);
        $this->assertSame('Réponse validée', $result->answer);
        Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer secret-token') && $request->url() === 'http://fastapi.test/internal/v1/chat');
    }

    public function test_missing_token_and_invalid_json_are_not_treated_as_business_answers(): void
    {
        config(['3t.ai.url' => 'http://fastapi.test', '3t.ai.token' => '']);
        $missing = (new FastApiGateway)->answer(new Conversation(['id' => 'abc']), 'Question');
        $this->assertSame('service_unavailable', $missing->status);

        config(['3t.ai.token' => 'secret-token']);
        Http::fake(['http://fastapi.test/*' => Http::response(['unexpected' => true], 200)]);
        $invalid = (new FastApiGateway)->answer(new Conversation(['id' => 'abc']), 'Question');
        $this->assertSame('error', $invalid->status);
    }
}
