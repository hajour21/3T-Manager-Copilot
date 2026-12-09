<?php

namespace Tests\Feature;

use Tests\TestCase;

class EvaluationArtifactsTest extends TestCase
{
    public function test_benchmark_contains_thirty_cases_and_required_fields(): void
    {
        $path = base_path('../../evaluation/questions.json');
        $questions = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $this->assertCount(30, $questions);
        $this->assertGreaterThanOrEqual(20, count(array_filter($questions, fn (array $question): bool => in_array($question['category'], [
            'finance', 'comparison', 'bookings', 'ranking', 'cancellations', 'finance_trend', 'destination',
        ], true))));

        foreach ($questions as $question) {
            $this->assertArrayHasKey('question_id', $question);
            $this->assertArrayHasKey('question', $question);
            $this->assertArrayHasKey('category', $question);
        }
    }

    public function test_ground_truth_is_generated_for_every_question_without_ai_score(): void
    {
        $questions = json_decode((string) file_get_contents(base_path('../../evaluation/questions.json')), true, 512, JSON_THROW_ON_ERROR);
        $groundTruth = json_decode((string) file_get_contents(base_path('../../evaluation/ground_truth.json')), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame(array_column($questions, 'question_id'), array_column($groundTruth, 'question_id'));
        $this->assertSame('2026-08-15', $groundTruth[0]['reference_date']);
        $this->assertSame('0.01', $groundTruth[0]['numerical_tolerance']);
        $this->assertArrayNotHasKey('ai_score', $groundTruth[0]);
    }
}
