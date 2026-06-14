<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Services\DashboardService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard)
    {
    }

    /**
     * GET /api/dashboard — MANAGER only: aggregate counts for the admin portal.
     */
    public function summary(): JsonResponse
    {
        try {
            return response()->json($this->dashboard->getSummary(), 200);
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }
}
