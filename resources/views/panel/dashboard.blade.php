@extends('layouts.panel.main')
@section('content')
<style type="text/css">
body{
    font-size:14px;
}
.subscripe:hover
{
background-color: red;
}
a {
    text-decoration: none;
    color: inherit;
}


#profile-image1{
    border-radius:50%;
}
/*.modal {*/
/*  display: none;*/
/*  position: fixed;*/
/*  z-index: 1;*/
/*  left: 0;*/
/*  top: 0;*/
/*  width: 100%;*/
/*  height: 100%;*/
/*  overflow: auto;*/
/*  background-color: rgba(0, 0, 0, 0.5);*/
/*}*/

/*.modal-content {*/
/*  background-color: #fefefe;*/
/*  margin: 15% auto;*/
/*  padding: 20px;*/
/*  border: 1px solid #888;*/
/*  width: 80%;*/
/*}*/

.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}

.custom-list li {
    background-color: #f0f0f0; /* Background color for list items */
    padding: 10px; /* Add padding to the list items */
    margin-bottom: 5px; /* Add margin between list items */
    border: 1px solid #ddd; /* Add a border to each list item */
    border-radius: 5px; /* Add rounded corners to the list items */
    font-family: Arial, sans-serif; /* Specify the font family */
    font-size: 16px; /* Specify the font size */
    cursor:pointer;
}

/* Style list items on hover */
.custom-list li:hover {
    background-color: #e0e0e0; /* Change background color on hover */
}

/* style for the user name container */
@media(max-width:765px){
  .welcome{
        text-align: center;
  }
  .profile-details{
    margin: 5px 10px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }
  .profile-row{
    margin: 4px 0px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }
  .profile-row-item{
    border-radius: 9px;
  }
  .overview{
    border-radius: 10px;
  }
}
@media(min-width:1700px){
 
}

</style>
<section class="postWrapper clearfix myaccount ">
    <div class="account-dashboard">
        <div class="row">
            <?php
            $user_id=auth::user()->id;
            
            ?>
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 brtop-30 brbottom-30 account-dashboard-navigation">
    <div class="clearfix lhs-post-links border-radius-3 lhs-myaccount">
        <div class="clearfix col-lg-12 col-md-12 col-sm-12 col-xs-12 brtop-20">
            <h3 class="font-nunito text-center semi-bold text-uppercase" style="background-color:rgb(221, 221, 221);color:#dc3545;padding:20px;font-weight:900"><b>My Account Overview</b></h3>
            <p class="font-roboto regular"></p>
        </div>
        
        <div class="clearfix col-lg-12 col-md-12 col-sm-12 col-xs-12 menu_new">
                        <div class="row">
                <ul class="font-roboto light tab">

                  <li class="tablinks" onclick="openCity(event, 'event1')">
                    <a href="{{url('/home')}}" class="" >
                      <span class="account-ico dashboard"></span>
                      Dashboard                            
                    </a>
                  </li>

                  <li class="tablinks" >
                    <a  href="{{url('myprofile')}}"class="change-active    text-decoration-none" >
                      <span class="account-ico dashboard"></span>
                      Profile
                    </a>
                  </li>

                  @if(Auth::user()->role === "agent")
                  <li class="tablinks" >
                    <a  href="{{url('myslots')}}"class="change-active    text-decoration-none" >
                      <span class="account-ico dashboard"></span>
                      Slot
                    </a>
                  </li>
                  @endif

                  <li class="tablinks">
                    <a href="{{url('display_property')}}"class="change-active  text-decoration-none" >
                      <span class="account-ico requirements"></span>
                      Properties 
                    </a>
                  </li>

                  <li>
                    <a href="{{url('Automobiles')}}"class="change-active  text-decoration-none" >
                      <span class="account-ico requirements"></span>
                      Automobiles 
                    </a>
                  </li>

                  <li class="tablinks" >
                    <a href="{{url('display_ads')}}"class="change-active  text-decoration-none" >
                      <span class="account-ico requirements"></span>
                      Advertisements 
                    </a>
                  </li>  

                  <li>
                    <a href="{{ route('home', ['section' => 'chat']) }}#support-chat" class="change-active text-decoration-none">
                      <span class="account-ico requirements"></span>
                      Chat
                    </a>
                  </li>                   

                  <!-- <li class="tablinks" >
                    <a  href="{{url('Enquiries')}}"class="change-active    text-decoration-none" >
                      <span class="account-ico dashboard"></span>
                      Enquiries&nbsp; 
                      @if($enquiries_view==1)
                      <i class="fa fa-circle " aria-hidden="true" style="color:#6DCB20"></i>
                    </a>
                    @endif
                  </li> -->

                  <li class="tablinks" >
                    <a href="{{url('Enquiries')}}"class="change-active    text-decoration-none" >
                      <span class="account-ico dashboard"></span>
                      Enquiries
                    </a>
                  </li>

                  <li class="tablinks" onclick="openCity(event, 'event5')">
                    <a href="{{url('payments_history')}}"class="change-active  text-decoration-none" >
                      <span class="account-ico subscriptions"></span>
                      Payment History
                    </a>
                  </li>
                  
                </ul>
            </div>
        </div>
    </div>
</div>            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 rhs-myaccount brtop-30 brbottom-30">

 <div class="row tabcontent mt-4" id="event1" @if(request('section') === 'chat') style="display:none" @endif>
                            <div class="col-lg-8 col-md-8 col-sm-9 col-xs-12 welcome"> 
                                <h2 class="font-nunito semi-bold"> Welcome {{Auth::user()->name}}</h2>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-3 col-xs-12 mb-2 ">
                                
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 brtop-20">
                                <div class="profile-details clearfix border-radius-3">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <h3 class="font-roboto regular">Profile Created on : <span>{{ Auth::user()->created_at?->format('F j, Y') ?? 'Unavailable' }}</span><span class="edit hover-click"><a href="{{ route('myprofile') }}" aria-label="Edit profile"></a></span></h3>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center brtop-20 brbottom-20">
                                        <div class="profile-img clearfix">
                                        @if(Auth::user()=="")
                                          <img alt="User Pic"  src="{{asset('dashboard/assets/images/avatars/1.jpg')}}"id="profile-image1" height="200px" width="230px">
                                      @else
                                         <img alt="User Pic"  src="{{asset(Auth::user()->image ? 'uploads/Agent/' . Auth::user()->image : 'dashboard/assets/images/avatars/1.jpg')}}"id="profile-image1" height="200">
                                        @endif
 </div>
                                        <h1 class="font-nunito semi-bold">{{Auth::user()->name}}</h1>
                                        <h2 class="font-roboto regular">{{Auth::user()->address}}</h2>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 profile-contact">
                                        <ul class="font-roboto regular">
                                            <li><span class="email"></span>{{Auth::user()->email}}</li>
                                            <li><span class="call"></span>{{Auth::user()->phone}}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 brtop-20 ">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6 brbottom-20">
                                      <a href="/display_property"> <div class="profile-count border-radius-3 clearfix property">
                                           <!-- removed the span on the side right side of the value to make it center <span></span> -->
                                            <h5 class="font-nunito semi-bold text-center">{{$prop['propertycount_all_count']}}</h5>
                                            <p class="font-roboto regular text-center">My Properties</p>
                                        </div></a> 
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6 brbottom-20">
                                      <a href="/Automobiles"> 
                                      <div class="profile-count border-radius-3 clearfix contact">
                                           <!-- removed the span on the side right side of the value to make it center <span></span> -->
                                            <h5 class="font-nunito semi-bold text-center">{{$prop['autocount_all_count']}}</h5>
                                            <p class="font-roboto regular text-center">My Automobiles</p>
                                          
                                        </div>
                                          </a>  
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6 brbottom-20">
                                      <a href="/display_ads"> 
                                      <div class="profile-count border-radius-3 clearfix saved">
                                            <!-- removed the span on the side right side of the value to make it center <span></span> -->
                                            <h5 class="font-nunito semi-bold text-center">{{$prop['advertisemnt_all_count']}}</h5>
                                            <p class="font-roboto regular text-center">My Advertisements</p>
                                        </div>
                                        </a> 
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-3 col-xs-6 brbottom-20">
                                        <div class="profile-count border-radius-3 clearfix response">
                                             <!-- removed the span on the side right side of the value to make it center <span></span> -->
                                            <h5 class="font-nunito semi-bold text-center">{{$prop['enquiry_all_count']}}</h5>
                                            <p class="font-roboto regular text-center">My Enquiries</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                      
                <!--<div class="row">-->
                <!--             <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12 mb-2">-->
                <!--            <a href="{{url('basic')}}" class="btn btn-warning font-roboto regular add-prop">-->
                <!--                    <span></span><span class="" style="font-size:14px;"><b>+Add New Propertiess</b></span>-->
                <!--                </a>-->
                <!--            </div>&nbsp;&nbsp;-->
                <!--            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12 mb-2">-->
                <!--            <a href="{{url('Auto_Location')}}" class="btn btn-warning font-roboto regular add-prop">-->
                <!--                    <span></span><span class="" style="font-size:14px;"><b>+Add New Automobiles </b></span>-->
                <!--                </a>-->
                <!--            </div>&nbsp;&nbsp;-->
                <!--            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12 mb-2">-->
                <!--            <a href="{{url('add_ad')}}" class="btn btn-warning font-roboto regular add-prop">-->
                <!--                    <span></span><span class="" style="font-size:14px;"><b>+Add New Advertisements</b></span>-->
                <!--                </a>-->
                <!--            </div>-->
                <!--            <div class="col-lg-1 col-md-4 col-sm-3 col-xs-12 mb-2">-->
                <!--            <a href="{{url('Enquiries')}}" class="btn btn-warning font-roboto regular add-prop">-->
                <!--                    <span></span><span class="" style="font-size:14px;"><b>Enquiries</b></span>-->
                <!--                </a>-->
                <!--            </div>-->
                            <!--k1-->
                <!--            <div class="col-lg-1 col-md-4 col-sm-3 col-xs-12 mb-2">-->
                <!--           <li class="tablinks" onclick="openCity(event, 'event4')">-->
                <!--            <a class="btn btn-warning font-roboto regular add-prop" >-->
                <!--                <span class="account-ico requirements "></span>-->
                <!--                &nbsp;&nbsp;<b  style="font-size:14px;">Chat</b>&nbsp;&nbsp;  </a>-->
                <!--        </li>-->
                <!--            </div>-->
                <!--            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12 mb-2">-->
                            
                <!--            </div>-->
                <!--            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12 mb-2">-->
                           
                <!--            </div>-->
                <!--    </div>-->
                <div class="row justify-content-between">
                    <div class="col-lg-2 col-md-4 d-none d-lg-block mb-2">
                        <a href="{{url('scheam')}}" class="btn btn-warning font-roboto regular add-prop w-100">
                         <b style="font-size:14px;">+ New Properties</b>
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 d-none d-lg-block mb-2">
                         <a href="{{url('scheam_auto')}}" class="btn btn-warning font-roboto regular add-prop w-100">
                            <b style="font-size:14px;">+ New Automobiles</b>
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 d-none d-lg-block mb-2">
                        <a href="{{url('add_ad')}}" class="btn btn-warning font-roboto regular add-prop w-100">
                        <b style="font-size:14px;">+ New Advertisements</b>
                        </a>
                    </div>

                    <div class="col-lg-2 col-md-4 d-none d-lg-block mb-2">
                        <a href="{{url('Enquiries')}}" class="btn btn-warning font-roboto regular add-prop w-100">
                        <b style="font-size:14px;">Enquiries</b>
                        </a>
                    </div>

                     <div class="col-lg-1 col-md-4 d-none d-lg-block mb-2">
                        <a href="{{ route('home', ['section' => 'chat']) }}#support-chat" class="btn btn-warning add-prop w-100">Chat</a>
                    </div>
                </div>

                    
                        </div> 

<section class="row tabcontent mt-4" id="support-chat" @if(request('section') !== 'chat') style="display:none" @endif>
    <div class="col-12">
        <h2>Support chat</h2>
        <ul class="list-unstyled account-message-list">
            @forelse($chats as $message)
                <li class="mb-3">
                    <strong>{{ (int) $message->flag === 1 ? 'You' : 'Support' }}</strong>
                    <small>{{ $message->created_at?->format('d M Y, H:i') }}</small>
                    <p>{{ $message->message }}</p>
                </li>
            @empty
                <li>No messages yet.</li>
            @endforelse
        </ul>
        <form method="POST" action="{{ route('panel.chat.store') }}" class="account-message-form">
            @csrf
            <label for="support-message">
                Message
                <textarea class="form-control" id="support-message" name="message" rows="2" maxlength="2000" required>{{ old('message') }}</textarea>
            </label>
            <button class="btn btn-danger" type="submit">Send</button>
        </form>
        @error('message')
            <p class="text-danger" role="alert">{{ $message }}</p>
        @enderror
    </div>
</section>

<div class="row tabcontent nexttab mt-4" id="event3">
                            <div class="col-lg-8 col-md-8 col-sm-9 col-xs-12"> 
                                <h2 class="font-nunito semi-bold">Automobiles
                                    <!-- <span>Last Login : September 22, 2023, 4:49 pm</span> -->
                                                                    </h2>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-3 col-xs-12 mb-2">
                            <a href="{{url('panel/add-automobiles')}}" class="btn btn-warning font-roboto regular add-prop">
                                    <span></span><span class="" style="font-size:14px;">+Add New</span>
                                </a>
                            </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-4">
                        
<div class="row">
            @foreach($myautomobiles as $automobile)
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 brtop-30">
                <div class="myaccount-listing clearfix border-radius-3 inactive">
                   <span class="badge status font-roboto regular border-radius-3"></span>
                                    @if(isset($automobile->image))
                    <div class="col-lg-5 col-md-12 col-sm-5 col-xs-5 img-wrap hover-click"                                          style="background: url('{{asset('uploads/automobiles/'.$automobile->image)}}') no-repeat center; background-size: cover">
                    @else
                     <div class="col-lg-5 col-md-12 col-sm-5 col-xs-5 img-wrap hover-click"  style="background: url('https://assets.helloaddress.com/ui/build/images/property-no-image-small-rh.jpg') no-repeat center; background-size: cover">
                    @endif

                                         <a href="{{url('panel/edit-automobiles/'.$automobile->id)}}"></a>
                   </div>
                   <div class="col-lg-7 col-md-12 col-sm-7 col-xs-7">
                       <h2 class="font-roboto regular"><a href="https://www.helloaddress.com/nc/user/property/942062/basic-info">{{$automobile->name}}</a></h2>
                       <p class="font-roboto regular locationP"><span>Location </span>{{$automobile->street}},{{$automobile->area}},{{$automobile->province}} </p>
                       <p class="font-roboto regular">Automobile ID : P942062</p>
                       <p class="font-roboto regular">VIEWS : {{$automobile->count}}</p>
                   </div>
               </div>
               <div class="myaccount-listing-link clearfix">
                   <ul class="font-roboto regular">
                       <li class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <a href="https://www.helloaddress.com/nc/property/package/942062">
                            </a><a href="#"><span class="subscribe-ico"></span>Subscribe</a>
                          
                       </li>
                       <li class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                           <div class="dropdown">
                               <a href="#" class="dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <span class="more-ico"></span> More Actions
                          </a>
                          <ul class="dropdown-menu font-roboto regular" aria-labelledby="dropdownMenu1">
                              <li><a class="myAccount-edit" title="Edit" href="{{url('panel/edit-automobiles/'.$automobile->id)}}">Edit Automobile</a></li>

                              <!-- <li><a class="myAccount-attachment" title="Photos / Videos" href="https://www.helloaddress.com/nc/myaccount/media/P942062"> Manage photos/videos</a></li>

                              <li><a class="myAccount-edit" title="View Contacts" href="https://www.helloaddress.com/nc/property/contactViews/942062"> Contacts viewed</a></li>

                              <li><a class="myAccount-verify" href="javascript:void(0)" title="Verify" data-hafe-phone="942062"> Verify phone number</a></li> -->
                              <li><a class="myAccount-sold-out" title="Mark as Sold Out" href="javascript:void(0);" data-action-type="Sold Out" data-ha-manage-property="sold-out" data-href="http://127.0.0.1:8000/panel/property-sold-out2">Mark as Sold Out</a></li>                               
                              <li><a class="myAccount-delete" title="Delete" href="javascript:void(0);" data-ha-manage-property="remove" data-href="{{url('/panel/automobile-delete'.$automobile->id)}}"> Delete Automobile</a></li>
                          </ul>
                        </div>
                       </li>
                   </ul>
               </div>
            </div>
            @endforeach
    
</div>
          </div>
      </div>
       <div class="row tabcontent nexttab" id="event9">
        @php
         use App\Models\Property;
        @endphp
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <div class="table-responsive clearfix">
    <table class="table ">
      <thead class="font-nunito semi-bold text-uppercase">
        <tr>
          <th width="18%">Property ID</th>
          <th width="59%">Title</th>
          <th width="23%">Remove</th>
        </tr>
      </thead>
    
    </table>
    <div class="pagination-wrap whitePage">
      <nav></nav>
    </div>
  </div>
</div>
</div> 
       <div class="row tabcontent nexttab mt-4" id="event11">
        <div class="col-lg-8 col-md-8 col-sm-9 col-xs-12"> 
                                <h2 class="font-nunito semi-bold">Parking Slots
                                    <!-- <span>Last Login : September 22, 2023, 4:49 pm</span> -->
                                                                    </h2>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-3 col-xs-12 mb-2">
                              
                            <a href="{{url('panel/add-slots')}}" class="btn btn-warning font-roboto regular add-prop">
                                    <span></span><span class="" style="font-size:14px;">+Add New</span>
                                </a>
                            </div>
                          
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-4">
<div class="row">
   
</div>
</div>
</div>  
       <div class="row tabcontent nexttab mt-4" id="event12">
        <div class="col-lg-8 col-md-8 col-sm-9 col-xs-12"> 
                                <h2 class="font-nunito semi-bold">Ads</h2>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-3 col-xs-12 mb-2 ">
                                <a href="{{url('add_ad')}}" class="btn btn-warning font-roboto regular " type="button" >
                                    <span></span><span class="" style="font-size:14px;">+Add new add</span>
                                </a>
                            </div>
                             <div class="col-lg-4 col-md-4 col-sm-3 col-xs-12 mb-2">
                            <!--<a href="" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">-->
                            <!--        <span></span><span class="" style="font-size:14px;">Add New Ads</span>-->
                            <!--    </a>-->                                              

<!--                            <a class="btn btn-primary" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">-->
<!--  Add New Ads-->
<!--</a>-->


<div class="modal" id="adminproductsmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"style="background-color:#d3111a;">
        <h5 class="modal-title text-center" id="exampleModalLabel">New Ad</h5>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{url('panel/addtheads')}}" enctype="multipart/form-data" id="addAdForm">
          @csrf
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Page</label>
            <select name="page" class="form-control" id="productstore" required="">
              <option selected disabled>Select An Option</option>
              <option value="Home">Home Page</option>
              <option value="Properties List">Properties List Page</option>
              <option value="Automobile List">Automobile List Page</option>
              <option value="Property View">Property View Page</option>
              <option value="Automobile View">Automobile View Page</option>
            </select>
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Section</label>
            <select name="position" class="form-control" id="productstore" required="">
              <option selected disabled>Select An Option</option>
              <option value="top">Top</option>
              <option value="bottom">Bottom</option>
            </select>
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Url</label>
            <input type="text" class="form-control" name="url">
          </div>
          <div class="form-group">
            <label for="fileInput" class="col-form-label">Image</label>
            <input type="file" class="form-control" id="fileInput" name="image" accept="image/*" onchange="validateFileSize()" required/>
            <small id="imageSizeError" class="text-danger" style="display:none;">Image size should be less than 2MB.</small>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn text-light" style="background-color:#d3111a;" id="submitButton">Add Ad</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--off canvas end-->
                            </div>
        <!--@if ($message = Session::get('success'))  -->
        <!--<div class="alert alert-success alert-block">  -->
        <!--    <button type="button" class="close" data-dismiss="alert"></button>   -->
        <!--        <strong>{{ $message }}</strong>  -->
        <!--</div>  -->
        <!--@endif -->
        <!--  @if ($message = Session::get('error'))  -->
        <!--<div class="alert alert-success alert-block">  -->
        <!--    <button type="button" class="close" data-dismiss="alert"></button>   -->
        <!--        <strong>{{ $message }}</strong>  -->
        <!--</div>  -->
        <!--@endif-->
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-4">
<div class="row">
    @foreach($ads as $ad)
    <!--j2-->
    @if($ad->status==1)
                         @php
                         $status="active";
                         @endphp
                 @else
                     @php
                     $status="inactive";
                     @endphp
                 @endif
                
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 brtop-30 mt-4"  style="">
                <div class="myaccount-listing clearfix border-radius-3 {{$status}}">
                   <span class="badge status font-roboto regular border-radius-3"></span>
                                                        <div class="col-lg-5 col-md-12 col-sm-5 col-xs-5 img-wrap hover-click" style="background: url('{{asset('uploads/ads/'.$ad->image)}}') no-repeat center; background-size: cover">
                    
                                         <a href="http://127.0.0.1:8000/panel/edit-automobiles1"></a>
                   </div>
                   <div class="col-lg-7 col-md-12 col-sm-7 col-xs-7">
                       <h2 class="font-roboto ">Price : {{$ad->price}}</h2>
                       <h2 class="font-roboto ">Duration :{{$ad->Duration}}</h2>
                       <h2 class="font-roboto ">Purchased date :{{$ad->created_at}}</h2>
                       <h2 class="font-roboto ">Redirect Url :{{$ad->url}}</p>
              
                   </div>
               </div>
               <div class="myaccount-listing-link clearfix">
                   <ul class="font-roboto regular">
                       <li class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <a href="https://www.helloaddress.com/nc/property/package/942062"></a>
                          <a href="{{url('pay_ad'.$ad->id)}}"><span class="subscribe-ico"></span>Subscribe</a>
<!--k1-->
                          
                       </li>
                       <li class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                           <div class="dropdown">
                               <a href="#" class="dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                            <span class="more-ico"></span> More Actions
                          </a>
                          <ul class="dropdown-menu font-roboto regular" aria-labelledby="dropdownMenu1">
                           <li> <button id="openModalBtn">Edit</button></li>

<div id="myModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
          <h5 class="modal-title" id="exampleModalLabel">Edit Ad</h5>
        <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
        <!--  <span aria-hidden="true">&times;</span>-->
        <!--</button>-->
      <div class="modal-body">
        <form action="{{url('panel/editAds/'.$ad->id)}}" method="post" enctype="multipart/form-data" >
            @csrf
            <input type="hidden" id="appendtheid" name="id" value="{{$ad->id}}">
     
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Page</label>
            <select  name="page" class="form-control" id="appendpage"  required="">
             <option selected disabled>Select An Option</option>   
             <option value="Home">Home Page</option>
             <option value="Properties List">Properties List Page</option>
             <option value="Automobile List">Automobile List Page</option>
             <option value="Property View">Property View Page</option>
             <option value="Automobile View">Automobile View Page</option>
             <option value="Services">Services Page</option>
             <option value="About">About Us Page</option>
             <option value="Contact">Conatact us Page</option>            
            </select>          
          </div>
       
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Section</label>            
            <select  name="display_section" class="form-control" id="appendsection"  required="">
             <option selected disabled>Select An Option</option>                   
             <option value="Top">Top</option>
             <option value="Middle">Middle</option>
             <option value="Bottom">Bottom</option>
            </select>             
          </div>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Url</label>            
            <input type="text" class="form-control" id="appendurl" name="url">            
          </div>          
           <div class="form-group">
            <label for="recipient-name" class="col-form-label">Image</label>
            <input type="file"  class="form-control" id="ad_image" name="image"/>
          </div>
           <div class="form-group">
            <label for="recipient-name" class="col-form-label">Price</label>
            <input type="text"  class="form-control" id="price" name="price" value="{{$ad->price}}" readonly/>
          </div>
         <div class="modal-footer">
        <!--<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
        </form>
      </div>
     
  </div>
</div>
                            <!--<li>-->
                            <!--     <a href="" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop"> Edit Ad </a>-->
                            <!--</li>-->
                           
                         <div >
<!--<div class="modal" id="adminproductseditmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">-->
<!--  <div class="modal-dialog" role="document">-->
<!--    <div class="modal-content">-->
<!--      <div class="modal-header">-->
<!--        <h5 class="modal-title" id="exampleModalLabel">Edit Ad</h5>-->
<!--        <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
<!--          <span aria-hidden="true">&times;</span>-->
<!--        </button>-->
<!--      </div>-->
<!--      <div class="modal-body">-->
<!--        <form action="{{url('admin/editads')}}" method="post" enctype="multipart/form-data" >-->
<!--            @csrf-->
<!--            <input type="hidden" id="appendtheid" name="id">-->
<!--          <div class="form-group">-->
<!--            <label for="recipient-name" class="col-form-label">Page</label>-->
<!--            <select  name="page" class="form-control" id="appendpage"  required="">-->
<!--             <option selected disabled>Select An Option</option>   -->
<!--             <option value="Home">Home Page</option>-->
<!--             <option value="Properties List">Properties List Page</option>-->
<!--             <option value="Automobile List">Automobile List Page</option>-->
<!--             <option value="Property View">Property View Page</option>-->
<!--             <option value="Automobile View">Automobile View Page</option>-->
<!--             <option value="Services">Services Page</option>-->
<!--             <option value="About">About Us Page</option>-->
<!--             <option value="Contact">Conatact us Page</option>            -->
<!--            </select>          -->
<!--          </div>-->
<!--          <div class="form-group">-->
<!--            <label for="recipient-name" class="col-form-label">Section</label>            -->
<!--            <select  name="display_section" class="form-control" id="appendsection"  required="">-->
<!--             <option selected disabled>Select An Option</option>                   -->
<!--             <option value="Top">Top</option>-->
<!--             <option value="Middle">Middle</option>-->
<!--             <option value="Bottom">Bottom</option>-->
<!--            </select>             -->
<!--          </div>-->
<!--          <div class="form-group">-->
<!--            <label for="recipient-name" class="col-form-label">Url</label>            -->
<!--            <input type="text" class="form-control" id="appendurl" name="url">            -->
<!--          </div>          -->
<!--           <div class="form-group">-->
<!--            <label for="recipient-name" class="col-form-label">Image</label>-->
<!--            <input type="file"  class="form-control" id="ad_image" name="image"/>-->
<!--          </div>-->
<!--         <div class="modal-footer">-->
<!--        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
<!--        <button type="submit" class="btn btn-primary">Update</button>-->
<!--      </div>-->
<!--        </form>-->
<!--      </div>-->
     
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
  <!--<div class="modal-dialog" role="document">-->
  <!--  <div class="modal-content">-->
  
    <!--<form method="POST" action="{{url('panel/addtheads')}}" class="modal " id="editAd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" enctype="multipart/form-data">-->
    <!--        @csrf      -->
    <!--  <div class="modal-body  bg-info">-->

    <!--        <label>Image</label>-->
    <!--        <input type="file" class="form-control" id="fileInput" name="image" accept="image/*" onchange="validateFileSize()" required>-->
    <!--        <p id="fileSizeError" style="color: red;"></p>-->
            <!--<label>Url</label>-->
            <!--<input type="text" class="form-control" name="url">-->
            <!--<lable for="position">Choose Position</lable>-->
            <!--<select name="position">-->
            <!--    <option value="top">Top</option>-->
            <!--    <option value="bottom">Bottom</option>-->
            <!--</select>-->
    <!--        <lable for="page">Where To Display The Ad</lable>-->
    <!--        <select name="page">-->
    <!--            <option value="home">Home Page</option>-->
    <!--            <option value="all-properties">All Properties Page</option>-->
    <!--            <option value="automobiles">Automobiles page</option>-->
    <!--        </select>-->

        
    <!--  </div>-->
    <!--  <div class="modal-footer  bg-info">-->
    <!--    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
    <!--    <button type="submit" class="btn btn-primary" href="">ADD NEW AD</button>-->
    <!--  </div>-->
    <!-- </form>-->
     
  <!--  </div>-->
  <!--</div>-->
</div>       
                             
                                                             
                              <!--<li><a class="myAccount-delete" title="Delete" href="javascript:void(0);" data-ha-manage-property="remove" data-href="{{url('panel/delete-ad/'.$ad->id)}}"> Delete Ad</a></li>-->
                            <li> 
                            <form id="deleteForm" action="{{ route('delete.ad', ['id' => $ad->id]) }}" method="POST" >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="myAccount-delete border border-0 py-3 bg-white text-start bg-warning-hover"  style="width: 100%">Delete Ad</button>
                            </form>
                            </li>

                          </ul>
                        </div>
                       </li>
                   </ul>
               </div>
            </div>
            @endforeach
</div>
</div>
</div>                  
  <div class="row tabcontent nexttab mt-4" id="event2">
                            <div class="col-lg-8 col-md-8 col-sm-9 col-xs-12"> 
                                <h2 class="font-nunito semi-bold"> Properties
                                    <!-- <span>Last Login : September 22, 2023, 4:49 pm</span> -->
                                </h2>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-3 col-xs-12 mb-2">
                                <a href="{{url('basic')}}" class="btn btn-warning font-roboto regular add-prop">
                                    <span></span><span class="" style="font-size:14px;">+Add Property</span>
                                </a><br><br>
                                 &nbsp;<a href="{{url('needed')}}" class="btn btn-warning font-roboto regular add-prop">
                                    <span></span><span class="" style="font-size:14px;">+Add Needed  </span>
                                </a>
                            </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-4">                  
      <div class="row brbottom-30">
         @foreach($myproperties as $property)
             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 brtop-30">
                 
                 @if($property->status==1)
                         @php
                         $status="active";
                         @endphp
                 @else
                     @php
                     $status="inactive";
                     @endphp
                 @endif
                
                        
                <div class="myaccount-listing clearfix border-radius-3 {{$status}}">
                   <span class="badge status font-roboto regular border-radius-3"></span>
                   @if(isset($property->main_image))
                   
                    <div class="col-lg-5 col-md-12 col-sm-5 col-xs-5 img-wrap" 
                    style="background: url('{{asset('uploads/properties/'.$property->main_image)}}')
                     no-repeat center; background-size: cover">
                    @else
                     
                     <div class="col-lg-5 col-md-12 col-sm-5 col-xs-5 img-wrap"  style="background: url('https://assets.helloaddress.com/ui/build/images/property-no-image-small-rh.jpg') no-repeat center; background-size: cover">
                    @endif
                     <a href="{{url('property'.$property->id)}}"></a>
                   </div>
                   <div class="col-lg-7 col-md-12 col-sm-7 col-xs-7">
                    {{--logo on payment added  j1--}}
                    <section class="row">
                      
                      <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                       <h2 class="font-roboto  text-danger">
                        <a href="{{url('property'.$property->id)}}">
                            <?php 
                            if($property->main_cat==1)
                            {
                              $main_cat_label=" -  Rent";
                            }
                            if($property->main_cat==2)
                            {
                              $main_cat_label=" - Sharing ";
                            }
                            if($property->main_cat==3)
                            {
                              $main_cat_label=" -  Rent";
                            }
                            if($property->main_cat==4||$property->main_cat==7)
                            {
                                if($property->for_let_sale=="1"||$property->for_let_sale=="4")
                                {
                                  $main_cat_label=" Parking - Rent";
                                }
                                if($property->for_let_sale=="5"||$property->for_let_sale=="2")
                                {
                                  $main_cat_label=" Parking - Sale";
                                }
                                if($property->for_let_sale=="3")
                                {
                                  $main_cat_label=" Parking - Rent/Sale";
                                }
                            }
                            if($property->main_cat==5)
                            {
                              $main_cat_label=" -  Sale";
                            }
                            if($property->main_cat==6)
                            {
                              $main_cat_label=" -  Sale";
                            }
                            if($property->main_cat==8)
                            {
                              $main_cat_label=" -  Holiday Homes";
                            }
                            if($property->main_cat==9)
                            {
                              $main_cat_label=" -  Needed";
                            }
                            if($property->main_cat==10)
                            {
                              $main_cat_label=" -Sharing  Needed";
                            }
                            if($property->main_cat==11)
                            {
                              $main_cat_label=" -  Needed";
                            }
                            if($property->main_cat==12)
                            {
                              $main_cat_label=" Parking -  Needed";
                            }
                            ?>
                          
                         <p style="color:red"> {{$property->property_type}}</p></a>
                       </h2>
                      </div>
                       @if($property->status==3)
                       <a href="{{url('propertysubscribe/'.$property->id)}}">
                     <button type="button" class="btn btn-danger btn-sm text-white subscripe"><b><i class="fa fa-ban" aria-hidden="true"></i>&nbsp;SoldOut<b></button> 
                  </a>
                       @elseif(Auth::user()->role!="agent")
                        @endif
                       <?php if($property->payment_status==0){?>
                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                      
                    <a href="{{url('pay_now'.$property->id)}}">
                     <button type="button" class="btn btn-info btn-sm text-white subscripe mt-4"><b>Pay Now <b></button> 
                  </a>
                    </div>
                    <?php } ?>
                   
                    <?php
                    if($property->payment_status==1){?>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                      
                    <a href="{{asset('uploads/PDF/'.$property->invoice)}}" target="_blank">
                     <button type="button" class="btn btn-success btn-sm text-white subscripe mt-4"><b><i class="fa fa-download" aria-hidden="true"></i>&nbsp;Down Load Invoice<b></button> 
                  </a>
                    </div>
                    
                    <?php } ?>
                    </section>
                       <p class="font-roboto regular locatio"><span>Location </span>{{$property->street}}<br> {{$property->city}} <br>{{$property->town}}
                       <br>{{$property->county}}<br>{{$property->eir_code}}</p>
                       
                       <p class="font-roboto regular text-warning">VIEWS : {{$property->view_count}}</p>
                   </div>
               </div>
               <div class="myaccount-listing-link clearfix">
                   <ul class="font-roboto regular d-flex justify-content-between container ">
                      <li style="border-right:0;">
                                <a class="myAccount-edit" title="Edit" 
                                href="{{url('location')}}?id=2&edit_id={{$property->id}}" style="text-decoration:none;color:blue;">
                                  Edit property
                                </a>
                              </li>
                                               <li style="border-right:0;">
                                                   <form method="post" action="{{url('/panel/property-delete'.$property->id)}}">
                                                       @csrf
                                                       @method('DELETE')
                                                       <button type="submit" class="myAccount-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this item?');" style="text-decoration:none;border:0;background-color:transparent;color:blue;" > Delete property</button>
                                                   </form>
                                
                                </li>                      
                                       <li>
                                                                <form method="get" action="{{url('/panel/property-sold-out'.$property->id)}}">
                                                                    @csrf
                                                                    <button  type="submit" style="border:0;background-color:transparent;color:blue;">{{$property->status=='soldout'?'Mark as Active':'Mark as Sold Out'}}{{$property->id}}</button>
                                                                </form>
                                                                
                                                              </li>
                       <!--<li class="col-lg-6 col-md-6 col-sm-6 col-xs-6">-->
                       <!--    <div class="dropdown">-->
                       <!--        <a href="#" class="dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">-->
                       <!--     <span class="more-ico"></span> More Actions-->
                       <!--   </a>-->
                          <!--<ul class="dropdown-menu font-roboto regular" aria-labelledby="dropdownMenu1">-->
                          <!--    <li>-->
                          <!--      <a class="myAccount-edit" title="Edit" href="{{url('panel/edit-properties/'.$property->id)}}">-->
                          <!--        Edit property-->
                          <!--      </a>-->
                          <!--    </li>-->

                               <!--<li><a class="myAccount-attachment" title="Photos / Videos" href="https://www.helloaddress.com/nc/myaccount/media/P942062"> Manage photos/videos</a></li>-->

                       <!--<li><a class="myAccount-edit" title="View Contacts" href="https://www.helloaddress.com/nc/property/contactViews/942062"> Contacts viewed</a></li>-->

                       <!--<li><a class="myAccount-verify" href="javascript:void(0)" title="Verify" data-hafe-phone="942062"> Verify phone number</a></li> -->
                       
                                
                              <!--<li><a class="myAccount-delete" title="Delete" href="javascript:void(0);" data-ha-manage-property="remove" data-href="{{url('/panel/property-delete'.$property->id)}}"> Delete property</a></li>-->
                       <!--   </ul>-->
                       <!-- </div>-->
                       <!--</li>-->
                   </ul>
               </div>
            </div>
 @endforeach
          
             </div>
              </div>
          </div>
      </div>
  
      </div>      
           </div>
        </div>
    </div>
</section>


<!-- Modal -->

<!--<div  tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">-->
<!--  <div class=" modal-dialog-centered modal-dialog-scrollable " role="document" >-->
<!--    <div class="modal-content" >-->
  
<!--    <form method="POST" action="{{url('panel/addtheads')}}" class="modal " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" enctype="multipart/form-data" style="justify-content:center;margin:auto;align-items:center;">-->
<!--            @csrf      -->
<!--      <div class="modal-body  container"style="background-color:#d3111a;" >-->
<!--<div class="container-fluid">-->
<!--            <label>Image</label>-->
<!--            <input type="file" class="form-control" id="fileInput" name="image" accept="image/*" onchange="validateFileSize()" required>-->
<!--            <p id="fileSizeError" style="color: red;"></p>-->
<!--            <label>Url</label>-->
<!--            <input type="text" class="form-control" name="url">-->
<!--            <lable for="position">Choose Position</lable>-->
<!--            <select name="position">-->
<!--                <option value="top">Top</option>-->
<!--                <option value="bottom">Bottom</option>-->
<!--            </select>-->
<!--            <lable for="page">Where To Display The Ad</lable>-->
<!--            <select name="page">-->
<!--                <option value="home">Home Page</option>-->
<!--                <option value="all-properties">All Properties Page</option>-->
<!--                <option value="automobiles">Automobiles page</option>-->
<!--            </select>-->

<!--        <div class="modal-footer  " style="background-color:#d3111a;">-->
<!--        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
<!--        <button type="submit" class="btn btn-primary" href="">ADD NEW AD</button>-->
<!--      </div>-->
<!--      </div>-->
      
<!--     </form>-->
<!--     </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
<!-- Modal -->

<!--<div class="modal fade in" id="adadsmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="false">-->
<!--    <div class="modal-dialog" style="padding-top: 10%;">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>-->
<!--                <div class="modal-title font-nunito regular">Confirm removing property</div>-->
<!--            </div>-->
<!--            <div class="modal-body font-roboto regular"><p>This action will remove the property permanently. <br> Are you sure you want to continue ?</p>-->
<!--            <div class="clearfix brtop-20"></div>-->
<!--            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>-->
<!--            <button type="button" class="btn yellow-btn confirmOk">Ok</button>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->









 <script>
  function validateFileSize() {
    var fileInput = document.getElementById('fileInput');
    var fileSize = fileInput.files[0].size; // in bytes
    var maxSize = 2 * 1024 * 1024; // 2MB

    if (fileSize > maxSize) {
      document.getElementById('imageSizeError').style.display = 'block';
      document.getElementById('submitButton').disabled = true;
    } else {
      document.getElementById('imageSizeError').style.display = 'none';
      document.getElementById('submitButton').disabled = false;
    }
  }
</script>
 @endsection               
           