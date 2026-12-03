<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\RevolutService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class RevolutServiceTest extends TestCase
{
    public function test_checkout_transport_sends_minor_units_and_fetches_provider_confirmation(): void
    {
        config(['services.revolut.mode' => 'sandbox', 'services.revolut.api_key' => 'fixture-key']);
        $history = [];
        $handler = HandlerStack::create(new MockHandler([
            new Response(201, [], '{"id":"fixture-order","token":"fixture-token"}'),
            new Response(200, [], '{"state":"completed","amount":1234,"currency":"EUR"}'),
        ]));
        $handler->push(Middleware::history($history));
        $service = new RevolutService(new Client(['handler' => $handler]));

        $this->assertSame(['id' => 'fixture-order', 'token' => 'fixture-token'], $service->createOrder(12.34, 'EUR'));
        $this->assertSame(['state' => 'completed', 'amount' => 1234, 'currency' => 'EUR'], $service->getOrderData('fixture-order'));

        $creation = $history[0]['request'];
        $this->assertSame('POST', $creation->getMethod());
        $this->assertSame('https://sandbox-merchant.revolut.com/api/orders', (string) $creation->getUri());
        $this->assertSame('Bearer fixture-key', $creation->getHeaderLine('Authorization'));
        $this->assertSame('2023-09-01', $creation->getHeaderLine('Revolut-Api-Version'));
        $this->assertSame(['amount' => 1234, 'currency' => 'EUR'], json_decode((string) $creation->getBody(), true));

        $confirmation = $history[1]['request'];
        $this->assertSame('GET', $confirmation->getMethod());
        $this->assertSame('/api/orders/fixture-order', $confirmation->getUri()->getPath());
    }

    public function test_transport_exposes_provider_failure_to_checkout(): void
    {
        config(['services.revolut.mode' => 'live', 'services.revolut.api_key' => 'fixture-key']);
        $handler = HandlerStack::create(new MockHandler([new Response(404)]));
        $service = new RevolutService(new Client(['handler' => $handler]));

        try {
            $service->getOrderData('missing-order');
            $this->fail('Expected an HTTP failure from the fake provider.');
        } catch (ClientException $error) {
            $this->assertSame(404, $error->getResponse()->getStatusCode());
            $this->assertSame('merchant.revolut.com', $error->getRequest()->getUri()->getHost());
        }
    }
}
