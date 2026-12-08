<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgressLogRequest;
use App\Models\ProgressLog;
use App\Models\ResearchItem;
use App\Support\ApiResponse;

class ProgressLogController extends Controller
{
    public function store(StoreProgressLogRequest $request, ResearchItem $item)
    {
        $this->authorize('logProgress', $item);
        $log = ProgressLog::create([
            ...$request->validated(),
            'research_item_id' => $item->id,
            'user_id' => $request->user()->id,
        ]);
        return ApiResponse::success($log, 'Progress logged.', 201);
    }
}
