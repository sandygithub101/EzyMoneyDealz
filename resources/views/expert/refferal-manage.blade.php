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



<div class="text-center mt-3">
<a href="/expert/add-ref" class="btn btn-sm btn-primary addFieldButton ">Add Refferal <span style="font-size:15px; font-weight:bold; text-align:center;"> + </span></a> 
</div>       
<div class="container mt-5">
    <div class="row">
    <div class="ajax-loader" >
    <img src="https://phoneky.co.uk/thumbs/screensavers/down/misc/loading_noehu7zw.gif" class="img-responsive" />
      </div>

      <table id="data-table" class="table table-borederd">
        <thead>
          <tr>
            <th>S.No</th>
            <th>Date</th>
            <th>Name</th>
            <th>Email</th>
            <th>Service</th>
            <th>Service Type</th>
            <th>Status</th>
          </tr>
          <input type="hidden" name="sp_expert_id" value="{{Auth::id()}}">
        </thead>
        <tbody id="refferal-manage"></tbody>
      </table>
    </div> 
  </div>
  @endsection
  @section('refferal-manage-js')
<script type="text/javascript" >
  $.ajaxSetup({
    headers:{
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $(document).ready(function() {
   
    referral();

  });
  function referral(){
    var card='';
     var result
    $.ajax({
      type:"GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      url:"{{ URL::to('/expert/expert-refferal-get-data') }}",
     
      
      success:function(data) {
       const count = data.length
       for(var i = 0; i < count; i++){
        var date = new Date(data[i].created_at);
        var newDate = date.getDate() +'-'  + date.getMonth() + '-' + date.getFullYear();

        card +=`<tr><td>${i+1}</td><td>${newDate}</td><td>${data[i].name}</td><td>${data[i].email}</td><td>${data[i].services}</td><td>${data[i].service_type}</td><span>Assign</span></td><td><select  class="btn btn-primary status"><option value="1" id="option-${data[i].req}-1" data-id="${data[i].req}">Pending</option><option id="option-${data[i].req}-2" value="2" data-id="${data[i].req}">Process</option><option id="option-${data[i].req}-3" value="3" data-id="${data[i].req}">Request for Completion</option><option id="option-${data[i].req}-4" value="4" data-id="${data[i].req}">Completed</option></select></td></tr>`;
      }
      $('#refferal-manage').html(card);
    },
    complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }
    
  });
  }
  </script>
  @stop
 












