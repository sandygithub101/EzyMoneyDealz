@extends('expert.expert-master')
@extends('expert.expert-navbar')
@extends('expert.expert-footer')
@section('title','User Login')
@section('content')
@if($message = Session::get('success'))
<div class="alert alert-info">
    {{$message}}
</div>
@endif

    <div class="container mt-5 mb-5">

        <div class="row">
            <div class="col-12">
                <h4 class="card-title mt-4 mb-4 text-center">Registration Of Service Provider Expert</h4>
            </div>
            <div class="col-md-10 offset-md-1">

                <div class="card">
                    <div class="card-body">

                        <form class="row" action="{{ route('spExpert-insert') }}" method="POST" data-parsley-validate="" id="serviceProvider" enctype="multipart/form-data">

                            @csrf
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="fname" name="fname" aria-describedby="nameHelp" minlength="2" data-parsley-pattern="[a-zA-Z]+$" value="@if(isset($users['name'])){{ $users['name'] }}@endif" required>
                                    @if ($errors->has('fname'))

                                        <span class="text-danger">{{ $errors->first('fname') }}</span>

                                    @endif
                                </div>
                            </div>    
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="lname" name="lname" aria-describedby="nameHelp" minlength="2" data-parsley-pattern="[a-zA-Z]+$" value="@if(isset($users['name'])){{ $users['name'] }}@endif" required>
                                    @if ($errors->has('lname'))

                                        <span class="text-danger">{{ $errors->first('name') }}</span>

                                    @endif
                                </div>
                            </div>    
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp"  value="@if(isset($users['email'])){{ $users['email'] }}@endif" data-parsley-type="email" required autofocus>

                                    @if ($errors->has('email'))

                                        <span class="text-danger">{{ $errors->first('email') }}</span>

                                    @endif

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone_number" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" aria-describedby="phone" data-parsley-pattern="^(\+91[\-\s]?)?[0]?(91)?[6789]\d{9}$" data-parsley-type="number"  value="@if(isset($users['phone_number'])){{ $users['phone_number'] }}@endif" required>

                                    @if ($errors->has('phone_number'))

                                        <span class="text-danger">{{ $errors->first('phone_number') }}</span>

                                    @endif

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="business_name" class="form-label">Company Name</label>
                                    <input type="text" class="form-control" id="business_name" name="business_name" data-parsley-pattern="^[a-zA-Z\s\.\$\&]+$" aria-describedby="business_name"  value="@if(isset($users['business_name'])){{ $users['business_name'] }}@endif" required>

                                    @if ($errors->has('business_name'))

                                        <span class="text-danger">{{ $errors->first('business_name') }}</span>

                                    @endif

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="business_email" class="form-label">Business Email</label>
                                    <input type="email" class="form-control" name="business_email" id="business_email" aria-describedby="business_email" data-parsley-type="email" value="@if(isset($users['business_email'])){{ $users['business_email'] }}@endif" required>

                                    @if ($errors->has('min_payment'))

                                        <span class="text-danger">{{ $errors->first('min_payment') }}</span>

                                    @endif


                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="business_email" class="form-label">Business Phone Number</label>
                                    <input type="tel" class="form-control" name="business_phone_number" id="business_phone_number" data-parsley-pattern="^(\+91[\-\s]?)?[0]?(91)?[6789]\d{9}$" data-parsley-type="number" aria-describedby="business_email"  value="@if(isset($users['business_phone_number'])){{ $users['business_phone_number'] }}@endif" name="business_phone_number" required>

                                    @if ($errors->has('business_phone_number'))

                                        <span class="text-danger">{{ $errors->first('business_phone_number') }}</span>

                                    @endif



                                </div>
                            </div>

                          

                           
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="full_address" class="form-label">Full Address</label>
                                    <textarea type="text" id="full_address" class="form-control" name="full_address" value="@if(isset($users['full_address'])){{ $users['full_address'] }}@endif" required></textarea>

                                    @if ($errors->has('full_address'))

                                        <span class="text-danger">{{ $errors->first('full_address') }}</span>

                                    @endif

                                </div>
                            </div> 
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    <select name="country" class="form-control flexCheckCountry" id="flexCheckCountry" required>
                                       
                                    </select>
                                   

                                    @if ($errors->has('country'))

                                        <span class="text-danger">{{ $errors->first('country') }}</span>

                                    @endif

                                </div>
                            </div> 
                        
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="state" class="form-label">State</label>
                                    <div class="d-flex align-items-center">
                                    <select name="state" class="form-select flexCheckState" id="flexCheckState"  required>
                                       
                                       
                                    </select>
                                  
                                    </div>
                                    @if ($errors->has('state'))

                                        <span class="text-danger">{{ $errors->first('state') }}</span>

                                    @endif

                                </div>
                            </div> 
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="city" class="form-label">City</label>
                                    <div class="d-flex align-items-center">
                                    <select class="form-select flexCheckCity" id="flexCheckCity" name="city" required>
                                       
                                    </select>
                                  
                                    </div>
                                    @if ($errors->has('city'))

                                        <span class="text-danger">{{ $errors->first('city') }}</span>

                                    @endif

                                </div>
                            </div> 
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="servicable_pincode" class="form-label">Serviceable PinCode</label>
                                    <input type="text" id="servicable_pincode" class="form-control" name="servicable_pincode"  data-parsley-type="number" data-parsley-pattern="^[1-9]{1}[0-9]{5}$" value="@if(isset($users['servicable_pincode'])){{ $users['servicable_pincode'] }}@endif" name="servicable_pincode" required>
                                    @if ($errors->has('servicable_pincode'))
                                        <span class="text-danger">{{ $errors->first('servicable_pincode') }}</span>
                                    @endif

                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="" class="form-label"></label>
                                    <input type="hidden" id="referral_code" class="form-control" name="referral_code" readonly required>
                                    @if ($errors->has('referral_code'))
                                        <span class="text-danger">{{ $errors->first('referral_code') }}</span>
                                    @endif

                                </div>
                            </div> -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sp_type" class="form-label">Service Type</label>
                                        <div class="d-flex align-items-center">
                                             <select class="form-select flexCheckServiceType" aria-label="Default select example" name="service_type" id="flexCheckServiceType" required>
                                    <!-- <option value="none" selected disabled hidden>Select an Option</option>
                                        <option value="legal" @if(isset($users) && !empty($users->sp_type)){{$users->sp_type == 'legal' ? 'selected' : '' }}@endif >Legal</option>
                                            <option value="taxation & accountance"@if(isset ($users) && !empty($users->sp_type)){{$users->sp_type =='taxation & accountance' ? 'selected' : '' }}@endif>taxation & Accountance</option>
                                            <option value="management or other"@if(isset ($users) && !empty($users->sp_type)){{$users->sp_type =='management or other' ? 'selected' : '' }}@endif>Management Or other</option> -->

                                            @if ($errors->has('sp_type'))

                                                <span class="text-danger">{{ $errors->first('sp_type') }}</span>

                                            @endif
                                             </select>
                                </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="support_doc" class="form-label">Support Documents(Based on Service Type )</label>
                                    <input type="file" class="form-control" id="support_doc" name="support_doc[]" required aria-describedby="support_doc" multiple>
                                    @if ($errors->has('support_doc'))
                                        <span class="text-danger">{{ $errors->first('support_doc') }}</span>
                                    @endif
                                </div>
                            </div>
                            <!-- <div class="col-md-12 mb-2">
                             <img id="preview-image-before-upload" src="https://www.riobeauty.co.uk/images/product_image_not_found.gif"
                                     alt="preview image" style="max-height: 250px;">
                                     </div> -->
                            <div class="col-md-6">
                                <div class="mb-3"> 
                                    <label for="service_different" class="form-label">Offered Services</label> 
                                    <div class="d-flex align-items-center">
                                        <select  name="offered_services[]" aria-label="Default select example" id="flexCheckDefault4" class="form-control js-example-basic-multiple" required multiple="multiple">
                                         
                                           
                                        </select>
                                        <!-- <div class="form-check me-2">
                                            <input class="form-check-input" name="service_different[]" type="checkbox" value="1" id="flexCheckDefault4">
                                            <label class="form-check-label" for="flexCheckDefault4">
                                                list
                                            </label>
                                        </div>
                                        <div class="form-check me-2">
                                            <input class="form-check-input" name="service_different[]" type="checkbox" value="2" id="flexCheckDefault5">
                                            <label class="form-check-label" for="flexCheckDefault5">
                                                list
                                            </label>
                                        </div>
                                        <div class="form-check me-2">
                                            <input class="form-check-input" name="service_different[]" type="checkbox" value="3" id="flexCheckDefault6">
                                            <label class="form-check-label" for="flexCheckDefault6">
                                                list
                                            </label>
                                        </div> -->
                                    </div>
                                    @if ($errors->has('service_different'))

                                    <span class="text-danger">{{ $errors->first('service_different') }}</span>

                                    @endif
                                </div>
                            </div>  
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="referal_services" class="form-label">Referral Services</label> 
                                    <div class="d-flex align-items-center">
                                        <select name="referal_services[]" aria-label="Default select example" id="flexCheckDefault5" class="form-control js-example-basic-multiple" required multiple="multiple">
                                            <option value="none" selected disabled>Please Select Referral Services</option>
                                            @foreach ($service as $services)

                                            <option value="{{ $services->id }}">{{ $services->name }}</option>
                                            @endforeach
                                           
                                        </select>
                                    </div>


                                    @if ($errors->has('referal_services'))

                                        <span class="text-danger">{{ $errors->first('referal_services') }}</span>

                                    @endif

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="" class="form-label"></label>
                                    <input type="hidden" id="referral_code" class="form-control" name="referral_code" readonly required>
                                    @if ($errors->has('referral_code'))
                                        <span class="text-danger">{{ $errors->first('referral_code') }}</span>
                                    @endif

                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-center align-items-center border-bottom">

                                <button style="width: 18%;" type="submit" class="btn btn-primary"> Submit </button>

                            </div>
                            <div class="text-center">
                            <strong style="color:black">Already Signed Up ? <span><a href="{{ url('expert/login') }}" class="signin">Sign In</a></span></strong>
                        </div>
                        </form>



                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection

@section('spExpert-js')

<script type="text/javascript">
    $(document).ready(()=>{
        $('.js-example-basic-multiple').select2();
    })
    $('#serviceProvider').parsley();

    $.ajaxSetup({

headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

}

});
$(document).ready(function () {  
    // getStateSelect();
    getCountrySelect();
    getService();
    getServiceTypeSelect();


    });

    $(document).on('change','#flexCheckCountry',function() {
    var country_id= $('#flexCheckCountry option:selected').val();

    getStateSelect(country_id);
});


$(document).on('change','#flexCheckState',function() {
    var state_id= $('#flexCheckState option:selected').val();
    // var state_id = $(this).val();
    getCitySelect(state_id);
});

function getCountrySelect(){
    $.ajax({
        url: "{{URL::to('/expert/listOfcountry')}}",
        type: "POST",
        success:function(deme){
     
           var select='<option value="">Please Select an Option of Country</option>';
            for(i=0;i<deme.length;i++){
            
                select+='<option value="' + deme[i].id + '">' + deme[i].name + '</option>';  
            }
  
                 $('.flexCheckCountry').html(select);
        }
    });
    }

    function getStateSelect(id){
    $.ajax({
        url: "{{URL::to('/expert/listOfstate')}}",
        type: "POST",
        data: { 'country' : id },
        success:function(result){
    // alert(country);
           var select1='<option value="">Please Select an Option of State</option>';
            for(i=0;i<result.length;i++){
            
                select1+='<option value="' + result[i].id + '">' + result[i].name + '</option>';  
            }
  
                 $('.flexCheckState').html(select1);
        }
    });
    }
    function getCitySelect(id){
    $.ajax({
        url: "{{URL::to('/expert/listOfcity')}}",
        type: "POST",
        data: { 'state' : id },
        success:function(deme1){
     
           var select2='<option value="">Please Select an Option of City</option>';
            for(i=0;i<deme1.length;i++){
            
                select2+='<option value="' + deme1[i].id + '">' + deme1[i].name + '</option>';  
            }
  
                 $('.flexCheckCity').html(select2);
        }
    });
    }
    function getService(){
    $.ajax({
        url: "{{URL::to('/expert/service-select')}}",
        type: 'POST',
   
        success:function(demo){
            console.log(demo);
           var select= '<option value="">Please Select Service</option>';
            for(i=0;i<demo.length;i++){
                select+='<option value="' + demo[i].id + '">' + demo[i].name + '</option>';  
            }
                 $('#flexCheckDefault4').html(select);
        }
    });
    }
    function getServiceTypeSelect(){
   $.ajax({
       url: "{{URL::to('expert/get-serviceType')}}",
       type: "POST",
       success:function(demo){
    
          var select1='<option value="">Select Service Type</option>';
           for(i=0;i<demo.length;i++){
           
               select1+='<option value="' + demo[i].id + '">' + demo[i].name + '</option>';  
           }
 
                $('.flexCheckServiceType').html(select1);
       }
   });
   }
   
    
    $(document).ready(function(){
        GetExpertId();
    });
    function GetExpertId(){
        var text ="";
        var possible ="0123456789";
        for(var i=0;i<7;i++){
            text+=possible.charAt(Math.floor(Math.random()* possible.length));
        }
        $('#referral_code').val(`EZYEX-${text}`);
    }
</script>

@endsection