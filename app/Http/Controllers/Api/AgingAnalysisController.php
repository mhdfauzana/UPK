<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicDividenResource;
use App\Services\AgingAnalysisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgingAnalysisController extends Controller
{
    public function __construct(public AgingAnalysisService $agingAnalysisService) {}

    /**
     * Get aging summary and risk categorization of unclaimed UPK funds.
     */
    public function index(): JsonResponse
    {
        $report = $this->agingAnalysisService->analyzeUnclaimedFunds();

        return response()->json([
            'status' => 'success',
            'data' => $report,
        ]);
    }

    /**
     * Get detailed list of expiring / aging unclaimed dividends.
     */
    public function expiring(Request $request): JsonResponse
    {
        $months = (int) $request->input('months', 12);
        $expiring = $this->agingAnalysisService->getAgingDividends($months);

        return response()->json([
            'cutoff_months' => $months,
            'total_items' => $expiring->count(),
            'data' => PublicDividenResource::collection($expiring),
        ]);
    }
}
