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
<div class="container">
    <div class="row">
        <div class="col-12">
            <table class="table table-bordered" id="dataTable1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Business Name</th>
                        <th>Business Email</th>
                        <th>Business Phone</th>
                        <th>Sp Type</th>
                        <th>Full Address</th>
                        <th>Country</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Offered Service</th>
                        <th>Referal Service</th>
                        <th>Support Document</th>
                        <th>servicable pincode</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="table-data">

                </tbody>

            </table>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modal-data"> </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>
</div>
<!-- Modal -->
</div>

@endsection

@section('admin-table-js')

<script>

    $(document).ready(function() {

     $.ajaxSetup({
        headers:
        { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

     get_data();

     $('#dataTable1').DataTable();
 } );


    const get_data = ()=>{
        var tr =``;
        var no=1;
        var i = 0;
        var num='';
        $.ajax({
            url:"{{URL::to('admin/ajax/get-expert-list')}}",
            type:"GET",
            success:function(result){
                // console.log(result);
                var count = result.length;
                // alert(count);
                for(; i < count; i++){
                    num = no+i;
                    tr+=`<tr>`;
                    tr+=`<td> ${num} </td>`;
                    tr+=`<td> ${result[i].name}</td>`;
                    tr+=`<td> ${result[i].email} </td>`;
                    tr+=`<td> ${result[i].phone} </td>`;
                    tr+=`<td> ${result[i].business_name} </td>`;
                    tr+=`<td> ${result[i].business_email} </td>`;
                    tr+=`<td> ${result[i].business_phone_number} </td>`;
                    tr+=`<td> ${result[i].service_type} </td>`;
                    tr+=`<td> ${result[i].full_address} </td>`;
                    tr+=`<td> ${result[i].country} </td>`;
                    tr+=`<td> ${result[i].s_name} </td>`;
                    tr+=`<td> ${result[i].c_name} </td>`;
                    tr+=`<td> ${result[i].offered} </td>`;
                    tr+=`<td> ${result[i].referal_services} </td>`;
                    tr+=`<td> ${result[i].support_doc}</td>`;
                    tr+=`<td> ${result[i].servicable_pincode} </td>`;
                    tr+=`<td> <button class="btn btn-info get_update" data-id="${result[i].id}"><i class="fa fa-pencil"></i></button>`;
                    tr+=`<button class="btn btn-danger delete" data-id="${result[i].id}"><i class="fa fa-trash"></i></button> </td>`;
                    tr+=`<tr>`;

                }
                $('#table-data').html(tr);

            }
        });
    }

    $(document).on('click','.get_update',function(){
        var table=``;
        var id = $(this).data('id');

        $.ajax({
            url:"{{URL::to('admin/ajax/get-expert-for-update')}}",
            type:"POST",
            data:{'id':id},
            success:function(result){
                console.log(result);
                table+=`<table class="table table-bordered"><tbody>`;
                
                table+=`<tr> <th>name </th>          <td> <input type="text" class="form-control" id="name"      value="${result[0].name}">                 </td></tr>`;
                table+=`<tr> <th>email</th>          <td> <input type="text" class="form-control" id="email"     value="${result[0].email}">                </td></tr>`;
                table+=`<tr> <th>phone number</th>   <td> <input type="text" class="form-control" id="p_number"  value="${result[0].phone}">         </td></tr>`;
                table+=`<tr> <th>business name</th>  <td> <input type="text" class="form-control" id="b_name"    value="${result[0].business_name}">        </td></tr>`;
                table+=`<tr> <th>business email</th> <td> <input type="text" class="form-control" id="b_email"   value="${result[0].business_email}">       </td></tr>`;
                table+=`<tr> <th>business phone</th> <td> <input type="text" class="form-control" id="b_number"  value="${result[0].business_phone_number}"></td></tr>`;
                table+=`<tr> <th>sp type</th>        <td> <input type="text" class="form-control" id="sp_type"   value="${result[0].service_type}">              </td></tr>`;
                table+=`<tr> <th>address</th>        <td> <input type="text" class="form-control" id="f_address" value="${result[0].full_address}">         </td></tr>`;
                table+=`<tr> <th>pincode</th>        <td> <input type="text" class="form-control" id="s_pincode" value="${result[0].servicable_pincode}">   </td></tr>`;
              
                table+=`<tr> <th>Service</th> <td> <select class="form-control select" id="select" multiple="multiple">`;
                const count = result[1].length
                for(var i = 0; i<count;i++){
                    table+=`<option value="${result[1][i].id}">${result[1][i].name}</option>`;
                }
                table+=`</select></td></tr>`;
               
                table+=`<tr> <th></th>               <td> <button class="btn btn-info update" data-id="${result[0].id}">update</button>                     </td></tr>`;
                table+=`</tbody></table>`;
                
                $('#modal-data').html(table);
                $('#exampleModal').modal('show');
                // setTimeout(ready, 4000);
                // ready();
                // $('.select').select2();
            }
        });
    });


    $(document).on('click','.update',function(){

        var id = $(this).data('id');

        var name      = $('#name').val();
        var email     = $('#email').val();
        var p_number  = $('#p_number').val();
        var b_name    = $('#b_name').val();
        var b_email   = $('#b_email').val();
        var b_number  = $('#b_number').val();
        var sp_type   = $('#sp_type').val();
        var f_address = $('#f_address').val();
        var s_pincode = $('#s_pincode').val();

        $.ajax({
            url:"{{URL::to('admin/ajax/expert-update')}}",
            type:"POST",
            data:{
                'id':id,
                'name':name,
                'email':email,
                'p_number':p_number,
                'b_name':b_name,
                'b_email':b_email,
                'b_number':b_number,
                'sp_type':sp_type,
                'f_address':f_address,
                's_pincode':s_pincode
            },
            success:function(result){
                if(result==200){

                    Swal.fire({
                      position: 'center',
                      icon: 'success',
                      title: 'data update successfully ',
                      showConfirmButton: false,
                      timer: 1500
                  })

                }if(result==400){

                    Swal.fire({
                      position: 'center',
                      icon: 'error',
                      title: 'error',
                      showConfirmButton: false,
                      timer: 1500
                  })

                }
                get_data();
            }
        });
    });


    $(document).on('click','.delete',function(){
        var id = $(this).data('id');
        $.ajax({
            url:"{{URL::to('admin/ajax/delete-expert')}}",
            type:"POST",
            data:{'id':id},
            success:function(result){
                if(result==200){

                    Swal.fire({
                      position: 'center',
                      icon: 'success',
                      title: 'data delete ',
                      showConfirmButton: false,
                      timer: 1500
                  })

                }if(result==400){

                    Swal.fire({
                      position: 'center',
                      icon: 'error',
                      title: 'error',
                      showConfirmButton: false,
                      timer: 1500
                  })

                }
                get_data();
            }

        });
    });
    // const ready = ()=>{
    //     $('.select').select2();
    // }
</script>

@endsection