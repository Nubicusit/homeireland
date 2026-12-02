<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use App\Models\Vat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class CheckoutService
{
    private const LISTING_TABLES = ['property' => 'properties', 'ads' => 'ads', 'automobiles' => 'automobiles'];
    private const SLOT_QUANTITIES = [3 => 5, 4 => 10, 5 => 15];

    public function quote(Session $session, User $user): array
    {
        $category = $session->get('category');
        $categoryId = (int) $session->get('category_id');
        $amount = $session->get('amount');
        $vat = $session->get('vat') ?? 0;
        $duration = (int) $session->get('duration');

        abort_unless(is_numeric($amount) && $amount > 0 && is_numeric($vat) && $vat >= 0 && $duration > 0, 422, 'Checkout amount or duration is missing.');
        $this->assertTargetExists($category, $categoryId, $user->id);

        return [
            'category' => $category,
            'category_id' => $categoryId,
            'amount' => round((float) $amount * (1 + $vat / 100), 2),
            'currency' => 'EUR',
            'expire_date' => now()->addDays($duration),
        ];
    }

    public function recordOrder(User $user, array $quote, array $providerOrder): Order
    {
        return DB::transaction(function () use ($user, $quote, $providerOrder) {
            $order = Order::create($quote + $providerOrder + [
                'unique_id' => 'HI-' . Str::orderedUuid(),
                'customer_id' => $user->id,
                'outstanding_amount' => $quote['amount'],
                'capture_mode' => 'automatic',
                'checkout_url' => '',
                'enforce_challenge' => '',
            ]);
            Customer::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'full_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
            ]);

            return $order;
        });
    }

    public function complete(Order $order): Order
    {
        $invoicePath = null;
        try {
            return DB::transaction(function () use ($order, &$invoicePath) {
                $order = Order::where('customer_id', $order->customer_id)->lockForUpdate()->findOrFail($order->id);
                if ((int) $order->payment_status === 1 && $order->invoice) {
                    return $order;
                }

                $customer = Customer::where('order_id', $order->id)->where('user_id', $order->customer_id)->firstOrFail();
                $target = $this->assertTargetExists($order->category, (int) $order->category_id, (int) $order->customer_id, lock: true);
                $invoice = Str::uuid() . '.pdf';

                $order->state = 'ORDER_COMPLETED';
                $order->payment_status = 1;
                $order->outstanding_amount = 0;
                $order->invoice = $invoice;
                $order->save();
                $customer->update(['payment_status' => 1]);

                $updates = ['payment_status' => 1, 'invoice' => $invoice, 'expire_date' => $order->expire_date];
                $slotCount = 0;
                if ($order->category === 'slot') {
                    $slotCount = self::SLOT_QUANTITIES[(int) $order->category_id];
                    DB::table('purchased_slot')->insert($updates + [
                        'user_id' => $order->customer_id,
                        'subscription_id' => $order->category_id,
                        'slot_number' => $slotCount,
                        'created_at' => now(),
                    ]);
                } else {
                    DB::table(self::LISTING_TABLES[$order->category])
                        ->where('id', $order->category_id)
                        ->where('user_id', $order->customer_id)
                        ->update($updates);
                }

                $invoiceDirectory = public_path('uploads/PDF');
                File::ensureDirectoryExists($invoiceDirectory);
                $invoicePath = $invoiceDirectory . DIRECTORY_SEPARATOR . $invoice;
                $logo = public_path('watermark/NEW-LOGO.png');
                Pdf::loadView('pdf.invoice', [
                    'customer' => $customer,
                    'order' => $order,
                    'property' => $order->category === 'property' ? $target : null,
                    'ads' => $order->category === 'ads' ? $target : null,
                    'automobiles' => $order->category === 'automobiles' ? $target : null,
                    'slot' => $slotCount,
                    'base64Image' => File::exists($logo) ? base64_encode(File::get($logo)) : '',
                    'vatValue' => Vat::where('status', 1)->latest()->value('vat') ?? 0,
                ])->save($invoicePath);

                return $order;
            });
        } catch (Throwable $exception) {
            if ($invoicePath !== null) {
                File::delete($invoicePath);
            }

            throw $exception;
        }
    }

    private function assertTargetExists(?string $category, int $categoryId, int $userId, bool $lock = false): ?object
    {
        if ($category === 'slot') {
            abort_unless(isset(self::SLOT_QUANTITIES[$categoryId]), 422, 'Invalid slot package.');
            return null;
        }

        abort_unless(isset(self::LISTING_TABLES[$category]), 422, 'Select an item before checkout.');
        $query = DB::table(self::LISTING_TABLES[$category])->where('user_id', $userId);
        if ($lock) {
            $query->lockForUpdate();
        }
        $target = $query->find($categoryId);
        abort_if($target === null, 404);

        return $target;
    }
}
