<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\EnquiryServiceInterface;
use App\Jobs\SendEnquiryEmailJob;
use App\Models\ContactEnquiry;
use App\Models\PropertyEnquiry;
use Illuminate\Support\Facades\Schema;

class EnquiryService implements EnquiryServiceInterface
{
    public function storePropertyEnquiry(array $data): bool
    {
        if (! Schema::hasTable('property_enquiries')) {
            return false;
        }

        $enquiry = new PropertyEnquiry();
        $enquiry->property_id = $data['property_id'] ?? null;
        $enquiry->name        = $data['name'] ?? '';
        $enquiry->email       = $data['email'] ?? '';
        $enquiry->phone       = $data['phone'] ?? '';
        $enquiry->message     = $data['message'] ?? '';
        if (Schema::hasColumn('property_enquiries', 'show')) {
            $enquiry->show = 1;
        }
        if (Schema::hasColumn('property_enquiries', 'show_to_seller')) {
            $enquiry->show_to_seller = 1;
        }

        $saved = $enquiry->save();

        if ($saved && $enquiry->id) {
            // Queue asynchronous email dispatch
            SendEnquiryEmailJob::dispatch((int) $enquiry->id, $data);
        }

        return $saved;
    }

    public function storeContactEnquiry(array $data): bool
    {
        $enquiry = new ContactEnquiry();
        if (! Schema::hasTable($enquiry->getTable())) {
            return false;
        }

        $enquiry->name    = $data['name'] ?? '';
        $enquiry->email   = $data['email'] ?? '';
        $enquiry->phone   = $data['phone'] ?? '';
        $enquiry->subject = $data['subject'] ?? '';
        $enquiry->message = $data['message'] ?? '';
        $enquiry->status  = 1;

        return $enquiry->save();
    }
}
