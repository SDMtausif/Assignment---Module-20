<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaperResource;
use App\Models\Paper;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class ReadingListController extends Controller
{
    public function __invoke(Request $request)
    {
        $papers = Paper::where('added_by', $request->user()->id)->orderBy('title')->get()->groupBy('reading_status');
        return ApiResponse::success($papers->map(fn ($group) => PaperResource::collection($group)));
    }
}
