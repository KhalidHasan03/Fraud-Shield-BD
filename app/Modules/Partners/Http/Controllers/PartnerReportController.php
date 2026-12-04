<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Controllers;

use App\Modules\Partners\Http\PartnerResponse;
use App\Modules\Partners\Http\Requests\PartnerReportRequest;
use App\Modules\Partners\Services\PartnerIdempotencyService;
use App\Modules\Partners\Services\PartnerReportService;
use App\Modules\Reporting\Models\Report;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PartnerReportController extends PartnerApiController
{
    public function store(
        PartnerReportRequest $request,
        PartnerIdempotencyService $idempotency,
        PartnerReportService $reports,
    ): JsonResponse {
        $client = $this->partner($request);

        return $idempotency->run(
            $client,
            'POST /api/v1/partner/reports',
            $request,
            function () use ($client, $request, $reports): JsonResponse {
                try {
                    $report = $reports->submit(
                        $client,
                        $request->validated(),
                        (string) $request->header('Idempotency-Key', ''),
                    );
                } catch (DomainException $exception) {
                    $conflict = str_contains($exception->getMessage(), 'external reference');

                    return PartnerResponse::error(
                        $conflict ? 'conflict' : 'validation_failed',
                        $exception->getMessage(),
                        $conflict ? 409 : 422,
                    );
                }

                return response()->json(['data' => $this->reportData($report)], 201);
            },
        );
    }

    public function show(Request $request, string $reference): JsonResponse
    {
        $client = $this->partner($request);

        $report = Report::query()
            ->where('partner_client_id', $client->getKey())
            ->where('reference', $reference)
            ->first();

        if ($report === null) {
            return PartnerResponse::error('not_found', 'Report not found.', 404);
        }

        return response()->json(['data' => $this->reportData($report)]);
    }

    /**
     * @return array<string, mixed>
     */
    private function reportData(Report $report): array
    {
        return [
            'reference' => $report->reference,
            'external_reference' => $report->external_reference,
            'status' => $report->status,
            'incident_type' => $report->incident_type,
            'submitted_at' => $report->submitted_at?->toIso8601String(),
            'updated_at' => $report->updated_at?->toIso8601String(),
        ];
    }
}
