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
            <th>Service</th>
            <th>Service Type</th>
            <th>Job Status</th>
            <th>Payment Status</th>
          </tr>
        </thead>
        <tbody id="service-data"></tbody>           
      </table>
   </div>
  <!-- /.content -->
</div>
@endsection

@section('userServiceDetails-js')
<script type="text/javascript" >
  $.ajaxSetup({
    headers:{
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $(document).ready(function() {
    // DataTable('#myTable');
    request();

  });

  function request(){

    var card='';
     var result
    $.ajax({
      url:"{{ URL::to('/serviceDetails-get-data') }}",
      type:"GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      success:function(data) {
       const count = data.length
       for(var i = 0; i < count; i++){
        var date = new Date(data[i].created_at);
        var newDate = date.getDate() +'-'  + date.getMonth() + '-' + date.getFullYear();

        card +=`<tr><td>${i+1}</td><td>${newDate}</td><td>${data[i].name}</td><td>${data[i].sp}</td><td><button class="btn btn-primary payment" data-payId="">Job Status</button></td><td><button class="btn btn-primary payment" data-payId="" id="pay">Payment</button></td></tr>`;
      }
    //  console.log(data[0][i]);
      $('#service-data').html(card);
  
    },
    complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }
   });
}
  </script>
  @stop
 


