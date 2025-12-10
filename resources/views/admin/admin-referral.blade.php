@extends('admin.admin-master')
@section('title','Admin | Dashboard')
@extends('admin.admin-navbar')
@extends('admin.admin-sidebar')
@extends('admin.admin-footer')
@section('content')
<div class="container-fluid">
    <div class="row">
        <main class="signup-form my-4">
            <div class="cotainer">
                <div class="row">
                    <div class="col-md-2"></div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-8">
                                <h3>Add Referral</h3> 
                            </div>
                            <div class="col-md-4 " style="text-align: end;">
                                <a href="{{url('admin/login')}}" class=""></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-sm btn-primary addFieldButton pull-right">Add More <span style="font-size:16px; font-weight:bold;">+ </span></button> 
                            </div>
                        </div> 
                        <form action="{{url('admin/admin-insert')}}" method="POST" data-parsley-validate>
                            @csrf
                            <div class="card"> 
                                <div class="card-body"> 
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                              <label for="service" class="form-label">Name</label> 
                                              <input type="text" placeholder="Enter Name Here" id="name" class="form-control" name="name[]" data-parsley-pattern="^[a-zA-Z]+$" data-parsley-trigger="foucsout" data-parsley-trigger="keyup"
                                              required autofocus>
                                              @if ($errors->has('name'))
                                              <span class="text-danger">{{ $errors->first('name') }}</span>
                                              @endif
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                        <div class="form-group mb-3">
                                          <label for="service" class="form-label">Email</label> 
                                          <input type="text" placeholder="Enter Email-id Here" id="email_address" class="form-control"data-parsley-type="email" 
                                          name="email[]"  autofocus>
                                          @if ($errors->has('email'))
                                          <span class="text-danger">{{ $errors->first('email') }}</span>
                                          @endif
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group mb-3">
                                      <label for="service" class="form-label">Phone</label> 
                                      <input type="text" placeholder="Enter Mobile Number Here" id="phone" class="form-control"  data-parsley-pattern="^(\+91[\-\s]?)?[0]?(91)?[6789]\d{9}$" data-parsley-trigger="foucsout" data-parsley-trigger="keyup"
                                      name="phone[]" required autofocus>
                                      @if ($errors->has('phone'))
                                      <span class="text-danger">{{ $errors->first('phone') }}</span>
                                      @endif
                                  </div> 
                              </div>
                              <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label for="sp_type" class="form-label">Service Type</label>
                                    <select class="form-select flexCheckServiceType" aria-label="Default select example" name="service_type" id="flexCheckServiceType" required>
                                    
                                            @if ($errors->has('service_type'))

                                                <span class="text-danger">{{ $errors->first('service_type') }}</span>

                                            @endif
                                    </select>
                                </div>
                            </div>
                              <div class="col-md-3">
                                <div class="form-group mb-3"> 
                                    <label for="service" class="form-label">Service List</label>
                                             <select class="form-select flexCheckDefault4" name="service" id="flexCheckDefault4" aria-label="Default select example" required>
                                               
                                            </select>

                                       
                                        <!-- <div class="form-check me-2">
                                            <input class="form-check-input" name="service[0]" type="checkbox" value="1" id="flexCheckDefault4">
                                            <label class="form-check-label" for="flexCheckDefault4">
                                                list
                                            </label>
                                        </div>
                                        <div class="form-check me-2">
                                            <input class="form-check-input" name="service[0]" type="checkbox" value="2" id="flexCheckDefault5">
                                            <label class="form-check-label" for="flexCheckDefault5">
                                                list
                                            </label>
                                        </div>
                                        <div class="form-check me-2">
                                            <input class="form-check-input" name="service[0]" type="checkbox" value="3" id="flexCheckDefault6">
                                            <label class="form-check-label" for="flexCheckDefault6">
                                                list
                                            </label>
                                        </div> -->
                                  
                                    @if ($errors->has('service_different'))

                                    <span class="text-danger">{{ $errors->first('service_different') }}</span>

                                    @endif 
                                </div> 
                            </div>
                            <!-- <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label for="sp_type" class="form-label">Service Type</label>
                                    <select class="form-select" aria-label="Default select example" name="service_type" id="service_type" required>
                                    <option value="none" selected disabled hidden>Select an Option</option>
                                        <option value="legal">Legal</option>
                                            <option value="taxation & accountance"> taxation & Accountance</option>
                                            <option value="management or other"> Management Or other</option>

                                            @if ($errors->has('service_type'))

                                                <span class="text-danger">{{ $errors->first('service_type') }}</span>

                                            @endif
                                    </select>
                                </div>
                            </div> -->
                        </div> 
                        <input type="hidden" name="" value="{{Auth::id()}}">
                        <div class="formBoxArea">
                            <hr>
                        </div>
                    </div>
                </div>
                <div class="mx-auto my-4 text-center"> 
                    <button type="submit" class="btn btn-dark">Submit</button>
                </div>
            </form>

        </div>
        <div class="col-md-2"></div>
    </div>
</div>
</main>
</div>
</div>
@section('admin-referralJsFile')
<script type="text/javascript">

$.ajaxSetup({

headers: {

    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

}

});
$(document).ready(function(){ 

     
        getServiceTypeSelect();
    });

    var add_button      = $(".addFieldButton");
    var max_fields      = 10;
    var inputs = 1;
  

    $(document).on('change','#flexCheckServiceType',function() {
    var service_id= $('#flexCheckServiceType option:selected').val();
    // alert(service_id);
    // var state_id = $(this).val();
    getrefService(service_id);
});





    function getrefService(id){
    $.ajax({
        url: "{{URL::to('/admin/admin-add-referal')}}",
        type: 'POST',
        data: { 'service_type' : id },
        success:function(demo){
            console.log(demo);
           var select= '<option value="">Please Select Service</option>';
            for(i=0;i<demo.length;i++){
                select+='<option value="' + demo[i].id + '">' + demo[i].name + '</option>';  
            }
                 $('.flexCheckDefault4').html(select);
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
   
    
    $(document).on("click",".addFieldButton", function(e){ 
        // var dataVal=$(this).attr('data-val');
      
    //    for(var i=dataVal; i =1;i++){
    //     dataVal=i;
    //    }
    //    var new_val = dataVal;
    //    alert(`dataVal:-${dataVal}  new_val:${new_val}`)
    //     $(`.addFieldButton${dataVal}`).attr('data-val',new_val);
        e.preventDefault();
        var add;
        add = $('<div class="row subAddConn"><div class="col-md-3"><div class="form-group mb-3"> <label for="service" class="form-label">Name</label> <input type="text" placeholder="Enter Name Here" id="name" class="form-control" name="name[]" autofocus> </div></div><div class="col-md-3"> <div class="form-group mb-3"> <label for="service" class="form-label">Email</label> <input type="text" placeholder="Enter Email-id Here" id="email_address" class="form-control" name="email[]" autofocus> </div></div><div class="col-md-3"> <div class="form-group mb-3"> <label for="service" class="form-label">Phone</label> <input type="text" placeholder="Enter Mobile Number Here" id="phone" class="form-control" name="phone[]" autofocus> </div></div><div class="col-md-3"><div class="form-group mb-3"> <label for="service" class="form-label">Service List</label><select class="form-select flexCheckDefault4" name="service" id="flexCheckDefault4"></select> </div></div></div> <div class="col-md-3"><div class="form-group mb-3"> <label for="sp_type" class="form-label">Service Type</label> <select class="form-select flexCheckServiceType" aria-label="Default select example" name="service_type" id="flexCheckServiceType" required>  </select> </div></div><div class="col-md-12"><a class="btn btn-sm float-right btn-danger deleteEdu" href="javascript:;"><i class="fas fa-times-circle"></i></a></div><div class="col-md-12"><hr></div></div><div class="clearfix"></div>');

        
        if(inputs < max_fields){
         inputs++;
         $(".formBoxArea").append(add); //add input box
        //  alert("hii");
         getServiceTypeSelect();
     }
     else
     {
         alert('You Reached the limits')
     }
 });
    $(document).on("click",".deleteEdu", function(e){
        e.preventDefault();$(this).closest(".subAddConn").remove(); /*$(this).parent('div').remove(); */inputs--;
    });

    $('#registartion_form').parsley();
</script>
@stop
@endsection
