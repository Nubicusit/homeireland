<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    protected int $userId;

    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }

    public function handle(): void
    {
        $user = User::find($this->userId);

        if (! $user || ! filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            Log::warning("SendWelcomeEmailJob: User #{$this->userId} not found or invalid email.");
            return;
        }

        try {
            Mail::raw("Welcome to Home Ireland, {$user->name}!\n\nYour account has been successfully created. You can now post properties, automobiles, and explore listings across Ireland.", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject("Welcome to Home Ireland!");
            });

            Log::info("Sent welcome email to User #{$this->userId} ({$user->email})");
        } catch (\Throwable $e) {
            Log::error("Failed sending welcome email to User #{$this->userId}: " . $e->getMessage());
        }
    }
}

