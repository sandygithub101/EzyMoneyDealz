@extends('expert.expert-master')
@section('title','Dashboard')
@extends('expert.expert-navbar')
@extends('expert.expert-footer')
@section('content')
<div class="container my-4">
  <main class="text-center">
    <div class="row">

      <div class="ajax-loader" >
      <img src="https://phoneky.co.uk/thumbs/screensavers/down/misc/loading_noehu7zw.gif" class="img-responsive" />
      </div>

      <div class="col-md-12 my-4">
        <center><h1>Welcome {{ucfirst(auth()->user()->name)}} </h1></center>
     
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
  
  <div class="container my-1">
    <main class="text-center">
      <div class="row"> 
       <div class="col-md-12"> 
    
        <table class="table" id="myTable">
          <thead>
            <tr>
              <th>Client Name</th>
              <th>Service</th>
              <th>Publish Date</th>
              <th>Service Type</th>
              <th>Document</th>
              <th>Payment Status</th>
              <th>Biding</th>
            </tr>
          </thead>
          <tbody id="all-records"></tbody>
        </table>

      </div>

      <!-- modal -->
      <div class="modal" tabindex="-1" id="mymodal">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Biding</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div id="modal-form"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="apply">apply</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- modal -->
    </div> 
  </main>
</div>

@section('expertDashboard-js')
<script type="text/javascript">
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
      type: "GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      url: "{{ URL::to('expert/get-new-bid') }}",
      success: function(data) {
console.log(data);
       const count = data[0].length
       for(var i = 0; i < count; i++){

        var date = new Date(data[0][i].updated_at);
        var newDate = date.getDate() +'-'  + date.getMonth() + '-' + date.getFullYear();

        card +=`<tr><td>${data[0][i].name}</td><td>${data[0][i].S_name}</td><td>${newDate}</td><td>${data[0][i].service_type_name}</td><td>${data[0][i].d_name}</td><td><button class="btn btn-primary payment" data-payId="" id="pay">Payment</button></td><td><button class="btn btn-primary bidding" data-bidId="${data[0][i].id}" id="bid-${data[0][i].id}">bid</button></td></tr>`;
      }
      $('#all-records').html(card);
      existing_bit();
    
      
    },
    complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }
    

  }); 

  }

  $(document).on('click','.bidding',function(){

    var bidId = $(this).attr('data-bidid');
    var form =`<input type="number" class="form-control" id="amount" placeholder="Enter Amount" value="">`;
    form+=`<input type="hidden" id="bid-id" value="${bidId}">`;

    $('#modal-form').html(form);
    $('#mymodal').modal('show');

  });

  $(document).on('click','#apply',function(){

    var amount = $('#amount').val();
    var bid_id = $('#bid-id').val();

    $.ajax({
      url:"{{URL::to('expert/apply-bid')}}",
      type:"POST",
      data:{'amount':amount,'bid_id':bid_id},
      success:function(result){
       $('#mymodal').modal('hide');
       if(result==201){

         mesg('success','apply successfully');

       }
       if(result==403){
        mesg('warning','already apply');
      }
      if(result==400){
        mesg('error','something went wrong');
      }
      request();
    }
  })
  });

  function mesg(icon,title){

   const Toast = Swal.mixin({
    toast: true,
    position: 'center',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
      toast.addEventListener('mouseenter', Swal.stopTimer)
      toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
  })

   Toast.fire({
    icon: icon,
    title: title
  })

 }

 function existing_bit(){

  $.ajax({
    url:"{{URL::to('expert/get-apply-bid')}}",
    type:"GET",
    success:function(result){

      console.log(result);
      const count = result.length
      for(var i = 0; i < count; i++){
        $(`#bid-${result[i].bid_id}`).text('Requested');
        $(`#bid-${result[i].bid_id}`).removeClass('btn-primary');
        $(`#bid-${result[i].bid_id}`).addClass('btn-success');
      }
      // request();
    }
  });
}

</script>
@stop
@endsection