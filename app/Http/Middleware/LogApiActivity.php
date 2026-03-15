<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class LogApiActivity
{
    public function handle(Request $request, Closure $next)
    {
        // Let request be processed
        $response = $next($request);

        try {
            // Decide what to log (trim large payloads)
            $input = $request->except(['password', 'password_confirmation', 'token']);
            $requestBody = json_encode($this->shorten($input), JSON_UNESCAPED_UNICODE);
            $responseContent = $this->extractResponseContent($response);

            activity('api')
                ->causedBy(optional($request->user())->id ? $request->user() : null)
                ->withProperties([
                    'method' => $request->method(),
                    'route' => $request->route()?->getName() ?? $request->path(),
                    'url' => $request->fullUrl(),
                    'request' => $this->shorten($input),
                    'response' => $responseContent,
                    'status' => $response->getStatusCode(),
                    'ip' => $request->ip(),
                    'user_agent' => $request->header('User-Agent'),
                    'duration_ms' => round(microtime(true) * 1000) - round(LARAVEL_START * 1000),
                ])
                ->log('API Request');

        } catch (\Throwable $e) {
            // Avoid breaking response if logging fails
            \Log::error("Activity logging failed: " . $e->getMessage());
        }

        return $response;
    }

    protected function shorten($value, $limit = 500)
    {
        $json = json_encode($value, JSON_UNESCAPED_UNICODE);
        if (strlen($json) > $limit) {
            return substr($json, 0, $limit) . '...';
        }
        return $value;
    }

    protected function extractResponseContent($response)
    {
        try {
            $content = $response->getContent();
            $decoded = json_decode($content, true);
            return is_array($decoded) ? $decoded : $this->shorten($content, 1000);
        } catch (\Throwable $e) {
            return 'unavailable';
        }
    }
}
