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

<div class="container mt-5 mb-5">
    <div class="row">
    <div class="col-md-10 offset-md-2">
    <div class="card">
    <div class="card-header">Add Category</div>
    <div class="card-body">
    @if(!empty($category))
    <form class="row" action="{{ route('updateCategory') }}" method="POST">
    <input type="hidden" value="{{$category['id']}}" name="category_id">
    @else
    <form class="row" action="{{ route('Category-insert') }}" method="POST" data-parsley-validate="">
    @endif 
             @csrf
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="category_name" class="form-label">Category Name</label>
                <input type="text" class="form-control" id="category_name" name="category_name" aria-describedby="categorynameHelp"  value="@if(isset($category['category_name'])){{ $category['category_name'] }}@endif" required>

            </div>
        </div> 

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea type="text" class="form-control" id="description" name="description" aria-describedby="descriptionHelp"  value="@if(isset($category['description'])){{ $category['description'] }}@endif" required>@if(isset($category['description'])){{ $category['description'] }}@endif</textarea>


            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="priority" class="form-label"> Priority</label>
                <input type="number" class="form-control" id="priority" name="priority" aria-describedby="priorityHelp"  value="@if(isset($category['priority'])){{ $category['priority'] }}@endif" required>


            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="display_type" class="form-label">Display Type</label>
                <select class="form-control" name="display_type" id="display_type"  required>
                <option value="none">Select</option>
                    <option value="1"@if(isset($category) && !empty($category->display_type)){{$category->display_type == '1' ? 'selected' : '' }}@endif>1</option>
                    <option value="2"@if(isset($category) && !empty($category->display_type)){{$category->display_type == '2' ? 'selected' : '' }}@endif>2</option>
                    <option value="3"@if(isset($category) && !empty($category->display_type)){{$category->display_type == '3' ? 'selected' : '' }}@endif>3</option>
                    <option value="4"@if(isset($category) && !empty($category->display_type)){{$category->display_type == '4' ? 'selected' : '' }}@endif>4</option>
                </select>


            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="selectlanguage" class="form-label">Select Language</label>
                <select class="form-control" name="select_language" id="select_language"  required>
                <option value="none">Select</option>
                    <option value="hindi"@if(isset($category) && !empty($category->select_language)){{$category->select_language == 'hindi' ? 'selected' : '' }}@endif>Hindi</option>
                    <option value="english"@if(isset($category) && !empty($category->select_language)){{$category->select_language == 'english' ? 'selected' : '' }}@endif>English</option>
                    <option value="marathi"@if(isset($category) && !empty($category->select_language)){{$category->select_language == 'marathi' ? 'selected' : '' }}@endif>Marathi</option>
                </select>
              
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="templateType" class="form-label">Template Type</label>
                <select id="template_type" class="form-control" name="template_type" value="" required>
                    <option value="none">Select</option>
                    <option value="1"@if(isset($category) && !empty($category->template_type)){{$category->template_type == '1' ? 'selected' : '' }}@endif>1</option>
                    <option value="2"@if(isset($category) && !empty($category->template_type)){{$category->template_type == '2' ? 'selected' : '' }}@endif>2</option>
                    <option value="3"@if(isset($category) && !empty($category->template_type)){{$category->template_type == '3' ? 'selected' : '' }}@endif>3</option>

                </select>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="associateCategory" class="form-label">Associate Category</label>
                <select id="associate_category" class="form-control" name="associate_category" value="" required>
                    <option value="none">Select</option>
                    <option value="1"@if(isset($category) && !empty($category->associate_category)){{$category->associate_category == '1' ? 'selected' : '' }}@endif>1</option>
                    <option value="2"@if(isset($category) && !empty($category->associate_category)){{$category->associate_category == '2' ? 'selected' : '' }}@endif>2</option>
                    <option value="3"@if(isset($category) && !empty($category->associate_category)){{$category->associate_category == '3' ? 'selected' : '' }}@endif>3</option>

                </select>

            </div>
        </div> 

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="categoryImage" class="form-label">Category Image</label>
                <input type="file" class="form-control" id="category_image" name="category_image" aria-describedby="support_doc">

            </div>
        </div>
        <div class="col-md-12 d-flex justify-content-center align-items-center">

            <button style="width: 18%;" type="submit" class="btn btn-primary" id="Submit"> Submit </button>

        </div>
    </form>
</div>
    </div>
    </div>

</div>

<!-- 
@section('admin-table-js')

<script>

    $(document).ready(function() {

     $.ajaxSetup({
        headers:
        { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

 } );


    $(document).on('click','#Submit',function(){
        var fd = new FormData();

        fd.append('type','admin');
        fd.append('name',$('#name').val());
        fd.append('email',$('#email').val());
        fd.append('full_address',$('#full_address').val());
        fd.append('phone_number',$('#phone_number').val());
        fd.append('business_name',$('#business_name').val());
        fd.append('business_email',$('#business_email').val());
        fd.append('sp_type',$('#sp_type option:selected').val());
        fd.append('servicable_pincode',$('#servicable_pincode').val());
        fd.append('business_phone_number',$('#business_phone_number').val());  

        var service_different = $("input[name='service_different[]']").map(function(){return $(this).val();}).get();
        fd.append('service_different',service_different);  

        var referal_services = $("input[name='referal_services[]']").map(function(){return $(this).val();}).get();
        fd.append('referal_services',referal_services);  

        var files = $('#support_doc')[0].files;
        fd.append('support_doc',files[0]);

        $.ajax({
            url:"{{URL::to('admin/ajax/spExpert-insert')}}",
            type:"POST",
            data:fd,
            processData: false,
            contentType: false,
            success:function(result){
                if(result==200){

                    Swal.fire({
                      position: 'center',
                      icon: 'success',
                      title: 'Expert add successfully ',
                      showConfirmButton: false,
                      timer: 1500
                  })

                }else{

                    Swal.fire({
                      position: 'center',
                      icon: 'error',
                      title: 'error',
                      showConfirmButton: false,
                      timer: 1500
                  })
                }
            }
        });

    });  -->






</script>

@endsection