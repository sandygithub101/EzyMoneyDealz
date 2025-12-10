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
    <div class="ajax-loader" >
      <img src="https://phoneky.co.uk/thumbs/screensavers/down/misc/loading_noehu7zw.gif" class="img-responsive" />
      </div>
      <table id="data-table" class="table table-borederd">
        <thead>
          <tr>
            <th>S.No</th>
            <th>Job Id</th>
            <th>Date</th>
            <th>Name</th>
            <th>Service</th>
            <th>Documents</th>
            <th>Service Type</th>
            <th>Assign</th>
            <th>Status</th>
          


          </tr>
          <input type="hidden" name="sp_expert_id" value="{{Auth::id()}}">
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
    selectOption();
 
  });
  function referral(){
    var card='';
     var result
    $.ajax({
      type:"GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      url:"{{ URL::to('/expert/expert-assign-job') }}",
    
      
      success:function(data) {
       const count = data.length
       for(var i = 0; i < count; i++){
        var date = new Date(data[i].updated_at);
        var newDate = date.getDate() +'-'  + date.getMonth() + '-' + date.getFullYear();

        card +=`<tr><td>${i+1}</td><td>${data[i].req}</td><td>${newDate}</td><td>${data[i].expert}</td><td>${data[i].name}</td><td>${data[i].file_name}</td><td>${data[i].service_type_name}</td><td><span>Assign</span></td><td><select  class="btn btn-primary status"><option value="1" id="option-${data[i].req}-1" data-id="${data[i].req}">Pending</option><option id="option-${data[i].req}-2" value="2" data-id="${data[i].req}">Process</option><option id="option-${data[i].req}-3" value="3" data-id="${data[i].req}">Request for Completion</option><option id="option-${data[i].req}-4" value="4" data-id="${data[i].req}">Completed</option></select></td></tr>`;
      }
      
      $('#assign-job').html(card);
      
    },
    complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }
    
  });
  }
  

  $(document).on('change','.status',function() {
 
      var statusVal = $(this).find('option:selected').val();
      var req_id = $(this).find('option:selected').data('id');
    
      Swal.fire({
  title: 'Are you sure?',
  text: "You won't be able to revert this!",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Yes, proceed!'
}).then((result) => {
  if (result.isConfirmed) {
    $.ajax({
        url: "{{URL::to('expert/change-status')}}",
        type: "POST",
        data:{
        'statusVal':statusVal,
        'req_id':req_id,
        },
        success:function(deme){
          Swal.fire(
      'Changed!',
      'Your service status updated.',
      'success'
    )
    selectOption();
        }
        
    });
  }
})

});

function selectOption(){
  $.ajax({
        url: "{{URL::to('expert/select-change-status')}}",
        type: "GET",

        success:function(dime){
          console.log(dime);
          const count = dime.length
          for(var i = 0; i < count; i++){
           $(`#option-${dime[i].user_req_id}-${dime[i].status}`).attr('disabled',true);
           
          }
    
        }
    

        
    });
  }

// function statuschange (){
//     $.ajax({
//         url: "{{URL::to('/expert/select-change-status')}}",
//         type: "POST",
    
//         success:function(deme1){
//           console.log()
          
//             }
  
             
//         }
  

//     $(document).ready(function(){
//       statuschange();
//     });

// $(document).ready(function(){
//   $.ajax({
//         url: "{{URL::to('expert/select-change-status')}}",
//         type: "GET",
//         data:{
//         'statusVal':statusVal,
//         'req_id':req_id,
//         },
//         success:function(deme){
//           console.log('hii');
  
    
//         }
    

        
//     });
// })





  
  </script>
  @stop
 












