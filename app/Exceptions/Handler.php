<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel|string>
     */
    protected $levels = [
        // Customize exception log levels here
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        // Add exceptions not to report
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($request->expectsJson()) {
            activity('api')
                ->causedBy(auth()->user())
                ->withProperties([
                    'status' => 'failed',
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'error' => $e->getMessage(),
                    'code' => $e->getCode(),
                    'payload' => $request->except(['password']),
                ])
                ->log('API request failed');
        }

        return parent::render($request, $e);
    }

    public function invalidJson($request, ValidationException $exception)
    {
        activity('validation')
            ->causedBy(auth()->user())
            ->withProperties([
                'status' => 'failed',
                'errors' => $exception->errors(),
                'url' => $request->fullUrl(),
            ])
            ->log('Validation failed');

        return parent::invalidJson($request, $exception);
    }

    /**
     * Customize the response for unauthenticated users.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return response()->json([
            'message' => 'Unauthenticated.'
        ], 401);
    }
}
