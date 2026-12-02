<?php

declare(strict_types=1);

namespace App\Exceptions;

use GuzzleHttp\Exception\RequestException as GuzzleRequestException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Throwable;

class DeveloperErrorAlerts
{
    public function send(Throwable $exception): void
    {
        if (!config('error-alerts.enabled') || blank(config('mail.mailers.developer_alerts.password'))) {
            return;
        }

        try {
            $route = app()->bound('request') ? request()->route() : null;
            $routeUrl = $route ? rtrim((string) config('app.url'), '/') . '/' . ltrim($route->uri(), '/') : null;
            $status = $exception instanceof HttpExceptionInterface ? $exception->getStatusCode() : null;
            $fingerprint = hash('sha256', implode('|', [
                $exception::class, $exception->getFile(), $exception->getLine(), $route?->uri(), $status,
            ]));
            if (!Cache::store(config('error-alerts.cache_store'))->add(
                "developer-error-alert:{$fingerprint}", true, config('error-alerts.deduplicate_for_seconds'),
            )) {
                return;
            }

            $lines = [
                'Application: ' . config('app.name'),
                'Environment: ' . app()->environment(),
                'Time (UTC): ' . now('UTC')->toIso8601String(),
                'Exception: ' . $exception::class,
                'Message: ' . $this->safeMessage($exception),
                'Source: ' . $this->location($exception->getFile(), $exception->getLine()),
            ];

            if ($route) {
                $lines[] = 'Request: ' . request()->method() . ' ' . $routeUrl;
                $lines[] = 'Route: ' . ($route->getName() ?? '(unnamed)');
            } else {
                $lines[] = 'Request: No matched HTTP route (console, queue, or early request failure)';
            }
            if ($status !== null) {
                $lines[] = 'HTTP status: ' . $status;
            }

            $lines[] = '';
            $lines[] = 'Stack trace (first 10 frames):';
            foreach (array_slice($exception->getTrace(), 0, 10) as $frame) {
                $source = isset($frame['file']) ? $this->location($frame['file'], $frame['line']) : '[internal]';
                $lines[] = $source . ' ' . ($frame['class'] ?? '') . ($frame['type'] ?? '') . $frame['function'];
            }

            Mail::mailer('developer_alerts')->raw(implode("\n", $lines), function (Message $mail) use ($exception) {
                $mail->from(config('mail.mailers.developer_alerts.username'), config('app.name'))
                    ->to(config('error-alerts.to'))
                    ->subject('[' . config('app.name') . '] Application error: ' . class_basename($exception));
            });
        } catch (Throwable $failure) {
            // Alerts must never replace the original exception or report their own failures recursively.
            try {
                Log::warning('Developer error alert could not be sent.', ['exception_type' => $failure::class]);
            } catch (Throwable) {
                // The application's logger can also be unavailable during an outage.
            }
        }
    }

    private function safeMessage(Throwable $exception): string
    {
        for ($cause = $exception; $cause !== null; $cause = $cause->getPrevious()) {
            if ($cause instanceof QueryException) {
                return 'Database query failed. SQL and bound values are omitted.';
            }
            if ($cause instanceof RequestException || $cause instanceof GuzzleRequestException || $cause instanceof TransportExceptionInterface) {
                return 'External service request failed. Provider response details are omitted.';
            }
        }

        $message = preg_replace(
            [
                '~\b[a-z][a-z0-9+.-]*://[^\s<>"\']+~i',
                '~\b(Bearer|Basic)\s+[^\s,;]+~i',
                '~\b(password|passwd|secret|token|api[_-]?key|authorization|cookie)\s*["\']?\s*[:=]\s*(?:"[^"]*"|\'[^\']*\'|[^\s,;]+)~i',
                '~[[:cntrl:]]+~',
            ],
            ['[URL redacted]', '$1 [redacted]', '$1=[redacted]', ' '],
            $exception->getMessage(),
        );

        return Str::limit($message ?: '(no message)', 1200);
    }

    private function location(string $file, int $line): string
    {
        $root = base_path() . DIRECTORY_SEPARATOR;
        $file = str_starts_with($file, $root) ? substr($file, strlen($root)) : basename($file);

        return $file . ':' . $line;
    }
}
