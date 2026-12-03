<?php
namespace App\Http\Controllers\panel;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\AmenitiesOnProperties;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\AutomobileImage;
use App\Models\SavedProperty;
use App\Models\Automobiles;
use App\Models\ParkingSlot;
use App\Models\Chat;
use App\Models\User;
use App\Models\Ads;
use App\Models\Common;
use App\Models\Purchased_slot;
use App\Models\Advertisement;
use App\Models\PropertySubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Auth;
use Intervention\Image\Facades\Image as InterventionImage;
use Illuminate\Support\Facades\DB;
use Session;
use Intervention\Image\Facades\Image;

class AutomobilesController extends Controller
{
    public function __construct()
    {
        
      Session::forget('main_cat');
    //   Session::forget('a_id');
      Session::forget('property_id');
      
    }

   
    public function index(Request $request)
    {
        if (!$request->user()) {
            return redirect('/automobiles');
        }

        $search_key = $request->query('search_key', '');
        $Automobiles = Automobiles::where('user_id', $request->user()->id)
            ->when(is_string($search_key) && $search_key !== '' && $search_key !== 'all',
                fn ($query) => $query->where('type', $search_key))
            ->latest('id')->paginate(20)->withQueryString();

        return view('panel.automobile.index', compact('Automobiles', 'search_key'));
    }

    public function Location(Request $request)
    {
        $data = null;
        if ($id = $request->query('edit_id')) {
            $data = Automobiles::findOrFail($id);
            $this->authorize('update', $data);
            $request->session()->put('a_id', $data->id);
        } elseif ($id = $request->session()->get('a_id')) {
            $data = Automobiles::find($id);
            if ($data) {
                $this->authorize('update', $data);
            }
        } else {
            $this->authorize('create', Automobiles::class);
        }
        $county = DB::table('ie_counties')->where('status', 1)->get();

        return view('panel.automobile.location', compact('data', 'county'));
    }

    public function Auto_store(Request $request)
    {
        $no = $request->integer('no');
        if (!in_array($no, [2, 3, 4], true)) {
            return redirect()->route('Auto_Location');
        }

        $data = Automobiles::find($request->session()->get('a_id'));
        if ($data) {
            $this->authorize('update', $data);
        } elseif ($no === 2 && $request->isMethod('post')) {
            $this->authorize('create', Automobiles::class);
        } else {
            $request->session()->forget('a_id');
            return redirect()->route('Auto_Location');
        }

        if ($request->isMethod('post')) {
            $data = (new Common())->auto_store($request);
        }

        if ($no === 2) {
            $filter_arr = array_map(
                fn ($table) => DB::table($table)->where('status', 1)->get(),
                ['type_automobiles', 'brand_model', 'brand', 'fuel_type', 'color', 'body_type']
            );
            $vehicleType = DB::table('type_automobiles')->where('auto_name', $data->aname)->value('id');
            if ($vehicleType) {
                $filter_arr[2] = $filter_arr[2]->whereIn('type_id', [$vehicleType, 0]);
            }

            $make = $filter_arr[2]->firstWhere('brand_name', $data->brand)
                ?? $filter_arr[2]->firstWhere('id', $data->brand);
            $models = $make ? $filter_arr[1]->where('brand_id', $make->id) : collect();

            return view('panel.automobile.details', compact('data', 'filter_arr', 'make', 'models'));
        }
        if ($no === 3) {
            return view('panel.automobile.description', compact('data'));
        }
        if ($data->main_id !== null) {
            $PropertySubscription = PropertySubscription::all();

            return view('panel.automobile.plan_auto_needed', compact('data', 'PropertySubscription'));
        }

        $property_arr = AutomobileImage::where('a_id', $data->id)->pluck('image')->all();

        return view('panel.automobile.media', compact('data', 'property_arr'));
    }

    public function  automobileNeededRedirectToPurchasePage(Request $request){
        $no = $request->input('no', isset($_GET['no']) ? $_GET['no'] : 0);
        $eid = \Session::get('a_id'); // Assuming the ID is in the session as in Auto_store
        
        if($no==4)
        {
           $property_arr=array();
           $PropertyImage=AutomobileImage::where('a_id',$eid)->get();
           
           
           foreach($PropertyImage as $p)
           {
           $property_arr[]=$p->image;
           }
           
           
           return redirect()->route('Automobiles');
        }
        
        
    }
    
    
    public function Auto_media_store(Request $request)
    {
        $data = Automobiles::find($request->session()->get('a_id'));
        if (!$data) {
            return redirect()->route('Auto_Location');
        }
        $this->authorize('update', $data);
        $request->validate([
            'list_image' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
            'extra_img' => ['nullable', 'array'],
            'extra_img.*' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:51200'],
            'Youtube_video_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        $common = new Common();
        if ($file = $request->file('list_image')) {
            $data->main_image = $common->upload_image('automobiles', $file);
        }
        if ($file = $request->file('video')) {
            $data->video_url = $common->upload_video('videos', $file);
        }
        if ($request->has('Youtube_video_url')) {
            $data->Youtube_video_url = $request->input('Youtube_video_url');
        }
        $data->save();

        foreach (array_filter($request->file('extra_img') ?? []) as $file) {
            $image = new AutomobileImage();
            $image->image = $common->upload_image('automobiles', $file);
            $image->a_id = $data->id;
            $image->save();
        }

        if ($request->user()->role === 'agent') {
            $data = DB::transaction(function () use ($data) {
                $listing = Automobiles::lockForUpdate()->findOrFail($data->id);
                if ($listing->payment_status) {
                    return $listing;
                }
                $slot = DB::table('purchased_slot')->where('user_id', $listing->user_id)
                    ->where('status', 1)->where('payment_status', 1)->whereColumn('used_slot', '<', 'slot_number')
                    ->orderBy('slot_number')->orderBy('id')->lockForUpdate()->first();

                if ($slot) {
                    $used = $slot->used_slot + 1;
                    DB::table('purchased_slot')->where('id', $slot->id)
                        ->update(['used_slot' => $used, 'status' => (int) ($used < $slot->slot_number)]);
                    $listing->subcription_type = $slot->subscription_id;
                    $listing->payment_status = 1;
                    $listing->save();
                }

                return $listing;
            }, 3);
        }

        if ($data->payment_status) {
            return redirect()->route('Automobiles');
        }
        if ($request->user()->role === 'agent') {
            return redirect()->route('myslots');
        }

        $PropertySubscription = PropertySubscription::all();

        return view('panel.automobile.plan_auto', compact('data', 'PropertySubscription'));
    }

   public function Auto_pay_now($property_id)
    {
       
       $property = Automobiles::findOrFail($property_id);
       $this->authorize('update', $property);
       Session::put('a_id',$property_id);
       
    
    //   echo$main_cat;exit;
       $PropertySubscription=PropertySubscription::all();
                            $title="Automobiles";
                            Session::put('title', $title);
       
           if(auth::user()->role=="agent")
           {
             
            //   k1
            return redirect()->route('myslots');
           }
           else
           {
              $data=Automobiles::find($property_id);
             return view('panel.automobile.plan_auto',compact('data','PropertySubscription'));
               
           }
       
       
    }
    public function Auto_single(Request $request, ?string $id = null)
    {
        $id ??= $request->query('id');
        abort_unless(is_string($id) && ctype_digit($id), 404);
        $data = Automobiles::findOrFail($id);
        $AutomobileImage = AutomobileImage::where('a_id', $id)->get();

        return view('Automobiles.Automobile_single', compact('data', 'AutomobileImage'));
    }
    public function Auto_search()
    {
        $data=array();
         Session::forget('a_id');
        if(isset($_GET['edit_id']))
        {
            $eid=$_GET['edit_id'];
            $data = Automobiles::findOrFail($eid);
            $this->authorize('update', $data);
            Session::put('a_id', $data->id);
        }
 
        return view('Automobiles.Automobile_Search',compact('data'));
    }
      public function Auto_delete($id)
    {
        $automobile = Automobiles::findOrFail($id);
        $this->authorize('delete', $automobile);
        $Automobiles = $automobile->delete();
        if($Automobiles)
        {
           $AutomobileImage=AutomobileImage::where('a_id',$id)->delete();
            if(auth::user()->role=="agent")
                {
                 $existing_slot=$purches_slot=DB::table('purchased_slot')->select('*')->where('user_id',auth::user()->id)->whereNot('used_slot',0)->where('status',1)->where('payment_status',1)->orderby('slot_number','asc')->first();
                   if(!$existing_slot)
                   {
                         $purches_slot=DB::table('purchased_slot')->select('*')->where('user_id',auth::user()->id)->whereNot('used_slot',0)->where('status',0)->where('payment_status',1)->orderby('slot_number','asc')->first();
                        if($purches_slot)
                        {
                            $used_slot=($purches_slot->used_slot)-1;
                            DB::table('purchased_slot')->where('id',$purches_slot->id)->update(['used_slot'=>$used_slot,'status'=>1]);
                        }
                   }
                 else
                    {
                    $purches_slot=DB::table('purchased_slot')->select('*')->whereNot('used_slot',0)->where('user_id',auth::user()->id)->where('status',1)->where('payment_status',1)->orderby('slot_number','asc')->first();
                    $used_slot=($purches_slot->used_slot)-1;
                     DB::table('purchased_slot')->where('id',$purches_slot->id)->update(['used_slot'=>$used_slot]);
                    }
                }
        return redirect()->back()->with('success','Deleted Successfully');
        }
        else
        {
            return redirect()->back()->with('success','Try later ');
        }
    }
    public function view_automobile()
    {
      $view=$_GET['view_id'];
      $property=Automobiles::find($view);
      $prop_images=AutomobileImage::where('a_id',$view)->get();
      return view('panel.automobile.display_view_automobiles',compact('property','prop_images'));
    }
    public function scheam_auto()
    {
        Session::forget('main_cat');
       Session::forget('property_id');
       Session::forget('a_id');
       Session::forget('category');
       Session::forget('category_id');
       Session::forget('amount');
       
         if(isset($_GET['edit_id']))
            {
                 $data = Automobiles::findOrFail($_GET['edit_id']);
                 $this->authorize('update', $data);
                 Session::put('a_id', $data->id);
                //  Session::put('main_cat',$data->main_cat);
            }
            else
            {
                $this->authorize('create', Automobiles::class);
                $data = new Automobiles();
                $data->user_id = auth()->id();
                $data->save();
                Session::put('a_id', $data->id);
               
            }
            // echo Session::get('property_id');exit;
       
       $PropertySubscription=PropertySubscription::all();
        return view('panel.automobile.plan_new',compact('data','PropertySubscription'));
    }
    
    
    public function addAutomobileNeeded(Request $request)
    {
        
        // 
           Session::forget('main_cat');
           Session::forget('property_id');
           Session::forget('a_id');
           Session::forget('category');
           Session::forget('category_id');
           Session::forget('amount');
       
         if(isset($_GET['edit_id']))
            {
                
                 $data = Automobiles::findOrFail($_GET['edit_id']);
                 $this->authorize('update', $data);
                 Session::put('a_id', $data->id);
                //  Session::put('main_cat',$data->main_cat);
                
            }
            else
            {
                
                
                $this->authorize('create', Automobiles::class);
                $data = new Automobiles();
                $data->user_id = auth()->id();
                $data->main_id='13';
                $data->save();
                Session::put('a_id', $data->id);
                
               
            }
            // echo Session::get('property_id');exit;
    //   dd($data);
        $PropertySubscription=PropertySubscription::all();
        return view('panel.automobile.plan_automobile_needed',compact('data','PropertySubscription'));
        
        
    }
    public function upgrade_featured_auto()
    {
        // echo"hi";exit;
        $id=Session::get('a_id');
        $property = Automobiles::findOrFail($id);
        $this->authorize('update', $property);
        $property->subcription_type=1;
        $property->save();
        echo"1";
        // return redirect()->back()->with('success','Try later ');
        
    }
}
