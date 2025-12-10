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
            <th>User Name</th>
            <th>Email</th>
            <th>Phone</th>
          </tr>
          <input type="hidden" name="user_id" value="{{Auth::id()}}">
        </thead>
        <tbody id="admin-user-registration"></tbody>
      </table>
    </div> 
  </div>
  @endsection
  @section('admin-user-registration-js')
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
      url:"{{ URL::to ('/admin/admin-user-registration-data') }}",
      type:"GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      success:function(data) {
       const count = data.length
       for(var i = 0; i < count; i++){
        var date = new Date(data[i].created_at);
        var newDate = date.getDate() +'-'  + date.getMonth() + '-' + date.getFullYear();

        card +=`<tr><td>${i+1}</td><td>${newDate}</td><td>${data[i].name}</td><td>${data[i].email}</td><td>${data[i].phone}</td></tr>`;
      }
      $('#admin-user-registration').html(card);
    },
    complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }
  });
}
  </script>
  @stop
