@extends('user-master')
@extends('user-navbar')
@extends('user-footer')
@section('title','User Login')
@section('content')
@if($message = Session::get('success'))
<div class="alert alert-info">
    {{$message}}
</div>
@endif
<div class="text-center mt-3">
<a href="/user-add-referral" class="btn btn-sm btn-primary addFieldButton ">Add Refferal <span style="font-size:16px; font-weight:bold;">+ </span></a> 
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
          <input type="hidden" name="user_id" value="{{Auth::id()}}">
        </thead>
        <tbody id="user-refferal-manage"></tbody>
      </table>
    </div> 
  </div>
  @endsection
  @section('user-referral-manage-js')
<script type="text/javascript" >
  $.ajaxSetup({
    headers:{
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $(document).ready(function() {
   
    userreferral();

  });
  function userreferral(){
    var card='';
     var result
    $.ajax({
      url:"{{ URL::to ('/user-referral-data') }}",
      type:"GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      success:function(data) {
       const count = data.length
       for(var i = 0; i < count; i++){
        var date = new Date(data[i].created_at);
        var newDate = date.getDate() +'-'  + date.getMonth() + '-' + date.getFullYear();

        card +=`<tr><td>${i+1}</td><td>${newDate}</td><td>${data[i].name}</td><td>${data[i].email}</td><td>${data[i].services}</td><td>${data[i].service_type}</td><td><span id="status">status</span></td></tr>`;
      }
      $('#user-refferal-manage').html(card);
    },
    complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }
  });
}
  </script>
  @stop
