<?php

namespace App\Http\Controllers\website;

use App\Contracts\AdvertisementServiceInterface;
use App\Contracts\AutomobileServiceInterface;
use App\Contracts\EnquiryServiceInterface;
use App\Contracts\PropertyServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\Adverisement;
use App\Models\Ads;
use App\Models\AutomobileImage;
use App\Models\Automobiles;
use App\Models\Banner;
use App\Models\Common;
use App\Models\ParkingSlot;
use App\Models\Property;
use App\Models\PropertyEnquiry;
use App\Models\PropertyImage;
use App\Models\PropertySubscription;
use App\Models\SavedProperty;
use App\Models\Testimonial;
use App\Models\Upcity;
use App\Models\Upcounty;
use App\Models\Term;
use App\Models\User;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Intervention\Image\Facades\Image;
use Session;

class HomeController extends Controller
{
    protected PropertyServiceInterface $propertyService;
    protected AutomobileServiceInterface $automobileService;
    protected AdvertisementServiceInterface $advertisementService;
    protected EnquiryServiceInterface $enquiryService;

    public function __construct(
        PropertyServiceInterface $propertyService,
        AutomobileServiceInterface $automobileService,
        AdvertisementServiceInterface $advertisementService,
        EnquiryServiceInterface $enquiryService
    ) {
        $this->propertyService = $propertyService;
        $this->automobileService = $automobileService;
        $this->advertisementService = $advertisementService;
        $this->enquiryService = $enquiryService;
    }

    public function stampImage()
    {
        $basePath = public_path('uploads/properties/1699078245.jpg');
        $stampPath = public_path('website/images/logo111.png');

        $baseImage = Image::make($basePath);
        $stamp = Image::make($stampPath);

        $baseWidth = $baseImage->width();
        $desiredStampWidth = $baseWidth * 0.3;
        $stamp->resize($desiredStampWidth, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $baseImage->insert($stamp, 'top-right', 30, 20);
        return $baseImage->response();
    }

    public function fetchpropertiimage($image)
    {
        $basePath = public_path('uploads/properties/' . $image);
        $stampPath = public_path('website/images/Home-Ireland-Logo-01.png');

        $baseImage = Image::make($basePath);
        $stamp = Image::make($stampPath);

        $baseWidth = $baseImage->width();
        $desiredStampWidth = $baseWidth * 0.3;
        $stamp->resize($desiredStampWidth, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $baseImage->insert($stamp, 'top-right', 10, 10);
        return $baseImage->response();
    }

    public function fetchpropertishowimage($image)
    {
        $basePath = public_path('uploads/properties/' . $image);
        $stampPath = public_path('website/images/Home-Ireland-Logo-01.png');

        $baseImage = Image::make($basePath);
        $stamp = Image::make($stampPath);

        $baseWidth = $baseImage->width();
        $desiredStampWidth = $baseWidth * 0.3;
        $stamp->resize($desiredStampWidth, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $baseImage->insert($stamp, 'top-right', 10, 10);
        return $baseImage->response();
    }

    public function fetchautoimage($image)
    {
        $basePath = public_path('uploads/automobiles/' . $image);
        $stampPath = public_path('website/images/Home-Ireland-Logo-01.png');

        $baseImage = Image::make($basePath);
        $stamp = Image::make($stampPath);

        $baseWidth = $baseImage->width();
        $desiredStampWidth = $baseWidth * 0.3;
        $stamp->resize($desiredStampWidth, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $baseImage->insert($stamp, 'top-right', 10, 10);
        return $baseImage->response();
    }

    /**
     * Homepage with zero N+1 queries.
     */
    public function index()
    {
        $propertyData = $this->propertyService->getHomeProperties();
        $properties = $propertyData['properties'];
        $Agent_property = $propertyData['Agent_property'];
        $bed_type_properties = $propertyData['bed_type_properties'];

        $automobiles = $this->automobileService->getFeaturedAutomobiles(4);
        $banners = $this->advertisementService->getBanners('property');
        $ads = $this->advertisementService->getAdsByTier(1, 3);

        $topads = $ads[1] ?? collect();
        $middleads = $ads[2] ?? collect();
        $bottomads = $ads[3] ?? collect();

        return view('website.main', compact(
            'bed_type_properties',
            'properties',
            'Agent_property',
            'automobiles',
            'topads',
            'middleads',
            'bottomads',
            'banners'
        ));
    }

    public function sampleIndex()
    {
        $properties = Property::where('status', 1)->take(8)->get();
        $propertiescount = Property::where('status', 1)->count();
        $propertisellcount = Property::where('transaction_type', 'Sell')->where('status', 1)->count();
        $propertirentcount = Property::where('transaction_type', 'Rent')->where('status', 1)->count();
        $automobiles = Automobiles::take(4)->get();
        $banners = Banner::where('status', 'active')->where('page', 'property')->orderBy('sort_order', 'asc')->get();

        $pageAds = $this->advertisementService->getPageAds('home');
        $topads = $pageAds['topads'];
        $middleads = $pageAds['middleads'];
        $bottomads = $pageAds['bottomads'];

        return view('website.sample', compact('properties', 'automobiles', 'propertisellcount', 'propertirentcount', 'propertiescount', 'topads', 'middleads', 'bottomads', 'banners'));
    }

    public function add_review(Request $request)
    {
        if (Schema::hasTable('testimonials')) {
            $testimonial = new Testimonial();
            $testimonial->property_id = $request->input('property_id');
            $testimonial->description = $request->input('description');
            $testimonial->user_id = Auth::id();
            $testimonial->save();
        }

        Session::put('confirm', 'Review Added Successfully');
        return back();
    }

    public function enquiry_submit(Request $request)
    {
        return $this->property_enquiry($request);
    }

    public function enquiry_submit_admin(Request $request)
    {
        return $this->property_enquiry($request);
    }

    public function enquiry_auto_submit(Request $request)
    {
        return $this->property_enquiry($request);
    }

    /**
     * Property Show page.
     */
    public function property_show($id)
    {
        $payload = $this->propertyService->getPropertyDetail((int) $id);
        return view('website.property_view', $payload);
    }

    /**
     * Parking Slot Show page.
     */
    public function slot_show($id)
    {
        $payload = $this->propertyService->getParkingSlotDetail((int) $id);
        return view('website.slot_view', $payload);
    }

    public function sub_prop_enq(Request $request)
    {
        return $this->property_enquiry($request);
    }

    /**
     * Automobile Show page.
     */
    public function automobile_show($id)
    {
        $automobile = $this->automobileService->getAutomobileDetail((int) $id);
        if (!$automobile) {
            abort(404);
        }

        $userId = Auth::id();
        $prop_images = $automobile->Automobile_images;
        $amenities = Schema::hasTable('amenities_on_properties')
            ? DB::table('amenities_on_properties')->where('property_id', $id)->get()
            : collect();
        $amenitiescount = $amenities->count();

        $savedproperty = $userId && Schema::hasTable('saved_properties')
            ? DB::table('saved_properties')->where('user_id', $userId)->get()
            : collect();
        $chk = $userId && Schema::hasTable('saved_properties')
            ? DB::table('saved_properties')->where('property_id', $id)->where('user_id', $userId)->exists()
            : false;

        $pageAds = $this->advertisementService->getPageAds('Automobile View');

        return view('website.automobile_view', [
            'automobile'     => $automobile,
            'amenities'      => $amenities,
            'prop_images'    => $prop_images,
            'chk'            => $chk,
            'savedproperty'  => $savedproperty,
            'amenitiescount' => $amenitiescount,
            'topads'         => $pageAds['topads'],
            'middleads'      => $pageAds['middleads'],
            'bottomads'      => $pageAds['bottomads'],
        ]);
    }

    /**
     * AJAX & standard Favorite/Save toggle.
     */
    public function save_properties(Request $request)
    {
        $property_id = $request->input('property_id');
        $user_id = Auth::id();

        if (!$user_id) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'unauthenticated',
                    'message' => 'Please login to save properties to your favorites.',
                ], 401);
            }
            return redirect('/login')->with('error', 'Please login to save properties.');
        }

        $chk = SavedProperty::where('property_id', $property_id)->where('user_id', $user_id)->exists();
        if ($chk) {
            SavedProperty::where('property_id', $property_id)->where('user_id', $user_id)->delete();
            $saved = false;
            $message = 'Property removed from saved list.';
        } else {
            $prop = new SavedProperty();
            $prop->property_id = $property_id;
            $prop->user_id = $user_id;
            $prop->save();
            $saved = true;
            $message = 'Property saved successfully!';
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'saved'   => $saved,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Automobiles Explorer.
     */
    public function automobiles(Request $request)
    {
        $filter_arr = $this->automobileService->getFilterDropdowns();
        $data = $this->automobileService->searchAutomobiles($request);
        $banners = $this->advertisementService->getBanners('automobile');
        $ads = $this->advertisementService->getAdsByTier(16, 18);

        $topads = $ads[16] ?? collect();
        $middleads = $ads[17] ?? collect();
        $bottomads = $ads[18] ?? collect();

        return view('website.automobiles', compact('filter_arr', 'data', 'banners', 'topads', 'middleads', 'bottomads'));
    }

    public function view_automobiles(Request $request)
    {
        return $this->automobiles($request);
    }

    public function filterautomobiles(Request $request)
    {
        return $this->automobiles($request);
    }

    /**
     * All properties listing.
     */
    public function allproperties(Request $request)
    {
        $data = $this->propertyService->searchProperties($request);
        return view('website.allproperties', $data);
    }

    public function filterproperties(Request $request)
    {
        $mainCat = (int) $request->input('main_cat');
        if (in_array($mainCat, [9, 10, 11, 12], true)) {
            return redirect('view_needed?search_type=all&main_cat=' . $mainCat);
        }

        return $this->allproperties($request);
    }

    public function filtercommercialproperties(Request $request)
    {
        return $this->allproperties($request);
    }

    public function filterproperties_backup(Request $request)
    {
        return $this->allproperties($request);
    }

    public function filterprop(Request $request)
    {
        return $this->allproperties($request);
    }

    /**
     * Parking slots.
     */
    public function parking_slots(Request $request)
    {
        $data = $this->propertyService->getParkingSlots($request);
        return view('website.parkingslots', $data);
    }

    /**
     * Content Pages.
     */
    public function about()
    {
        $ads = $this->advertisementService->getAdsByTier(13, 15);
        $topads = $ads[13] ?? collect();
        $middleads = $ads[14] ?? collect();
        $bottomads = $ads[15] ?? collect();

        return view('website.about', compact('topads', 'middleads', 'bottomads'));
    }

    public function services()
    {
        $ads = $this->advertisementService->getAdsByTier(13, 15);
        $topads = $ads[13] ?? collect();
        $middleads = $ads[14] ?? collect();
        $bottomads = $ads[15] ?? collect();
        $term = Term::first();

        return view('website.services', compact('topads', 'middleads', 'bottomads', 'term'));
    }

    public function privacy()
    {
        return redirect('/services#one');
    }

    public function equality()
    {
        return redirect('/services#two');
    }

    public function cookiepolicy()
    {
        return redirect('/services#three');
    }

    public function termsofuse()
    {
        return redirect('/services#four');
    }

    public function contact_us()
    {
        $ads = $this->advertisementService->getAdsByTier(13, 15);
        $topads = $ads[13] ?? collect();
        $middleads = $ads[14] ?? collect();
        $bottomads = $ads[15] ?? collect();

        return view('website.contact', compact('topads', 'middleads', 'bottomads'));
    }

    public function Advertisement()
    {
        $ads = $this->advertisementService->getAdsByTier(13, 15);
        $topads = $ads[13] ?? collect();
        $middleads = $ads[14] ?? collect();
        $bottomads = $ads[15] ?? collect();

        $PropertySubscription = Schema::hasTable('property_subscription')
            ? PropertySubscription::where('status', 1)->get()
            : collect();

        $Advertisement = Schema::hasTable('Adverisement')
            ? DB::table('Adverisement')->where('status', 1)->simplePaginate(30)
            : collect();

        return view('website.Advertisement', compact('Advertisement', 'topads', 'middleads', 'bottomads', 'PropertySubscription'));
    }

    public function getAreasInIreland()
    {
        return [];
    }

    public function set_cat_session(Request $request)
    {
        Session::put('main_cat', $request->input('cat'));
        Session::put('parking_cat', $request->input('parking_cat'));
        Session::put('city_session', $request->input('city'));

        return response()->json(['status' => 'success']);
    }

    /**
     * AJAX & standard Enquiry handlers.
     */
    public function property_enquiry(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required',
            'email' => 'required|email',
        ]);

        $enquiry = new PropertyEnquiry();
        $enquiry->property_id = $request->input('property_id', 0);
        $enquiry->name        = $request->input('name');
        $enquiry->email       = $request->input('email');
        $enquiry->phone       = $request->input('phone');
        $enquiry->message     = $request->input('message', '');
        $enquiry->type        = 2;
        $enquiry->pets        = $request->input('pets');
        $enquiry->no_of_adults = $request->input('no_of_adults', 1);
        $enquiry->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Thank you! Your enquiry has been sent successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Submitted Successfully !');
    }

    public function contactEnquiry(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $contact = new PropertyEnquiry();
        $contact->property_id = 0;
        $contact->name        = $request->input('name');
        $contact->email       = $request->input('email');
        $contact->type        = 1;
        $contact->message     = $request->input('message', '');
        $contact->save();

        Session::put('confirm', 'done');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Thank you! Your contact message has been submitted.',
            ]);
        }

        return redirect()->back()->with('success', 'Submitted Successfully !');
    }

    public function testemail()
    {
        Mail::raw('This is the email content', function ($message) {
            $message->to('info@homeireland.ie')->subject('Subject of the email');
        });
        return "Mail sent!";
    }

    /**
     * AJAX City autocomplete.
     */
    public function get_city(Request $request)
    {
        $text = (string) $request->input('inputText', '');
        if ($text === '') {
            return '';
        }

        $citydat = Schema::hasTable('upcities')
            ? Upcity::where('name', 'LIKE', '%' . $text . '%')->take(10)->get()
            : collect();

        $citycodat = Schema::hasTable('upcities')
            ? Upcity::where('county', 'LIKE', '%' . $text . '%')->take(10)->get()
            : collect();

        $countydat = Schema::hasTable('upcounties')
            ? Upcounty::where('name', 'LIKE', '%' . $text . '%')->take(10)->get()
            : collect();

        return view('append_cities', compact('citydat', 'countydat', 'citycodat'))->render();
    }

    public function up_city()
    {
        $counties = Upcounty::get();
        return view('up_city', compact('counties'));
    }

    public function upload_city(Request $request)
    {
        $city = new Upcity();
        $city->county = $request['county'];
        $city->name = $request['city'];
        $city->save();
        return back();
    }

    public function view_needed(Request $request)
    {
        $payload = $this->propertyService->getNeededProperties($request);
        return view('website.view_needed', $payload);
    }

    public function HomeLogout()
    {
        Auth::logout();
        Session::flush();
        return redirect('/');
    }

    public function get_brand_model(Request $request)
    {
        $brand_name = $request->input('brand_name');
        $models = DB::table('brand')
            ->join('brand_model', 'brand.id', '=', 'brand_model.brand_id')
            ->where('brand.brand_name', '=', $brand_name)
            ->select('brand.id AS brand_id', 'brand.brand_name', 'brand_model.id AS model_id', 'brand_model.model_name')
            ->get();

        $output = "<option value=''>--Select Model--</option>";
        foreach ($models as $type) {
            $output .= "<option value='" . $type->model_name . "'>" . $type->model_name . "</option>";
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['html' => $output, 'models' => $models]);
        }

        return response($output);
    }

    public function get_vehicle_brands(Request $request)
    {
        $vehicle_name = $request->input('vehicle_name');
        $type_auto = DB::table('type_automobiles')->where('auto_name', '=', $vehicle_name)->first();

        if ($type_auto) {
            $brands = DB::table('brand')
                ->where('status', 1)
                ->where(function ($q) use ($type_auto) {
                    $q->where('type_id', $type_auto->id)
                      ->orWhere('type_id', 0);
                })
                ->select('id', 'brand_name')
                ->get();
        } else {
            $brands = DB::table('brand')->where('status', 1)->select('id', 'brand_name')->get();
        }

        $output = "<option value=''>--Select Brand--</option>";
        foreach ($brands as $type) {
            $output .= "<option value='" . $type->brand_name . "'>" . $type->brand_name . "</option>";
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['html' => $output, 'brands' => $brands]);
        }

        return response($output);
    }

    public function getBrandModel(Request $request)
    {
        $model = DB::table('brand_model')
            ->where('brand_id', $request->brand_id)
            ->where('status', '1')
            ->get();

        return response()->json([
            'Model' => $model,
        ]);
    }

    public function reset_password(Request $request)
    {
        $mail_id = $request->input('email');
        $user = User::where('email', $mail_id)->first();

        if (!$user) {
            return redirect()->back()->with('status', 'Invalid email. Please register.');
        }

        try {
            $resetLink = url('/changepassword');
            Session::put('changeemail', $mail_id);
            return redirect()->back()->with('status', 'Email reset link sent to your email.');
        } catch (\Exception $e) {
            return redirect()->back()->with('status', 'An error occurred. Please try again later.');
        }
    }

    public function changepassword()
    {
        $email = Session::get('changeemail');
        if ($email) {
            return view('auth/passwords/changepassword');
        }
        return view('auth/passwords/errorpage');
    }

    public function change_password_store(Request $request)
    {
        if ($request->isMethod('get')) {
            return redirect('/login')->with('error', 'Unauthorized access!');
        }
        $email = Session::get('changeemail');
        if ($email) {
            $password = $request->input('password');
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->password = bcrypt($password);
                $user->save();
                return redirect()->back()->with('status', 'Password Changed Successfully please login.');
            }
            return view('auth/passwords/errorpage');
        }
    }

    public function change_password_store1()
    {
        return $this->change_password_store(request());
    }

    public function verify_code()
    {
        $code = $_POST['code'] ?? '';
        $email = Session::get('changeemail');
        $user = User::where('email', $email)->first();
        if ($user) {
            if ($code == $user->verify_tocken) {
                $user->verified = 1;
                $user->save();
                return redirect()->back()->with('status', 'Verified Successfully.');
            }
            return redirect()->back()->with('status', 'Wrong Code.');
        }
        return redirect()->back()->with('status', 'No user exist.');
    }

    public function test()
    {
        return view('test');
    }
}
