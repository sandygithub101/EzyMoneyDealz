@extends('user-master')
@section('title','Dashboard')
@extends('user-navbar')
@extends('user-footer')
@section('content')
<div class="container my-4">
  <main class="text-center">
    <div class="row">
      <div class="ajax-loader" >
          <img src="https://phoneky.co.uk/thumbs/screensavers/down/misc/loading_noehu7zw.gif" class="img-responsive" />
      </div>
       <div class="col-md-12" style="text-align: end;">
       <i class="fa fa-user" style="font-size:24px"></i> <input class="" id="referral_code" style="text-align: center;margin:right;"></input>
                           <span style="position: absolute;top: 100px;right: 0px;background-color: #f0d3c4;border: 1px solid #f36723;font-weight: 500;color: #000;border-radius: 0px 0px 0px 7px;padding: 0px 5px 0px 5px;"><img src="https://mg4u.tzisolutions.com/uploads/rupee-sack-removebg-preview.png" style="height: 27px;"> {{$bal}}</span> </div>
      <div class="col-md-12 my-4">
      
        <center><h1>Welcome {{ucfirst(auth()->user()->name)}}  </h1></center>

        @if(session()->has('message'))
        <div class="alert alert-success">
          {{ session()->get('message') }}
        </div>
        @endif 
      </div>
    </div>
  </div>
  <div class="container mt-2">
    <div class="row">
      <div class="col-md-6 mx-auto">
        @include('flash-message')
      </div>
    </div>
  </div> 
  <div id="service" class="container-fluid">
  @if(count($service) > 0)
    <div class="row">
  
      @for ($i = 0; $i < count($service); $i++)
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3 mb-3">
       <div class="card h-100 card-border-1 ">
         <div class="card-body position-relative">
          <div class="position-relative mb-5">
           <h6 class="card-title m-0 text-uppercase py-3">{{$service[$i]->name}}</h5>
             <p class="card-text m-0">{{$service[$i]->desc_short}}</p> 
             
           </div>
           <div class="bottom-0 position-relative pb-2">
            <div class="d-flex justify-content-between align-items-center">

              <!-- <button class="btn btn-danger selected-services"  data-id="{{$service[$i]->id}}"> Services</button> -->
              <a class="m-0" href="userSelectService/{{base64_encode($service[$i]->id)}}&type={{($service[$i]->type_of_service)}}">
                <button class="btn btn-outline-danger">Select Services</button>
              </a>

            </div>
          </div>

        </div>

      </div>
    </div>
    @endfor
    
  </div>
  @else
  <p>No Data Found</p>
  @endif
</div>

@endsection

@section('selected-services')
<script type="text/javascript">

  $(document).ready(()=>{
   $.ajaxSetup({
    headers:
    { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  });
 })

  $(document).on('click','.selected-services',function(){

    service_id = $(this).data('id');
    if(service_id != ""){

      $.ajax({
        type:"POST",
        beforeSend: function(){
          $('.ajax-loader').css("visibility", "visible");
        },
        data:{'id':service_id},
        success:function(result){
          if(result==200){
            responce_mesg('success','thank you for contacting us');
          }if(result==400){
            responce_mesg('info','something went wrong');
          }
        },
        complete: function(){
          $('.ajax-loader').css("visibility", "hidden");
        }
      });
    }
  })

  const responce_mesg = (icon,mesg)=>{
    Swal.fire({
      position: 'center',
      icon: icon,
      title: mesg,
      showConfirmButton: false,
      timer: 1500
    })
  }
  $(document).ready(function () {  
    GetUserId();
    });
    function GetUserId() {
      var text = "";
      var possible = "0123456789";

      for( var i=0; i < 8; i++ )
          text += possible.charAt(Math.floor(Math.random() * possible.length));
      $('#referral_code').val(`EZYUS-${text}`);
  }
</script>
@endsection