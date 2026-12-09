<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\DateReference;
use App\Repositories\BookingRepository;
use App\Services\FinancialService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class AnalyticsController
{
    public function __construct(
        private readonly BookingRepository $bookings,
        private readonly FinancialService $financial,
    ) {}

    public function dashboard(Request $request): JsonResponse
    {
        $filters = $this->filters($request);
        $rows = $this->bookings->filter($filters)->get();
        $financial = $this->financial->summarize($rows, (string) $request->input('currency', 'TND'));
        $byProduct = $rows->groupBy(fn ($booking): string => (string) $booking->getRawOriginal('produit'))
            ->map(fn ($items): int => $items->count())->all();

        return ApiResponse::success([
            'booking_count' => $rows->count(),
            'financial' => $financial->value,
            'by_product' => $byProduct,
            'filters' => $filters,
        ], (string) $request->attributes->get('request_id'));
    }

    private function filters(Request $request): array
    {
        $filters = array_filter([
            'date_reference' => (string) $request->input('date_reference', DateReference::DATE_CREATION->value),
            'date_from' => $request->input('start_date'),
            'date_to' => $request->input('end_date'),
            'produit' => $request->input('product'),
            'statut' => $request->input('status'),
            'canal' => $request->input('channel'),
            'devise' => $request->input('source_currency'),
        ], static fn (mixed $value): bool => $value !== null && $value !== '');

        if (! auth()->user()->isAdmin()) {
            $filters['agence_ids'] = $this->agencyIds();
        }

        return $filters;
    }

    /** @return list<int> */
    private function agencyIds(): array
    {
        $user = auth()->user();
        $ids = $user->agency_id === null ? [] : [(int) $user->agency_id];
        $pivotIds = DB::connection('application')->table('user_agencies')
            ->where('user_id', $user->id)->pluck('agency_id')->map(fn ($id): int => (int) $id)->all();

        return array_values(array_unique(array_merge($ids, $pivotIds)));
    }
}
