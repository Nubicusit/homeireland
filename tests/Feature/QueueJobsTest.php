<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\EnquiryServiceInterface;
use App\Jobs\OptimizeListingMediaJob;
use App\Jobs\RecordItemViewJob;
use App\Jobs\SendEnquiryEmailJob;
use App\Jobs\SendWelcomeEmailJob;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueueJobsTest extends TestCase
{
    public function test_enquiry_service_dispatches_send_enquiry_email_job(): void
    {
        Queue::fake();

        $enquiryService = app(EnquiryServiceInterface::class);
        $enquiryService->storePropertyEnquiry([
            'property_id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '0871234567',
            'message' => 'Is this property still available?',
        ]);

        Queue::assertPushed(SendEnquiryEmailJob::class);
    }

    public function test_record_item_view_job_executes_without_exception(): void
    {
        $job = new RecordItemViewJob(99999, 1);
        $job->handle();

        $this->assertTrue(true, 'RecordItemViewJob handled successfully');
    }

    public function test_optimize_media_job_handles_missing_file_safely(): void
    {
        $job = new OptimizeListingMediaJob('non_existent_file_path.jpg');
        $job->handle();

        $this->assertTrue(true, 'OptimizeListingMediaJob handled missing file safely');
    }

    public function test_send_welcome_email_job_handles_missing_user_safely(): void
    {
        $job = new SendWelcomeEmailJob(9999999);
        $job->handle();

        $this->assertTrue(true, 'SendWelcomeEmailJob handled non-existent user safely');
    }
}

