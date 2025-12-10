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

<div class="container mt-5">
    <div class="row">
      <table id="data-table" class="table table-borederd">
        <thead>
          <tr>
            <th>S.No</th>
            <th>Date</th>
            <th>Service</th>
            <th>Documents</th>
            <th>Service Type</th>
            <th>Assign</th>
          </tr>
          <input type="hidden" name="user_id" value="{{Auth::id()}}">
        </thead>
        <tbody id="assign-job"></tbody>
      </table>
    </div> 
  </div>
  @endsection
  @section('assignJob-js')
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
      url:"{{ URL::to('/user-assign-job') }}",
      type:"GET",
      
      success:function(data) {
       const count = data.length
       for(var i = 0; i < count; i++){
        var date = new Date(data[i].updated_at);
        var newDate = date.getDate() +'-'  + date.getMonth() + '-' + date.getFullYear();

        card +=`<tr><td>${i+1}</td><td>${newDate}</td><td>${data[i].expert}</td><td>${data[i].name}</td><td>${data[i].file_name}</td><td>${data[i].service_type}</td><td><span id="status">Assign</span></td></tr>`;
      }
      $('#assign-job').html(card);
    }
  });
  }

  </script>
  @stop
 












