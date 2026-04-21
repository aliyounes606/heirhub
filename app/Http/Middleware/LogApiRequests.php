<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiLog;

class LogApiRequests
{
    /**
     * Type (Before or After) and what's the difference?
     * - The first Middleware (Before) was responsible for determining whether to pass the request to the next() or not.
     * - This Middleware works as both Before (to save time) and After (to measure the time).
     * It always passes the request to next(), and then completes its work after the response is returned.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('start_time', microtime(true));

        return $next($request);
    }

    /**
     *  What if the Request fails with a 500 error? Does it get logged? How can we ensure that?
     * - The suggested solution is to use the terminate() function.
     * - This function executes *after* the response is sent to the user (whether successful or 500 Error),
     * ensuring that the error is logged and also ensuring that the user does not have to wait for the data insertion process in the database (faster performance).
     */
    public function terminate(Request $request, Response $response): void
    {
        $startTime = $request->attributes->get('start_time');

        $duration = round((microtime(true) - $startTime) * 1000);

        ApiLog::create([
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'endpoint' => $request->fullUrl(),
            'method' => $request->method(),
            'duration_ms' => $duration,
            'status_code' => $response->getStatusCode(),
        ]);
    }
}
