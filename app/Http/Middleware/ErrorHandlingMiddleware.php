<?php

namespace App\Http\Middleware;

use App\Models\ErrorLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ErrorHandlingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            return $next($request);
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request);
        }
    }

    /**
     * Handle the exception and return appropriate response
     *
     * @param Throwable $exception
     * @param Request $request
     * @return Response
     */
    private function handleException(Throwable $exception, Request $request): Response
    {
        // Log the error
        $this->logError($exception, $request);

        // Send critical error alert to admin
        if ($this->isCriticalError($exception)) {
            $this->sendCriticalErrorAlert($exception, $request);
        }

        // Return user-friendly error response
        return $this->getErrorResponse($exception);
    }

    /**
     * Log error to database
     *
     * @param Throwable $exception
     * @param Request $request
     * @return void
     */
    private function logError(Throwable $exception, Request $request): void
    {
        try {
            ErrorLog::create([
                'error_type' => class_basename($exception),
                'message' => $exception->getMessage(),
                'stack_trace' => $exception->getTraceAsString(),
                'context' => [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'user_id' => auth()->id(),
                ],
                'severity' => $this->getSeverity($exception),
                'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            // If logging fails, log to Laravel's default logger
            \Log::error('Failed to log error to database', [
                'original_error' => $exception->getMessage(),
                'logging_error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Determine if error is critical
     *
     * @param Throwable $exception
     * @return bool
     */
    private function isCriticalError(Throwable $exception): bool
    {
        $severity = $this->getSeverity($exception);
        return $severity === 'critical' || $severity === 'error';
    }

    /**
     * Get severity level for exception
     *
     * @param Throwable $exception
     * @return string
     */
    private function getSeverity(Throwable $exception): string
    {
        $exceptionClass = class_basename($exception);

        // Critical errors
        if (in_array($exceptionClass, [
            'FatalErrorException',
            'FatalThrowableError',
            'PDOException',
            'QueryException',
        ])) {
            return 'critical';
        }

        // Errors
        if (in_array($exceptionClass, [
            'RuntimeException',
            'LogicException',
            'InvalidArgumentException',
        ])) {
            return 'error';
        }

        // Warnings
        if (in_array($exceptionClass, [
            'UnexpectedValueException',
            'OutOfBoundsException',
        ])) {
            return 'warning';
        }

        // Info
        return 'info';
    }

    /**
     * Send critical error alert to admin via email
     *
     * @param Throwable $exception
     * @param Request $request
     * @return void
     */
    private function sendCriticalErrorAlert(Throwable $exception, Request $request): void
    {
        try {
            $adminEmail = config('mail.admin_email', 'admin@example.com');

            Mail::raw(
                "Critical Error Alert\n\n" .
                "Error Type: " . class_basename($exception) . "\n" .
                "Message: " . $exception->getMessage() . "\n" .
                "URL: " . $request->fullUrl() . "\n" .
                "Method: " . $request->method() . "\n" .
                "IP: " . $request->ip() . "\n" .
                "Time: " . now()->toDateTimeString() . "\n\n" .
                "Stack Trace:\n" . $exception->getTraceAsString(),
                function ($message) use ($adminEmail) {
                    $message->to($adminEmail)
                        ->subject('[CRITICAL] Oil Price Tracker Error Alert');
                }
            );
        } catch (Throwable $e) {
            \Log::error('Failed to send critical error alert', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get user-friendly error response
     *
     * @param Throwable $exception
     * @return Response
     */
    private function getErrorResponse(Throwable $exception): Response
    {
        $statusCode = $this->getStatusCode($exception);
        $message = $this->getUserFriendlyMessage($exception);

        if (request()->expectsJson()) {
            return response()->json([
                'message' => $message,
                'error' => config('app.debug') ? $exception->getMessage() : null,
            ], $statusCode);
        }

        return response()->view('errors.error', [
            'message' => $message,
            'status' => $statusCode,
        ], $statusCode);
    }

    /**
     * Get HTTP status code for exception
     *
     * @param Throwable $exception
     * @return int
     */
    private function getStatusCode(Throwable $exception): int
    {
        if (method_exists($exception, 'getStatusCode')) {
            return $exception->getStatusCode();
        }

        $exceptionClass = class_basename($exception);

        if ($exceptionClass === 'NotFoundHttpException') {
            return 404;
        }

        if ($exceptionClass === 'MethodNotAllowedHttpException') {
            return 405;
        }

        if ($exceptionClass === 'ValidationException') {
            return 422;
        }

        if ($exceptionClass === 'AuthenticationException') {
            return 401;
        }

        if ($exceptionClass === 'AuthorizationException') {
            return 403;
        }

        return 500;
    }

    /**
     * Get user-friendly error message
     *
     * @param Throwable $exception
     * @return string
     */
    private function getUserFriendlyMessage(Throwable $exception): string
    {
        $exceptionClass = class_basename($exception);

        $messages = [
            'NotFoundHttpException' => 'The requested resource was not found.',
            'MethodNotAllowedHttpException' => 'The HTTP method is not allowed for this resource.',
            'ValidationException' => 'The provided data is invalid.',
            'AuthenticationException' => 'You must be authenticated to access this resource.',
            'AuthorizationException' => 'You do not have permission to access this resource.',
            'QueryException' => 'A database error occurred. Please try again later.',
            'PDOException' => 'A database connection error occurred. Please try again later.',
            'RuntimeException' => 'An unexpected error occurred. Please try again later.',
        ];

        return $messages[$exceptionClass] ?? 'An error occurred. Please try again later.';
    }
}
