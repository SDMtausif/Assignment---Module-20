<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ResearchItem;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'researcher') {
            $base = ResearchItem::where('researcher_id', $user->id);
            $counts = (clone $base)->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status');
            $hours = DB::table('progress_logs')->where('user_id', $user->id)->where('log_date', '>=', now()->subDays(7)->toDateString())->sum('hours');
            $overdue = (clone $base)->whereNotNull('due_date')->whereDate('due_date', '<', today())->where('status', '!=', 'done')->count();
            $deadlines = (clone $base)->whereNotNull('due_date')->where('status', '!=', 'done')->whereDate('due_date', '>=', today())->orderBy('due_date')->limit(3)->get(['id','title','due_date']);
            $reading = DB::table('papers')->where('added_by', $user->id)->select('reading_status', DB::raw('COUNT(*) as total'))->groupBy('reading_status')->pluck('total', 'reading_status');

            return ApiResponse::success(['status_counts' => $counts, 'hours_last_7_days' => (float) $hours, 'overdue_count' => $overdue, 'next_deadlines' => $deadlines, 'reading_totals' => $reading]);
        }

        $researchers = User::where('supervisor_id', $user->id)->where('role', 'researcher')
            ->with(['researchItems' => fn ($q) => $q->withMax('progressLogs', 'log_date')])
            ->get(['id','name','email']);

        $rows = $researchers->map(function ($researcher) {
            $items = $researcher->researchItems;
            return [
                'researcher' => ['id' => $researcher->id, 'name' => $researcher->name, 'email' => $researcher->email],
                'status_counts' => $items->countBy('status'),
                'overdue_count' => $items->where('status', '!=', 'done')->filter(fn ($i) => $i->due_date && $i->due_date->isPast())->count(),
                'most_recent_progress_log' => $items->max('progress_logs_max_log_date'),
            ];
        });

        return ApiResponse::success($rows);
    }
}
