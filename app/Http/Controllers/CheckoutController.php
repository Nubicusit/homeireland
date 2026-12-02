<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ads;
use App\Models\Adverisement;
use App\Models\Vat;
use App\Models\PropertySubscription;
class CheckoutController extends Controller
{
    public function checkout(Request $request, $ad)
    {
        $ad = Ads::where('user_id', $request->user()->id)->findOrFail($ad);
        $plan = Adverisement::findOrFail($ad->ad_id);
        $vat = Vat::where('status', 1)->latest()->value('vat') ?? 0;
        $request->session()->put([
            'category' => 'ads',
            'category_id' => $ad->id,
            'amount' => $plan->price,
            'duration' => $plan->duration,
            'vat' => $vat,
        ]);
        $totalInCents = (int) round($plan->price * (1 + $vat / 100) * 100);

        return view('payments.checkout', compact('ad', 'totalInCents'));
    }

    public function propertysubscribe($propertyid)
    {
        $PropertySubscription = PropertySubscription::all();

        return view('payments.propertySubscribe', compact('PropertySubscription'));
    }

    public function success()
    {
        return redirect()->route('payment.success');
    }

    public function handleWebhook(Request $request)
    {
        $secret = config('services.revolut.legacy_webhook_secret');
        $signature = $request->header('X-Signature');

        if (!is_string($secret) || $secret === '') {
            return response('Webhook is not configured', 503);
        }

        if (!is_string($signature) || !$this->verifySignature($request->getContent(), $signature, $secret)) {
            return response('Invalid signature', 400);
        }

        if ($request->json('type') !== 'payment.completed') {
            return response('Event type not handled', 400);
        }

        return response()->noContent();
    }

    public function paymentSuccess()
    {
        return redirect()->route('payment.success');
    }

    private function verifySignature($data, $signature, $secretKey)
    {
        $computedSignature = hash_hmac('sha256', $data, $secretKey);
        return hash_equals($computedSignature, $signature);
    }
}
