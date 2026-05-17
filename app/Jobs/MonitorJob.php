<?php

namespace App\Jobs;

use App\Models\Monitor;
use App\Notifications\SendUptimeNotification;
use App\Services\MonitorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MonitorJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(MonitorService $monitorService): void
    {
        // fetch all URL's to be monitored
        /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Monitor> $monitors */
        $monitors = Monitor::with('user')->where(function ($query) {
            $query->whereRaw('last_checked_at < NOW() - INTERVAL check_interval MINUTE')
                ->orWhereNull('last_checked_at');
        })->get();

        foreach ($monitors as $monitor) {
            try {
                $response = $monitorService->makeRequest($monitor->url);
                $success = $response['response'] === 'success';
                $status = $success ? 'up' : 'down';

                // using a cache, we can store the failure count to run the requests within the threshold
                $key = "monitor_failures:{$monitor->id}";

                if ($success) {
                    Cache::forget($key);
                    $status = 'up';
                } else {
                    $count = Cache::increment($key);
                    Log::info('Failure count', ['monitor_id' => $monitor->id, 'count' => $count, 'threshold' => $monitor->threshhold]);

                    if ($count < $monitor->threshhold) {
                        // update last checked at value
                        $monitor->update(['last_checked_at' => now(), 'status' => 'down']);

                        continue;
                    }

                    Cache::forget($key);
                    $status = 'down';
                }

                // update history
                $response_time_ms = $response['latency'];

                $monitor->history()->create([
                    "status_code" => $response['code'],
                    "response_time_ms" => $response_time_ms,
                    "is_up" => $status === 'up',
                    "checked_at" => now()
                ]);

                // compare status and fire notification
                if ($status !== $monitor->status) {
                    $monitor->user->notify(new SendUptimeNotification($monitor));
                }

                // calculate uptime percentage
                $history = $monitor->history()->count();
                $upStatus = $monitor->history()->where("is_up", true)->count();

                $uptimePercentage = $history > 0 ? round(($upStatus / $history) * 100, 2) : null;

                // update monitor
                $monitor->update([
                    "status" => $status,
                    "last_checked_at" => now(),
                    "uptime_percentage" => $uptimePercentage
                ]);

                Log::info('Monitor updated', ['monitor_id' => $monitor->id, 'status' => $status]);
            } catch (\Exception $e) {
                Log::error('Monitor check failed', [
                    'monitor_id' => $monitor->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

            }

        }

    }
}
