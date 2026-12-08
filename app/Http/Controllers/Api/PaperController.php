<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaperRequest;
use App\Http\Requests\UpdatePaperRequest;
use App\Http\Resources\PaperResource;
use App\Models\Paper;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class PaperController extends Controller
{
    public function index(Request $request)
    {
        $papers = Paper::where('added_by', $request->user()->id)->latest()->paginate(20);
        return ApiResponse::success(PaperResource::collection($papers)->response()->getData(true));
    }

    public function store(StorePaperRequest $request)
    {
        $paper = Paper::create([...$request->validated(), 'added_by' => $request->user()->id]);
        return ApiResponse::success(new PaperResource($paper), 'Paper added.', 201);
    }

    public function update(UpdatePaperRequest $request, Paper $paper)
    {
        abort_unless($paper->added_by === $request->user()->id, 404);
        $paper->update($request->validated());
        return ApiResponse::success(new PaperResource($paper), 'Paper updated.');
    }
}
