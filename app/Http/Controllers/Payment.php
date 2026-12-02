<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\RevolutService;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Request;

class Payment extends Controller
{
    public function __construct(
        private RevolutService $revolut,
        private CheckoutService $checkout,
    ) {
    }

    public function confirmPayment(Request $request)
    {
        $quote = $this->checkout->quote($request->session(), $request->user());
        try {
            $remoteOrder = $this->revolut->createOrder($quote['amount'], $quote['currency']);
        } catch (GuzzleException) {
            return response()->json(['message' => 'Revolut could not create this order.'], 502);
        }

        abort_unless(is_string($remoteOrder['id'] ?? null) && is_string($remoteOrder['token'] ?? null), 502);
        $order = $this->checkout->recordOrder($request->user(), $quote, [
            'order_id' => $remoteOrder['id'],
            'token' => $remoteOrder['token'],
            'type' => 'revolut',
            'state' => 'CREATED',
        ]);

        $request->session()->put('oid', $order->id);

        return response()->json(['token' => $order->token]);
    }

    public function paymentSuccess(Request $request)
    {
        $id = $request->session()->get('oid');
        if (!$id) {
            return redirect()->route('home');
        }

        $order = Order::where('customer_id', $request->user()->id)->findOrFail($id);
        if ((int) $order->payment_status !== 1 || !$order->invoice) {
            if (!$this->isConfirmed($order)) {
                return redirect()->route('payment.Failed');
            }
            $order = $this->checkout->complete($order);
        }

        $request->session()->forget(['main_cat', 'a_id', 'property_id', 'ad_id', 'category', 'category_id', 'amount', 'duration', 'oid']);

        return redirect()->route('payment.receipt', ['order' => $order->id]);
    }

    public function receipt(Request $request, int $order)
    {
        $payment = Order::where('customer_id', $request->user()->id)->where('payment_status', 1)->findOrFail($order);
        abort_unless(filled($payment->invoice), 404);

        return view('payments.status', ['status' => 1, 'pdfName' => $payment->invoice]);
    }

    public function paymentFailed()
    {
        return view('payments.status', ['status' => 2]);
    }

    public function paymentCalcel()
    {
        return view('payments.status', ['status' => 3]);
    }

    public function paymentWebhook(Request $request)
    {
        $id = $request->input('order_id');
        if ($request->input('event') !== 'ORDER_COMPLETED' || !is_string($id)) {
            return response()->noContent();
        }

        $order = Order::where('order_id', $id)->where('type', 'revolut')->first();
        if (!$order || (int) $order->payment_status === 1) {
            return response()->noContent();
        }
        if (!$this->isConfirmed($order)) {
            return response()->json(['message' => 'Order confirmation is pending.'], 503);
        }

        $this->checkout->complete($order);

        return response()->noContent();
    }

    private function isConfirmed(Order $order): bool
    {
        try {
            $remoteOrder = $this->revolut->getOrderData($order->order_id);
        } catch (GuzzleException) {
            return false;
        }

        return in_array(strtoupper((string) ($remoteOrder['state'] ?? '')), ['COMPLETED', 'ORDER_COMPLETED'], true)
            && ($remoteOrder['currency'] ?? null) === $order->currency
            && ($remoteOrder['amount'] ?? null) === (int) round($order->amount * 100);
    }
}
