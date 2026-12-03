<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PropertyServiceInterface;
use App\Models\Ads;
use App\Models\Banner;
use App\Models\ParkingSlot;
use App\Models\Property;
use App\Models\PropertySubscription;
use App\Models\User;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Illuminate\Http\Request;
use App\Support\LegacyTableName;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PropertyService implements PropertyServiceInterface
{
    public function __construct(
        private PropertyRepositoryInterface $propertyRepository
    ) {}

    public function getHomeProperties(): array
    {
        $properties = [];
        $bedTypeProperties = Schema::hasTable('bed_type')
            ? DB::table('bed_type')->get()
            : collect();

        for ($i = 1; $i <= 6; $i++) {
            $subscription = Schema::hasTable('property_subscription')
                ? PropertySubscription::find($i)
                : null;

            $requiresPaid = $subscription ? (int) $subscription->payment_mode === 1 : false;

            $properties[$i] = $this->propertyRepository->getBySubscriptionTier($i, 8, $requiresPaid);
        }

        $agentProperty = collect($properties[3])
            ->merge(collect($properties[4]))
            ->merge(collect($properties[5]));

        return [
            'properties'          => $properties,
            'Agent_property'      => (object) $agentProperty->all(),
            'bed_type_properties' => $bedTypeProperties,
        ];
    }

    public function getPropertyDetail(int $id): array
    {
        $property = $this->propertyRepository->findById($id);

        if (! $property) {
            abort(404);
        }

        $property->increment('view_count');

        $prop_images = $property->property_images;

        $similarproperties = $this->propertyRepository->getSimilar($id, $property->property_type, 8);

        $enquirySettingTable = LegacyTableName::resolve(DB::connection(), 'enquiry_setting', 'Enquiry_setting');
        $enquirySetting = Schema::hasTable($enquirySettingTable)
            ? DB::table($enquirySettingTable)->find(1)
            : null;

        $data = ['view_count' => $property->view_count, 'enquiry_flag' => 0];
        if ($enquirySetting && (int) $enquirySetting->status === 1) {
            $data['admin'] = User::where('role', 'admin')->first();
            $data['enquiry_flag'] = 1;
        }

        $properties = [];
        for ($i = 1; $i <= 5; $i++) {
            $properties[$i] = Property::query()
                ->with(['User', 'property_images'])
                ->where('status', 1)
                ->where('main_cat', $property->main_cat)
                ->orderByDesc('id')
                ->take(8)
                ->get();
        }

        $bed_type_properties = Schema::hasTable('bed_type')
            ? DB::table('bed_type')->get()
            : collect();

        $topads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '7')->where('status', '1')->get()
            : collect();

        $middleads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '8')->where('status', '1')->inRandomOrder()->get()
            : collect();

        $bottomads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '9')->where('status', '1')->inRandomOrder()->get()
            : collect();

        return compact(
            'property',
            'prop_images',
            'similarproperties',
            'data',
            'properties',
            'bed_type_properties',
            'topads',
            'middleads',
            'bottomads'
        );
    }

    public function searchProperties(Request $request): array
    {
        $filters = $request->only([
            'location', 'county', 'city', 'main_cat', 'search_type',
            'min_price', 'max_price', 'min_bed', 'max_bed', 'min_bathroom', 'bedrooms', 'bathrooms',
            'property_type', 'preference', 'bed_type', 'no_tenants', 'user_id', 'fdate', 'tdate',
        ]);
        $mainCat = $request->integer('main_cat') ?: null;
        $filters['main_cat'] = $mainCat;
        session([
            'search_type' => $request->query('search_type', 'all'),
            'main_categorty' => $mainCat,
        ]);

        $allproperties = $this->propertyRepository->search($filters, 15);

        $featuredproperties = Property::query()
            ->with(['User', 'property_images'])
            ->where('status', 1)
            ->whereIn('subcription_type', [1, 3, 4, 5])
            ->take(8)
            ->get();

        $featuredpropertiescount = $featuredproperties->count();
        $allpropertiescount = $allproperties->total();

        $topads = Schema::hasTable('ads')
            ? (Schema::hasColumn('ads', 'page')
                ? Ads::where('page', 'Properties List')->where('display_section', 'top')->where('status', 'on')->get()
                : Ads::where('ad_id', '7')->where('status', '1')->get())
            : collect();

        $middleads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '8')->where('status', '1')->inRandomOrder()->get()
            : collect();

        $bottomads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '9')->where('status', '1')->inRandomOrder()->get()
            : collect();

        $banners = Schema::hasTable('banners')
            ? Banner::where('status', 'active')->where('page', 'property')->orderBy('sort_order', 'asc')->get()
            : collect();

        $counties = Schema::hasTable('ie_counties')
            ? DB::table('ie_counties')->where('status', 1)->get()
            : collect();

        $bed_type_properties = Schema::hasTable('bed_type')
            ? DB::table('bed_type')->get()
            : collect();

        $titles = [
            1 => 'Residential Rent',
            2 => 'Sharing Room - For Rent',
            3 => 'Commercial Rent',
            4 => 'Parking - For Rent/Sale',
            5 => 'Residential Sale - For Sale',
            6 => 'Commercial Sale - For Sale',
            7 => 'Parking For Sale',
            8 => 'Holiday Homes',
        ];

        $user_name = 0;
        $user = '';
        $title = !empty($mainCat) && isset($titles[(int) $mainCat]) ? $titles[(int) $mainCat] : 'View All Properties';
        $search_title = !empty($mainCat) ? 'Customized Search' : 'Choose Your Type';
        $data = $allproperties;

        $properties = [];
        for ($i = 1; $i <= 6; $i++) {
            $properties[$i] = $this->propertyRepository->getBySubscriptionTier(
                $i,
                8,
                false,
                !empty($mainCat) ? (int) $mainCat : null,
                $filters
            );
        }

        $properties[2] = $allproperties;

        return compact(
            'allproperties',
            'featuredproperties',
            'featuredpropertiescount',
            'allpropertiescount',
            'topads',
            'middleads',
            'bottomads',
            'banners',
            'counties',
            'bed_type_properties',
            'user_name',
            'user',
            'search_title',
            'title',
            'data',
            'properties'
        );
    }

    public function getNeededProperties(Request $request): array
    {
        $mainCat = (int) $request->input('main_cat', 9);
        $filters = $request->only(['location', 'min_price', 'max_price', 'min_bathroom', 'user_id']);

        $properties = $this->propertyRepository->getNeeded($mainCat, $filters, 16);

        $titles = [
            9 => 'Needed - Residential Properties',
            10 => 'Needed - Sharing Rooms',
            11 => 'Needed - Commercial Properties',
            12 => 'Needed - Parking',
        ];

        $title = $titles[$mainCat] ?? 'Needed Properties';
        $search_title = $title;
        $user_name = 0;
        $data = $request->all();

        $topads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '10')->where('status', '1')->get()
            : collect();

        $middleads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '11')->where('status', '1')->inRandomOrder()->get()
            : collect();

        $bottomads = Schema::hasTable('ads')
            ? Ads::where('ad_id', '12')->where('status', '1')->inRandomOrder()->get()
            : collect();

        $main_cat = $mainCat;

        return compact(
            'data',
            'properties',
            'search_title',
            'title',
            'topads',
            'middleads',
            'bottomads',
            'user_name',
            'main_cat'
        );
    }

    public function getParkingSlots(Request $request): array
    {
        $city = trim($request->string('city', session('city_session') ?? '')->toString());
        $parkingCat = session('parking_cat', 'Rent');

        if (Schema::hasTable('parking_slots')) {
            $query = ParkingSlot::query()->whereIn('status', ['active', '1']);
            if (!empty($parkingCat) && Schema::hasColumn('parking_slots', 'transaction_type')) {
                $query->where(function ($query) use ($parkingCat) {
                    $query->where('transaction_type', $parkingCat);
                    if ($parkingCat === 'Rent') {
                        $query->orWhereNull('transaction_type');
                    }
                });
            }
            if ($city !== '') {
                $query->where(function ($query) use ($city) {
                    $query->where('full_address', 'like', "%{$city}%")
                        ->orWhere('town', 'like', "%{$city}%")
                        ->orWhere('district', 'like', "%{$city}%");
                });
            }
            $featuredColumn = Schema::hasColumn('parking_slots', 'make_featured') ? 'make_featured' : 'featured';
            $featuredslots = (clone $query)->whereIn($featuredColumn, ['on', '1'])->latest('id')->take(6)->get();
            $parkingslots = $query->latest('id')->paginate(15)->withQueryString();
        } else {
            $query = Property::query()->with(['User', 'property_images'])->where('main_cat', 4)->where('status', 1);
            if (!empty($city)) {
                $query->where('city', 'like', '%' . $city . '%');
            }
            $parkingslots = $query->latest('id')->paginate(15)->withQueryString();
            $featuredslots = Property::query()->with(['User', 'property_images'])->where('main_cat', 4)->where('status', 1)->take(6)->get();
        }

        $parkingslotscount = $parkingslots->total();
        $featuredslotscount = $featuredslots->count();

        $banners = Schema::hasTable('banners')
            ? Banner::where('status', 'active')->where('page', 'property')->orderBy('sort_order', 'asc')->get()
            : collect();

        $topads = Schema::hasTable('ads')
            ? (Schema::hasColumn('ads', 'page')
                ? DB::table('ads')->where('page', 'Parking Slots')->where('display_section', 'top')->where('status', 'on')->get()
                : DB::table('ads')->where('ad_id', 1)->where('status', '1')->get())
            : collect();

        $string = $city;

        return compact(
            'parkingslots',
            'featuredslots',
            'featuredslotscount',
            'parkingslotscount',
            'topads',
            'banners',
            'string',
        );
    }

    public function getParkingSlotDetail(int $id): array
    {
        $hasParkingTable = Schema::hasTable('parking_slots');
        $property = $hasParkingTable
            ? ParkingSlot::whereIn('status', ['active', '1'])->find($id)
            : Property::query()->where('main_cat', 4)->where('status', 1)->find($id);

        if (! $property) {
            abort(404);
        }

        if (!$hasParkingTable || Schema::hasColumn('parking_slots', 'view_count')) {
            $property->increment('view_count');
        }

        $photo = $hasParkingTable ? $property->image : $property->main_image;
        $photoDirectory = $hasParkingTable ? 'uploads/slots/' : 'uploads/properties/';

        return compact('property', 'photo', 'photoDirectory');
    }
}
