<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PayPalController extends Controller
{
    private string $baseUrl;

    public function __construct(private CheckoutService $checkout)
    {
        $this->baseUrl = config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    private function getAccessToken(): string
    {
        $clientId = config('services.paypal.client_id');
        $secret = config('services.paypal.secret');
        abort_unless(filled($clientId) && filled($secret), 503, 'PayPal is not configured.');

        $response = Http::asForm()->withBasicAuth($clientId, $secret)
            ->post("{$this->baseUrl}/v1/oauth2/token", ['grant_type' => 'client_credentials']);

        $token = $response->json('access_token');
        abort_unless($response->successful() && is_string($token) && $token !== '', 502, 'PayPal authorization failed.');

        return $token;
    }

    public function createOrder(Request $request)
    {
        $quote = $this->checkout->quote($request->session(), $request->user());
        $response = Http::withToken($this->getAccessToken())->post("{$this->baseUrl}/v2/checkout/orders", [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => $quote['currency'],
                    'value' => number_format($quote['amount'], 2, '.', ''),
                ],
            ]],
        ]);

        $orderId = $response->json('id');
        if ($response->successful() && is_string($orderId)) {
            $this->checkout->recordOrder($request->user(), $quote, [
                'order_id' => $orderId,
                'token' => '',
                'type' => 'paypal',
                'state' => 'CREATED',
            ]);
        }

        return response()->json($response->json(), $response->status());
    }

    public function captureOrder(Request $request)
    {
        $orderId = $request->validate(['paymentId' => ['required', 'alpha_num', 'max:36']])['paymentId'];
        $order = Order::where('order_id', $orderId)->where('customer_id', $request->user()->id)
            ->where('type', 'paypal')->firstOrFail();

        if ((int) $order->payment_status !== 1 || !$order->invoice) {
            $client = Http::withToken($this->getAccessToken());
            $url = "{$this->baseUrl}/v2/checkout/orders/{$orderId}";
            $response = $client->withHeaders(['PayPal-Request-Id' => "homeireland-capture-{$order->id}"])
                ->post("{$url}/capture");

            if ($response->json('details.0.issue') === 'ORDER_ALREADY_CAPTURED') {
                $response = $client->get($url);
            }

            if (!$response->successful()) {
                return response()->json(['success' => false], $response->status());
            }

            $capture = $response->json('purchase_units.0.payments.captures.0');
            $expectedAmount = number_format((float) $order->amount, 2, '.', '');
            if ($response->json('status') !== 'COMPLETED'
                || ($capture['status'] ?? null) !== 'COMPLETED'
                || ($capture['amount']['currency_code'] ?? null) !== $order->currency
                || ($capture['amount']['value'] ?? null) !== $expectedAmount
            ) {
                return response()->json(['success' => false, 'message' => 'Payment confirmation is pending.'], 409);
            }

            $order = $this->checkout->complete($order);
        }

        return response()->json([
            'success' => true,
            'receipt_url' => route('payment.receipt', ['order' => $order->id]),
        ]);
    }
}
