<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class VerificationCodeMailer
{
    public function send(User $user): bool
    {
        if (!$user->verify_tocken) {
            $user->forceFill(['verify_tocken' => (string) random_int(100000, 999999)])->save();
        }

        $subject = 'HomeIreland verification code';
        $body = 'Your verification code is: '.$user->verify_tocken;
        $apiKey = config('services.resend.key');

        if ($apiKey) {
            try {
                $response = Http::withToken($apiKey)->acceptJson()->connectTimeout(4)->timeout(8)
                    ->post('https://api.resend.com/emails', [
                        'from' => config('mail.from.address'),
                        'to' => [$user->email],
                        'subject' => $subject,
                        'text' => $body,
                    ]);
            } catch (ConnectionException) {
                Log::warning('Registration verification email provider could not be reached.');

                return false;
            }

            if ($response->successful() && is_string($response->json('id')) && $response->json('id') !== '') {
                return true;
            }

            Log::warning('Registration verification email was rejected by the provider.', ['status' => $response->status()]);

            return false;
        }

        $defaultMailer = config('mail.default');
        if (app()->isProduction() && in_array(config("mail.mailers.{$defaultMailer}.transport"), ['array', 'log'], true)) {
            Log::warning('Registration verification email requires a delivery mailer.');

            return false;
        }

        try {
            return Mail::raw($body, fn ($message) => $message->to($user->email)->subject($subject)) !== null;
        } catch (TransportExceptionInterface) {
            Log::warning('Registration verification email transport failed.');

            return false;
        }
    }
}
