<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\EnquiryServiceInterface;
use App\Jobs\OptimizeListingMediaJob;
use App\Jobs\RecordItemViewJob;
use App\Jobs\SendEnquiryEmailJob;
use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Http\UploadedFile;
use Tests\LocalDatabaseTestCase;

class QueueJobsTest extends LocalDatabaseTestCase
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

    public function test_record_item_view_job_counts_repeat_views_by_item_type(): void
    {
        (new RecordItemViewJob(101, 1))->handle();
        (new RecordItemViewJob(101, 1))->handle();
        (new RecordItemViewJob(101, 2))->handle();

        $this->assertDatabaseCount('item_views', 2);
        $this->assertDatabaseHas('item_views', ['property_id' => 101, 'type' => 1, 'count' => 2]);
        $this->assertDatabaseHas('item_views', ['property_id' => 101, 'type' => 2, 'count' => 1]);
    }

    public function test_optimize_media_job_resizes_large_images_with_their_aspect_ratio(): void
    {
        $image = UploadedFile::fake()->image('fixture.jpg', 400, 200);
        $path = $image->getRealPath();
        (new OptimizeListingMediaJob($path, 100, 100))->handle();

        [$width, $height] = getimagesize($path);
        $this->assertSame([100, 50], [$width, $height]);
    }

    public function test_optimize_media_job_logs_missing_files_without_creating_them(): void
    {
        $path = sys_get_temp_dir().'/homeireland-missing-'.bin2hex(random_bytes(6)).'.jpg';
        \Illuminate\Support\Facades\Log::shouldReceive('warning')->once()
            ->with("OptimizeListingMediaJob: File {$path} does not exist.");
        (new OptimizeListingMediaJob($path))->handle();
        $this->assertFileDoesNotExist($path);
    }

    public function test_pending_notifications_send_to_the_owner_and_registered_user(): void
    {
        $owner = User::factory()->create(['email' => 'owner@example.test']);
        $property = DB::table('properties')->insertGetId(['user_id' => $owner->id, 'main_cat' => 1]);
        $enquiry = DB::table('property_enquiries')->insertGetId([
            'property_id' => $property, 'name' => 'Prospective tenant', 'message' => 'When is the viewing?',
        ]);
        (new SendEnquiryEmailJob($enquiry))->handle();
        (new SendWelcomeEmailJob($owner->id))->handle();
        (new SendWelcomeEmailJob($owner->id + 10000))->handle();

        $messages = Mail::mailer('array')->getSymfonyTransport()->messages();
        $this->assertCount(2, $messages);
        $enquiryEmail = $messages->get(0)->getOriginalMessage();
        $this->assertSame('owner@example.test', $enquiryEmail->getTo()[0]->getAddress());
        $this->assertStringContainsString('When is the viewing?', $enquiryEmail->getTextBody());
        $this->assertSame('Welcome to Home Ireland!', $messages->get(1)->getOriginalMessage()->getSubject());
    }
}
