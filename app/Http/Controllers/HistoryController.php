<?php

namespace App\Http\Controllers;

use App\Http\Resources\HistoryResource;
use App\Models\History;
use App\Models\Monitor;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function fetchHistory(Request $request, $id)
    {
        $page = $request->query("page", 1);
        $perPage = min($request->query("per_page", 15), 100);

        $monitor = Monitor::where('id', $id)
            ->where('user_id', auth()->user()->id)
            ->first();

        if (!$monitor) {
            return response()->json(["message" => "Monitor not found."], 404);
        }

        $history = History::where('monitor_id', $monitor->id)
            ->orderBy('checked_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            "data" => HistoryResource::collection($history),
            "meta" => [
                "current_page" => $history->currentPage(),
                "per_page" => $history->perPage(),
                "total" => $history->total(),
            ]
        ]);
    }
}
