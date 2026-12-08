<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResearchItemRequest;
use App\Http\Requests\SyncResearchItemPapersRequest;
use App\Http\Requests\UpdateResearchItemRequest;
use App\Http\Resources\ResearchItemResource;
use App\Models\Paper;
use App\Models\ResearchItem;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ResearchItemController extends Controller
{
    public function index(Request $request)
    {
        $items = ResearchItem::visibleTo($request->user())
            ->with(['researcher:id,name,email,role,supervisor_id', 'creator:id,name,email', 'papers', 'progressLogs'])
            ->latest()->paginate(15);

        return ApiResponse::success(ResearchItemResource::collection($items)->response()->getData(true));
    }

    public function store(StoreResearchItemRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        if ($user->role === 'researcher') {
            $data['researcher_id'] = $user->id;
        } else {
            if (empty($data['researcher_id'])) {
                throw ValidationException::withMessages(['researcher_id' => 'A researcher is required.']);
            }

            $researcher = User::whereKey($data['researcher_id'])
                ->where('role', 'researcher')
                ->where('supervisor_id', $user->id)
                ->first();

            if (!$researcher) {
                return ApiResponse::error('Researcher not found.', 404);
            }
        }

        if (($data['status'] ?? 'planned') === 'blocked' && empty($data['blocked_reason'])) {
            throw ValidationException::withMessages(['blocked_reason' => 'A reason is required for blocked items.']);
        }

        $data['created_by'] = $user->id;
        $item = ResearchItem::create($data)->load(['researcher', 'creator', 'papers']);

        return ApiResponse::success(new ResearchItemResource($item), 'Research item created.', 201);
    }

    public function update(UpdateResearchItemRequest $request, ResearchItem $item)
    {
        $this->authorize('update', $item);
        $data = $request->validated();

        if (($data['status'] ?? $item->status) === 'blocked'
            && empty($data['blocked_reason'] ?? $item->blocked_reason)) {
            throw ValidationException::withMessages(['blocked_reason' => 'A reason is required for blocked items.']);
        }

        $item->update($data);

        return ApiResponse::success(
            new ResearchItemResource($item->load(['researcher', 'creator', 'papers'])),
            'Research item updated.'
        );
    }

    public function destroy(ResearchItem $item)
    {
        $this->authorize('delete', $item);
        $item->delete();

        return ApiResponse::success(null, 'Research item deleted.');
    }

    public function syncPapers(SyncResearchItemPapersRequest $request, ResearchItem $item)
    {
        $this->authorize('attachPapers', $item);

        $ids = $request->validated('paper_ids');
        $allowedIds = Paper::whereIn('id', $ids)
            ->where('added_by', $request->user()->id)
            ->pluck('id')
            ->all();

        if (count($allowedIds) !== count($ids)) {
            return ApiResponse::error('One or more papers are not available to this user.', 403);
        }

        $item->papers()->sync($allowedIds);

        return ApiResponse::success($item->load('papers')->papers, 'Papers synchronized.');
    }
}
