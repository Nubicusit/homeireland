<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use PDOException;
use RuntimeException;
use Tests\TestCase;

class DeveloperErrorAlertsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'https://example.test',
            'error-alerts.enabled' => true,
            'error-alerts.cache_store' => 'array',
            'mail.mailers.developer_alerts' => [
                'transport' => 'array',
                'username' => 'developer@example.test',
                'password' => 'dummy-test-password',
            ],
        ]);
    }

    public function test_uncaught_errors_email_redacted_request_context_and_suppress_repeats(): void
    {
        Route::get('/alerts-fixture/{item}', function () {
            throw new RuntimeException('Listing failed. password=private-test-value');
        })->name('alerts.fixture');

        $url = '/alerts-fixture/sensitive-item-value?token=sensitive-query-value';
        $this->get($url, ['Authorization' => 'Bearer sensitive-header-value'])->assertServerError();
        $this->get($url)->assertServerError();

        $messages = $this->alertMessages();
        $this->assertCount(1, $messages);
        $mail = $messages->first()->getOriginalMessage();
        $this->assertSame(config('error-alerts.to'), $mail->getTo()[0]->getAddress());
        $this->assertStringContainsString('RuntimeException', $mail->getSubject());
        $body = $mail->getTextBody();
        $this->assertStringContainsString('Listing failed. password=[redacted]', $body);
        $this->assertStringContainsString('Source: tests/Feature/DeveloperErrorAlertsTest.php:', $body);
        $this->assertStringContainsString('GET https://example.test/alerts-fixture/{item}', $body);
        $this->assertStringContainsString('Route: alerts.fixture', $body);
        foreach (['private-test-value', 'sensitive-item-value', 'sensitive-query-value', 'sensitive-header-value'] as $value) {
            $this->assertStringNotContainsString($value, $body);
        }
    }

    public function test_explicit_server_errors_send_alerts_and_client_errors_do_not(): void
    {
        Route::get('/alerts-unavailable', fn () => abort(503, 'Temporarily unavailable'));
        $this->get('/alerts-unavailable')->assertStatus(503);
        $this->get('/alerts-not-found')->assertNotFound();

        $messages = $this->alertMessages();
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('HTTP status: 503', $messages->first()->getOriginalMessage()->getTextBody());
    }

    public function test_reported_database_errors_omit_query_details(): void
    {
        report(new QueryException('test', 'select * from private_table where value = ?', ['private-bound-value'], new PDOException('Test database error')));

        $messages = $this->alertMessages();
        $this->assertCount(1, $messages);
        $body = $messages->first()->getOriginalMessage()->getTextBody();
        $this->assertStringContainsString('Database query failed', $body);
        $this->assertStringNotContainsString('private_table', $body);
        $this->assertStringNotContainsString('private-bound-value', $body);
    }

    public function test_mail_failure_preserves_the_original_error_response(): void
    {
        Mail::shouldReceive('mailer')->with('developer_alerts')->once()
            ->andThrow(new RuntimeException('Mail transport unavailable'));
        Route::get('/alerts-original-error', fn () => abort(503, 'Original error'));

        $this->get('/alerts-original-error')->assertStatus(503);
    }

    private function alertMessages()
    {
        return Mail::mailer('developer_alerts')->getSymfonyTransport()->messages();
    }
}
