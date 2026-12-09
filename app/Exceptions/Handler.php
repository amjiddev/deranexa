<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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
            // Log detailed error information for debugging
            if (app()->environment(['production', 'staging'])) {
                Log::error('Application Exception', [
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'url' => request()->fullUrl(),
                    'user_id' => auth()->id(),
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            // Report to external services (Sentry, Bugsnag, etc.)
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        });

        // Handle specific exceptions
        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Resource not found.',
                    'error' => 'NOT_FOUND',
                ], 404);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Resource not found.',
                ], 404);
            }

            return response()->view('errors.404', ['exception' => $e], 404);
        });

        $this->renderable(function (MethodNotAllowedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Method not allowed.',
                    'error' => 'METHOD_NOT_ALLOWED',
                ], 405);
            }

            return response()->view('errors.405', ['exception' => $e], 405);
        });

        $this->renderable(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Validation failed.',
                    'error' => 'VALIDATION_FAILED',
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        // Handle 403 (Access Denied) exceptions
        $this->renderable(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Access denied.',
                    'error' => 'FORBIDDEN',
                ], 403);
            }

            // If user is authenticated, check their role
            if (auth()->check()) {
                $user = auth()->user();
                // If user has 'viewer' role, redirect to landing page
                if ($user->hasRole('viewer')) {
                    return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
                }
                // For other authenticated users, redirect to dashboard
                return redirect()->route('dashboard')->with('error', 'You do not have permission to access this page.');
            }

            // For unauthenticated users (guests), redirect to landing page
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        });

        // Handle generic 403 HttpExceptions
        $this->renderable(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 403) {
                if ($request->is('api/*')) {
                    return response()->json([
                        'message' => 'Access denied.',
                        'error' => 'FORBIDDEN',
                    ], 403);
                }

                // If user is authenticated, check their role
                if (auth()->check()) {
                    $user = auth()->user();
                    // If user has 'viewer' role, redirect to landing page
                    if ($user->hasRole('viewer')) {
                        return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
                    }
                    // For other authenticated users, redirect to dashboard
                    return redirect()->route('dashboard')->with('error', 'You do not have permission to access this page.');
                }

                // For unauthenticated users (guests), redirect to landing page
                return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
            }

            return null;
        });
    }

    /**
     * Convert an authentication exception into a response.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Unauthenticated.',
                'error' => 'UNAUTHENTICATED',
            ], 401);
        }

        return redirect()->guest(route('login'));
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Handle API requests differently
        if ($request->is('api/*') || $request->expectsJson()) {
            return $this->handleApiException($request, $e);
        }

        // Handle maintenance mode
        if ($this->isMaintenanceMode($e)) {
            return response()->view('errors.503', [], 503);
        }

        // Handle rate limiting
        if ($this->isRateLimitException($e)) {
            return response()->view('errors.429', ['exception' => $e], 429);
        }

        // Handle CSRF token mismatch
        if ($this->isTokenMismatchException($e)) {
            return redirect()->back()
                ->withInput($request->except('_token'))
                ->withErrors(['_token' => 'Your session has expired. Please try again.']);
        }

        return parent::render($request, $e);
    }

    /**
     * Handle API exceptions with consistent JSON responses.
     */
    protected function handleApiException($request, Throwable $e)
    {
        $statusCode = 500;
        $errorCode = 'INTERNAL_ERROR';
        $message = 'An internal server error occurred.';

        if ($e instanceof HttpException) {
            $statusCode = $e->getStatusCode();
            $message = $e->getMessage() ?: Response::$statusTexts[$statusCode] ?? 'Unknown error';
            $errorCode = $this->getErrorCode($statusCode);
        } elseif ($e instanceof ValidationException) {
            $statusCode = 422;
            $message = 'Validation failed.';
            $errorCode = 'VALIDATION_FAILED';
        } elseif ($e instanceof AuthenticationException) {
            $statusCode = 401;
            $message = 'Unauthenticated.';
            $errorCode = 'UNAUTHENTICATED';
        }

        $response = [
            'message' => $message,
            'error' => $errorCode,
        ];

        // Add validation errors if applicable
        if ($e instanceof ValidationException) {
            $response['errors'] = $e->errors();
        }

        // Add debug information in development
        if (app()->environment(['local', 'development']) && !($e instanceof HttpException)) {
            $response['debug'] = [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ];
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Get error code based on HTTP status code.
     */
    protected function getErrorCode(int $statusCode): string
    {
        return match ($statusCode) {
            400 => 'BAD_REQUEST',
            401 => 'UNAUTHENTICATED',
            403 => 'FORBIDDEN',
            404 => 'NOT_FOUND',
            405 => 'METHOD_NOT_ALLOWED',
            409 => 'CONFLICT',
            422 => 'VALIDATION_FAILED',
            429 => 'TOO_MANY_REQUESTS',
            500 => 'INTERNAL_ERROR',
            503 => 'SERVICE_UNAVAILABLE',
            default => 'HTTP_ERROR',
        };
    }

    /**
     * Check if the exception is a maintenance mode exception.
     */
    protected function isMaintenanceMode(Throwable $e): bool
    {
        return $e instanceof \Symfony\Component\HttpKernel\Exception\HttpException 
            && $e->getStatusCode() === 503;
    }

    /**
     * Check if the exception is a rate limit exception.
     */
    protected function isRateLimitException(Throwable $e): bool
    {
        return $e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException
            || ($e instanceof HttpException && $e->getStatusCode() === 429);
    }

    /**
     * Check if the exception is a CSRF token mismatch.
     */
    protected function isTokenMismatchException(Throwable $e): bool
    {
        return $e instanceof \Illuminate\Session\TokenMismatchException;
    }

    /**
     * Convert the given exception to an array.
     */
    protected function convertExceptionToArray(Throwable $e): array
    {
        return config('app.debug') ? [
            'message' => $e->getMessage(),
            'exception' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => collect($e->getTrace())->map(fn ($trace) => [
                'file' => $trace['file'] ?? null,
                'line' => $trace['line'] ?? null,
                'function' => $trace['function'] ?? null,
                'class' => $trace['class'] ?? null,
            ])->all(),
        ] : [
            'message' => $this->isHttpException($e) ? $e->getMessage() : 'Server Error',
        ];
    }
}