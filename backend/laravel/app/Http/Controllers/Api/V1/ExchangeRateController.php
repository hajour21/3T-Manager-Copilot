<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\ExchangeRateConversionRequest;
use App\Services\CurrencyService;
use App\Support\ApiResponse;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;

final class ExchangeRateController
{
    public function __construct(private readonly CurrencyService $currency) {}

    public function convert(ExchangeRateConversionRequest $request): JsonResponse
    {
        try {
            $result = $this->currency->convert(
                $request->string('date')->toString(),
                $request->string('amount')->toString(),
                $request->string('source_currency')->toString(),
                $request->string('target_currency')->toString(),
            );
        } catch (QueryException) {
            return ApiResponse::error('BUSINESS_DATABASE_UNAVAILABLE', 'La base métier est indisponible.', $this->requestId($request), 503);
        }

        return ApiResponse::success([
            'amount' => $result->amount,
            'source_currency' => $result->sourceCurrency,
            'target_currency' => $result->targetCurrency,
            'date' => $result->date,
            'available' => $result->available,
            'source_rate' => $result->sourceRate,
            'target_rate' => $result->targetRate,
        ], $this->requestId($request));
    }

    private function requestId(ExchangeRateConversionRequest $request): string
    {
        return (string) $request->attributes->get('request_id');
    }
}
