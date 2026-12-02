<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PayPalController extends Controller
{
    private $baseUrl;
    private $clientId;
    private $secret;

    public function __construct()
    {
        $this->baseUrl = config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';

        $this->clientId = config('services.paypal.client_id');
        $this->secret = config('services.paypal.secret');
    }

    private function getAccessToken()
    {
        abort_unless(filled($this->clientId) && filled($this->secret), 503, 'PayPal is not configured.');

        $response = Http::asForm()->withBasicAuth($this->clientId, $this->secret)
            ->post("{$this->baseUrl}/v1/oauth2/token", [
                'grant_type' => 'client_credentials'
            ]);

        $token = $response->json('access_token');
        abort_unless($response->successful() && is_string($token) && $token !== '', 502, 'PayPal authorization failed.');

        return $token;
    }

    public function createOrder(Request $request)
    {
        $amount = $request->session()->get('amount');
        $vat = $request->session()->get('vat') ?? 0;
        abort_unless(is_numeric($amount) && $amount > 0 && is_numeric($vat) && $vat >= 0, 422, 'Checkout amount is missing.');
        $total = number_format((float) $amount * (1 + $vat / 100), 2, '.', '');
        $accessToken = $this->getAccessToken();

        $response = Http::withToken($accessToken)
            ->post("{$this->baseUrl}/v2/checkout/orders", [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => 'EUR',
                        'value' => $total,
                    ]
                ]]
            ]);

        $orderId = $response->json('id');
        if ($response->successful() && is_string($orderId)) {
            $request->session()->put('paypal_order_id', $orderId);
        }

        return response()->json($response->json(), $response->status());
    }

    public function captureOrder(Request $request)
    {
        $orderId = $request->validate(['paymentId' => ['required', 'alpha_num', 'max:64']])['paymentId'];
        abort_unless($request->session()->get('paypal_order_id') === $orderId, 404);
        $accessToken = $this->getAccessToken();

        $response = Http::withToken($accessToken)
            ->post("{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture");

        $completed = $response->successful() && $response->json('status') === 'COMPLETED';
        if ($completed) {
            $request->session()->forget('paypal_order_id');
        }

        return response()->json(['success' => $completed, 'data' => $response->json()], $response->status());
    }
}
