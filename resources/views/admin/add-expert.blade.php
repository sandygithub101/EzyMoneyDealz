@extends('admin.admin-master')
@section('title','Admin | Dashboard')
@extends('admin.admin-navbar')
@extends('admin.admin-sidebar')
@extends('admin.admin-footer')
@section('content')
@if($message = Session::get('success'))
<div class="alert alert-info">
    {{$message}}
</div>
@endif

<div class="container mt-5 mb-5">

    <div class="row">
   
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="fname" name="fname" aria-describedby="nameHelp"  value="" required>

            </div>
        </div> 
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lname" name="lname" aria-describedby="nameHelp"  value="" required>

            </div>
        </div> 
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp"  value="" required autofocus>


            </div>
        </div> 

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="phone_number" class="form-label">Phone Number</label>
                <input type="tel" class="form-control" id="phone_number" name="phone_number" aria-describedby="phone_number"  value="" required>


            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="business_name" class="form-label">Business Name</label>
                <input type="text" class="form-control" id="business_name" name="business_name" aria-describedby="business_name"  value="" required>


            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="business_email" class="form-label">Business Email</label>
                <input type="email" class="form-control" name="business_email" id="business_email" aria-describedby="business_email"  value="" required>


            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="business_email" class="form-label">Business Phone Number</label>
                <input type="tel" class="form-control" name="business_phone_number" id="business_phone_number" aria-describedby="business_email"  value="" name="business_phone_number" required>


            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="support_doc" class="form-label">Support Documents</label>
                <input type="file" class="form-control" id="support_doc" name="support_doc" aria-describedby="support_doc">

            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="servicable_pincode" class="form-label">Serviceable PinCode</label>
                <input type="text" id="servicable_pincode" class="form-control" name="servicable_pincode" value="" name="servicable_pincode" required>

            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="full_address" class="form-label">Full Address</label>
                <textarea type="text" id="full_address" class="form-control" name="full_address" value="" required></textarea>

            </div>
        </div> 
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="country" class="form-label">Country</label>
                <select id="flexCheckCountry" class="form-control flexCheckCountry" name="country" value="" name="country" required>
        
                </select>

            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="state" class="form-label">State</label>
                <select id="flexCheckState" class="form-control flexCheckState" name="state" value="" name="state" required>
             
                </select>

            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="city" class="form-label">City</label>
                <select  id="flexCheckDefault7" class="form-control flexCheckDefault7" name="state" value="" name="state" required>
             
            </select>

            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="sp_type" class="form-label">Service Provider Type</label>
                <select class="form-select flexCheckServiceType" aria-label="Default select example" name="sp_type" id="flexCheckServiceType">
                    

                </select>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="service_different" class="form-label">Offered Services</label> 
                <div class="d-flex align-items-center"> 
                        <select class="form-control flexCheckDefault1" name="service_different[]" id="flexCheckDefault1"> 
                       
                        </select>
                </div>

            </div>
        </div> 
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="referal_services" class="form-label">Referral Services</label> 
                <div class="d-flex align-items-center">
                    <select class="form-control flexCheckDefault2" name="service_different[]" id="flexCheckDefault2">
                    <option value="">Please Select Referral Services</option>
                    </select>

            </div>
        </div>
        <div class="col-md-12 d-flex justify-content-center align-items-center">

            <button style="width: 18%;" type="submit" class="btn btn-primary" id="Submit"> Submit </button>

        </div>

    </div>

</div>
@endsection

@section('admin-table-js')

<script>

    $(document).ready(function() {

     $.ajaxSetup({
        headers:
        { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

 } );


    $(document).on('click','#Submit',function(){
        var fd = new FormData();

        fd.append('type','admin');
        fd.append('fname',$('#fname').val());
        fd.append('lname',$('#lname').val());
        fd.append('email',$('#email').val());
        fd.append('full_address',$('#full_address').val());
        fd.append('phone_number',$('#phone_number').val());
        fd.append('business_name',$('#business_name').val());
        fd.append('business_email',$('#business_email').val());
        fd.append('sp_type',$('#sp_type option:selected').val());
        fd.append('servicable_pincode',$('#servicable_pincode').val());
        fd.append('business_phone_number',$('#business_phone_number').val());  

        var service_different = $("input[name='service_different[]']").map(function(){return $(this).val();}).get();
        fd.append('service_different',service_different);  

        var referal_services = $("input[name='referal_services[]']").map(function(){return $(this).val();}).get();
        fd.append('referal_services',referal_services);  

        var files = $('#support_doc')[0].files;
        fd.append('support_doc',files[0]);

        $.ajax({
            url:"{{URL::to('admin/ajax/spExpert-insert')}}",
            type:"POST",
            data:fd,
            processData: false,
            contentType: false,
            success:function(result){
                if(result==200){

                    Swal.fire({
                      position: 'center',
                      icon: 'success',
                      title: 'Expert add successfully ',
                      showConfirmButton: false,
                      timer: 1500
                  })

                }else{

                    Swal.fire({
                      position: 'center',
                      icon: 'error',
                      title: 'error',
                      showConfirmButton: false,
                      timer: 1500
                  })
                }
            }
        });

    }); 

//  CKEDITOR.replace( 'long_short');
//  CKEDITOR.replace( 'description');

//  CKEDITOR.config.autoParagraph = false;
//  $(function() {
//     $('#long_short').ckeditor({
//         toolbar: 'Full',
//         enterMode : CKEDITOR.ENTER_BR,
//         shiftEnterMode: CKEDITOR.ENTER_P
//     });
//     $('#description').ckeditor({
//         toolbar: 'Full',
//         enterMode : CKEDITOR.ENTER_BR,
//         shiftEnterMode: CKEDITOR.ENTER_P
//     });
// });
//  CKEDITOR.editorConfig = function( config )
// {
//    config.height = eval(this.element.$.rows*40) + 'px';
// };
$(document).ready(function () {  
    getCountrySelect();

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
     
           var select1='<option value="">Please Select an Option of State</option>';
            for(i=0;i<deme.length;i++){
            
                select1+='<option value="' + deme[i].id + '">' + deme[i].name + '</option>';  
            }
  
                 $('.flexCheckCountry').html(select1);
        }
    });
    }


    function getStateSelect(id){
    $.ajax({
        url: "{{URL::to('/expert/listOfstate')}}",
        type: "POST",
        data: { 'country' : id },
        success:function(deme){
         
           var select1='<option value="">Please Select an Option of State</option>';
            for(i=0;i<deme.length;i++){
            
                select1+='<option value="' + deme[i].id + '">' + deme[i].name + '</option>';  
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
  
                 $('.flexCheckDefault7').html(select2);
        }
    });
    }
    $(document).ready(function () {  
        addExpertSelectService();
    });

    function addExpertSelectService(id){
    $.ajax({
        url: "{{URL::to('admin/ajax/get-add-service')}}",
        type: "POST",
        data: id,
        success:function(deme1){
    //  alert(id);
           var addService='<option value="">Please Select an Offerred Services</option>';
            for(i=0;i<deme1.length;i++){
            
                addService+='<option value="' + deme1[i].id + '">' + deme1[i].name + '</option>';  
            }
  
                 $('.flexCheckDefault1').html(addService);
        }
    });
    }
    $(document).ready(function () {  
        addExpertService();
        getServiceTypeSelect();
    });

    function addExpertService(id){
    $.ajax({
        url: "{{URL::to('admin/ajax/get-add-service')}}",
        type: "POST",
        data: id,
        success:function(deme1){
    //  alert(id);
           var addService='<option value="">Please Select an Offerred Services</option>';
            for(i=0;i<deme1.length;i++){
            
                addService+='<option value="' + deme1[i].id + '">' + deme1[i].name + '</option>';  
            }
  
                 $('.flexCheckDefault2').html(addService);
        }
    });
    }
    function getServiceTypeSelect(){
   $.ajax({
       url: "{{URL::to('admin/ajax/get-serviceType')}}",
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



</script>

@endsection