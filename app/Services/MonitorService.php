<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MonitorService
{
    public function makeRequest(string $url): array
    {
        $headers = [
            'accept' => 'application/json',
            'content-type' => 'application/json',
        ];

        $response = Http::withHeaders($headers)->get($url);
        $status = $response->status();
        $responseTime = $response->transferStats
            ? round($response->transferStats->getTransferTime() * 1000)
            : null;

        if ($response->successful()) {
            return [
                'response' => 'success',
                'code' => $status,
                'latency' => $responseTime
            ];
        }

        if ($response->serverError()) {
            return [
                'response' => 'failed',
                'type' => 'server_error',
                'code' => $status,
                'latency' => $responseTime
            ];
        }

        if ($response->clientError()) {
            return [
                'response' => 'failed',
                'type' => 'client_error',
                'code' => $status,
                'latency' => $responseTime
            ];
        }

        return [
            'response' => 'failed',
            'type' => 'unknown',
            'code' => $status,
            'latency' => $responseTime
        ];
    }
}