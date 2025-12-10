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
            <li class="breadcrumb-item"><a href="https://mg4u.tzisolutions.com/admin/admin-dashboard">Home</a></li>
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
            <th>SpExpert</th>
            <th>Email</th>
            <th>Business Email</th>
            <th>Phone</th>
            <th>Amount</th>
            <th>Service Name</th>
            <th>Action</th>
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

    var table=``;
    $.ajax({
      url:"{{URL::to('admin/ajax/get_bit_request')}}",
      type:"GET",
      beforeSend: function(){
    $('.ajax-loader').css("visibility", "visible");
  },
      success:(result)=>{
        const count = result.length
        // console.log(result);
        for(var i = 0; i < count; i++){
          if(result[i].alloted != 0){

            var text="Alloted";
            var color="success";

          }else{

            var text="Allot";
            var color="primary";

          }

          table+=`<tr><td>${result[i].fname} ${result[i].lname}</td>`;
          table+=`<td>${result[i].email}</td>`;
          table+=`<td>${result[i].business_email}</td>`;
          table+=`<td>${result[i].phone_number}</td>`;
          table+=`<td>${result[i].amount}</td>`;
          table+=`<td>${result[i].name}</td>`;
          table+=`<td><button class="btn btn-${color} allot" data-allot="${result[i].alloted}" data-id="${result[i].id}" data-expert_id="${result[i].expert_id}">${text}</button></td>`;
          table+=`<td><button class="btn btn-danger"><i class='fas fa-phone-alt' style='font-size:12px;color:white'></i></button></td></tr>`;
        

        }
        
        $('#table-data').html(table);
      },
      complete: function(){
    $('.ajax-loader').css("visibility", "hidden");
  }

    });
  }

  $(document).on('click','.allot',function(){

    // $(this).prop('disabled', true);

    var id  = $(this).data('id');
    var expert_id  = $(this).data('expert_id');
    var allot  = $(this).data('allot');

    if(allot !=0){

      Swal.fire({
        position: 'center',
        icon: 'info',
        title: 'Already Allotted',
        showConfirmButton: false,
        timer: 1500
      })
      return false;
    }

    $.ajax({
      url:"{{URL::to('admin/ajax/bid-allot')}}",
      type:"POST",
      data:{
        'id':id,
        'expert_id':expert_id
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
</script>

@endsection