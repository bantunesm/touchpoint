<?php

namespace App\Http\Controllers\Api;

use App\Domain\Dashboard\BuildDashboardData;
use App\Domain\Dashboard\DashboardFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\DashboardRequest;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(DashboardRequest $request, BuildDashboardData $builder): JsonResponse
    {
        $filters = DashboardFilters::fromArray($request->validated());

        $dashboardData = $builder->handle($request->user(), $filters);

        return response()->json($dashboardData->toArray());
    }
}
