@extends('admin.admin-master')
@section('title','Admin | Dashboard')
@extends('admin.admin-navbar')
@extends('admin.admin-sidebar')
@extends('admin.admin-footer')
@section('content')
<!-- Content Wrapper. Contains page content -->
<style type="text/css">
  .transbox {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
    background-color: ##C03D39;
    opacity: 1;
    font-size: 14px;
    width: 100%;
    padding: 10px;
    text-align: center;
  }
</style>
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
      <div class="ajax-loader" >
        <img src="https://phoneky.co.uk/thumbs/screensavers/down/misc/loading_noehu7zw.gif" class="img-responsive" />
      </div>
        <div class="col-sm-6">
          <h1 class="m-0">Welcome Admin</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="https://mg4u.tzisolutions.com/">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="container mt-5">
    <div class="row">
      <table id="data-table" class="table table-borederd">
        <thead>
          <tr>
            <th>User</th>
            <th>Job Id</th>
            <th>Service</th>
            <th>Service Type</th>
            <th>Document</th>
            <th>Payment status</th>
            <th>Bid</th>
            <th>Call</th>

          </tr>
        </thead>
        <tbody id="table-data"></tbody>
      </table >
    </div> 
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection
@section('admin-dashboard')
<script type="text/javascript">
  $(document).ready(()=>{

    $.ajaxSetup({
      headers:
      { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    get_request_service();

    $('#data-table').DataTable( {
      select: true,
      responsive: true
    } );

  });

  const get_request_service = ()=>{
    var option='';
    var table=``;
    var my_class=``;
    $.ajax({
      url:"{{URL::to('admin/ajax/get_request_service')}}",
      type:"GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      success:(result)=>{
        const count = result.length

        for(var i = 0; i < count; i++){

          var bid = (result[i].bid==0)?"Bid open":"Bid close";
          var bid_color = (result[i].bid==0)?"primary":"success";
      //     var allot = (result[i].alloted==0)?"allot":"assign";
      //  var allot_color = (result[i].alloted==0)?"primary":"success";

          table+=`<tr><td>${result[i].name}</td>`;
          table+=`<td>${result[i].id}</td>`;
          table+=`<td>${result[i].S_name}</td>`;
          table+=`<td>${result[i].service_type_name}</td>`;
          table+=`<td>${result[i].d_name}</td>`;
          table+=`<td><lable>Pending</lable></td>`;
        

          // if(result[i].type_of_service=="special"){
          //   my_class =`expert-select${result[i].service_id}`;
          //   table+=`<td><select class="form-control ${my_class}">
          //   <option> Expert Name </option></select></td>`;

            // table+=`<td><button class="btn btn-${allot_color} alloting" data-allotid="${result[i].expert_id}" data-id="${result[i].id}">${allot}</button></td>`;
            // expertSelect(result[i].service_id);

        //  }else{ 
            table+=`<td><button class="btn btn-${bid_color} biding" data-bid="${result[i].bid}" data-id="${result[i].id}"> ${bid}</button> </td>`;
            table+=`<td></td>`
          // }
          table+=`<td><button class="btn btn-danger"><i class='fas fa-phone-alt' style='font-size:12px;color:white'></i></button></td></tr>`;
        }
        $('#table-data').html(table);        
        
      },
      complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }
    });
  }
 

  $(document).on('click','.biding',function(){

    // $(this).prop('disabled', true);

    var id  = $(this).data('id');
    var bid = $(this).data('bid');

    if(bid==1){

      Swal.fire({
            position: 'center',
            icon: 'info',
            title: 'Bid close',
            showConfirmButton: false,
            timer: 1500
          })
      return false;
    }

    $.ajax({
      url:"{{URL::to('admin/ajax/bid-status-change')}}",
      type:"POST",
      data:{
        'id':id,
        'bid':bid
      },
      success:(result)=>{
        if(result==200){

          Swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Your work has been saved',
            showConfirmButton: false,
            timer: 1500
          })

        }if(result==400){

          Swal.fire({
            position: 'center',
            icon: 'error',
            title: 'something went wrong',
            showConfirmButton: false,
            timer: 1500
          })

        }
        get_request_service();
      }
    });
  });
//   $(document).ready(function() {
   
//     expertSelect(id);

//  });
// $(document).on('click','.alloting',function(){

// // $(this).prop('disabled', true);

// var id  = $(this).data('id');
// var bid = $(this).data('allot');

// if(bid!=0){

//   Swal.fire({
//         position: 'center',
//         icon: 'info',
//         title: 'assign',
//         showConfirmButton: false,
//         timer: 1500
//       })
//   return false;
// }
// });
  // function expertSelect(id){
  //   $.ajax({
  //       url: "{{URL::to('/admin/ajax/get_expt_name')}}",
  //       type: "POST",
  //       data:{
  //       'id':id,
  //       },
  //       success:function(deme){
  //         console.log(deme);
  //          var option='<option value="">Select</option>';
  //           for(i=0;i<deme.length;i++){
            
  //             option+='<option value="' + deme[i].id + '">' + deme[i].name + '</option>';  
  //           }
  //               // alert(option);
  //                $(`.expert-select${id}`).html(option);
  //       }
  //   });
  //   }
//     $(document).on('click','.alloting',function() {
//       var expert_id = $(this).closest('tr').find('option:selected').val();
//       var id = $(this).data('id');
//       // alert(`expert_id: ${expert_id}  id: ${id}`);
//       if(expert_id!=""){
//         special_service_allot(expert_id,id);
//       }else{
//         alert('Please select an option allot the job');
//       }
      
// });

// function special_service_allot(expert_id,id){
//     $.ajax({
//         url: "{{URL::to('/admin/ajax/bid-allot')}}",
//         type: "POST",
//         data:{
//         'expert_id': expert_id,
//         'id':id
//         },
//         success:function(deme){
//           console.log(deme);
          
//         }
//     });
//     }
   
  // $(`.${result[i].id}`).change(function() {
  //   if($(this).val() == '') {
  //     alert('Please select an option from the dropdown menu');
  //   }
  // });
  
   
</script>

@endsection