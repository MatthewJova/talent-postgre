<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequestTiming
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!env('PERF_LOG')) {
            return $next($request);
        }

        $start = microtime(true);

        $connectMs = -1;
        try {
            $connectStart = microtime(true);
            DB::connection()->getPdo();
            $connectMs = (microtime(true) - $connectStart) * 1000;
        } catch (\Throwable) {
            // leave -1: connection failed or no DB needed
        }

        $queryCount = 0;
        $dbMs = 0.0;
        DB::listen(function ($query) use (&$queryCount, &$dbMs) {
            $queryCount++;
            $dbMs += $query->time ?? 0;
        });

        $response = $next($request);

        $totalMs = (microtime(true) - $start) * 1000;

        Log::info(sprintf(
            '[perf] %s %s status=%d total=%dms db_connect=%dms queries=%d db_query=%dms',
            $request->method(),
            $request->getPathInfo(),
            $response->getStatusCode(),
            $totalMs,
            $connectMs,
            $queryCount,
            $dbMs
        ));

        return $response;
    }
}
