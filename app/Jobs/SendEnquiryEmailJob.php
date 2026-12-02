<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\PropertyEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEnquiryEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    protected int $enquiryId;
    protected array $data;

    /**
     * Create a new job instance.
     *
     * @param array<string, mixed> $data
     */
    public function __construct(int $enquiryId, array $data = [])
    {
        $this->enquiryId = $enquiryId;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $enquiry = PropertyEnquiry::with('property.User')->find($this->enquiryId);

        if (! $enquiry) {
            Log::warning("SendEnquiryEmailJob: Enquiry #{$this->enquiryId} not found.");
            return;
        }

        $recipientEmail = $enquiry->property?->User?->email ?? config('mail.from.address');

        Log::info("Dispatched enquiry notification for Enquiry #{$this->enquiryId} to {$recipientEmail}");

        // Email sending wrapper safely caught
        try {
            if ($recipientEmail && filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
                Mail::raw("You have a new property enquiry from {$enquiry->name} ({$enquiry->email}):\n\n{$enquiry->message}", function ($message) use ($recipientEmail, $enquiry) {
                    $message->to($recipientEmail)
                        ->subject("New Property Enquiry: " . ($enquiry->property?->title ?? 'Listing'));
                });
            }
        } catch (\Throwable $e) {
            Log::error("Failed to send enquiry email for #{$this->enquiryId}: " . $e->getMessage());
        }
    }
}

