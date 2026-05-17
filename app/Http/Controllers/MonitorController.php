<?php

namespace App\Http\Controllers;

use App\Http\Resources\MonitorResource;
use App\Models\Monitor;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    public function addUrl(Request $request)
    {
        $validated = $request->validate([
            "url" => "required|string|url:http,https",
            "check_interval" => "required|integer|min:1|max:60",
            "threshold" => "required|integer"
        ]);

        $user = auth()->user();

        $exists = Monitor::where('user_id', $user->id)
            ->where('url', $validated['url'])
            ->exists();

        if ($exists) {
            return response()->json([
                "status" => false,
                "message" => "URL already exists"
            ], 422);
        }

        // create monitor
        $monitor = Monitor::create([
            "user_id" => $user->id,
            "url" => $validated['url'],
            "check_interval" => $validated['check_interval'],
            "threshhold" => $validated['threshold'],
            "status" => "pending"
        ]);

        return response()->json([
            "status" => true,
            "data" => new MonitorResource($monitor)
        ], 201);

    }


    public function fetchMonitors()
    {
        $user = auth()->user();

        $monitors = Monitor::where('user_id', $user->id)->latest()->get();

        return response()->json([
            "status" => true,
            "data" => MonitorResource::collection($monitors)
        ], 200);
    }
}
