<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\UserPanelServiceInterface;
use App\Models\Ads;
use App\Models\Automobiles;
use App\Models\Chat;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserPanelService implements UserPanelServiceInterface
{
    /**
     * Get aggregated user dashboard data with eager loaded properties, automobiles, ads, and chats.
     */
    public function getDashboardData(int $userId): array
    {
        $myproperties = Schema::hasTable('properties')
            ? Property::query()
                ->with(['property_images', 'User'])
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->get()
            : collect();

        $mypropertiescount = $myproperties->count();

        $myautomobiles = Schema::hasTable('automobiles')
            ? Automobiles::query()
                ->with(['Automobile_images', 'user'])
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->get()
            : collect();

        $chats = Schema::hasTable('chats')
            ? Chat::where('user_id', $userId)->orderBy('id', 'asc')->get()
            : collect();

        $ads = Schema::hasTable('ads')
            ? Ads::where('user_id', $userId)->get()
            : collect();

        $enquiriesView = 0;
        $enquiryAllCount = 0;

        if (Schema::hasTable('property_enquiries') && Schema::hasTable('properties')) {
            $enquiriesView = DB::table('property_enquiries')
                ->join('properties', 'properties.id', '=', 'property_enquiries.property_id')
                ->where('properties.user_id', $userId)
                ->where('property_enquiries.show', 1)
                ->where('property_enquiries.view_user', 1)
                ->count();

            $enquiryAllCount = DB::table('property_enquiries')
                ->join('properties', 'properties.id', '=', 'property_enquiries.property_id')
                ->where('properties.user_id', $userId)
                ->where('property_enquiries.show', 1)
                ->count();
        }

        $prop = [
            'propertycount_all_count' => $mypropertiescount,
            'advertisemnt_all_count'  => $ads->count(),
            'autocount_all_count'     => $myautomobiles->count(),
            'enquiry_all_count'       => $enquiryAllCount,
        ];

        return [
            'prop'              => $prop,
            'myproperties'      => $myproperties,
            'user_id'           => $userId,
            'mypropertiescount' => $mypropertiescount,
            'myautomobiles'     => $myautomobiles,
            'chats'             => $chats,
            'ads'               => $ads,
            'enquiries_view'    => $enquiriesView,
        ];
    }
}

