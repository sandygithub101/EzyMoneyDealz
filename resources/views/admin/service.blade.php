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

                <div class="card-header">Service Provider</div>

                <div class="card-body">

                    @if(!empty($user))
                    <form class="row" action="{{ route('updateAdmin') }}" method="POST">
                        <input type="hidden" value="{{$user['id']}}" name="user_id">
                        @else
                        <form class="row" action="{{ route('service-insert') }}" method="POST" data-parsley-validate="">
                            @endif 

                            @csrf
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" id="name"  class="form-control" value="@if(isset($user['name'])){{ $user['name'] }}@endif" required data-parsley-pattern="^[a-zA-Z\s\.]+$" aria-describedby="nameHelp"  name="name" placeholder="Enter Name">
                                    

                                    @if ($errors->has('name'))

                                    <span class="text-danger">{{ $errors->first('name') }}</span>

                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputtypeofservice">Category Of Service</label><br>
                                    <span>Normal</span>
                                    <input type="radio" id="normal" data-type="normal" name="type_of_service" class="data_type"  value="normal"@if(isset($user) && !empty($user->type_of_service))
                                    {{$user->type_of_service=='normal' ?'checked':''}}@endif>
                                    <span>Special</span>
                                    <input type="radio" id="special" data-type="special" class="data_type" name="type_of_service" required
                                    value="special"@if(isset($user) && !empty($user->type_of_service))
                                    {{$user->type_of_service=='special' ?'checked':''}}@endif>

                                    @if ($errors->has('type_of_service'))

                                    <span class="text-danger">{{ $errors->first('type_of_service') }}</span>

                                    @endif

                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputprice">Total Amount</label>
                                    <input type="text" id="price"  class="form-control" name="price"  value="@if(isset($user['price'])){{ $user['price'] }}@endif"  required="" data-parsley-type="number"   placeholder="Total Amount">

                                    @if ($errors->has('price'))

                                    <span class="text-danger">{{ $errors->first('price') }}</span>

                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputminpayment">Minimum Amount</label>
                                    <input type="text" id="price"  class="form-control" name="min_payment"  value="@if(isset($user['min_payment'])){{ $user['min_payment'] }}@endif"  required="" data-parsley-type="number" data-parsley-minlength="1" placeholder="Minimum Amount">

                                    @if ($errors->has('price'))

                                    <span class="text-danger">{{ $errors->first('price') }}</span>

                                    @endif
                                </div>
                            </div>
                           
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputcommisiontype">Commision Type</label><br>
                                    <span>Percent</span>
                                    <input type="radio" id="percent" data-type="percent" name="commision_type" required checked
                                    value="percent"@if(isset($user) && !empty($user->commision_type))
                                    {{$user->commision_type=='percent' ?'checked':''}}@endif>
                                    <span>Cash</span>
                                    <input type="radio" id="cash" data-type="cash" class="data_type" name="commision_type" value="cash"@if(isset($user) && !empty($user->commision_type))
                                    {{$user->commision_type=='cash' ?'checked':''}}@endif>
                                    @if ($errors->has('commision_type'))

                                    <span class="text-danger">{{ $errors->first('commision_type') }}</span>

                                    @endif
                                </div>
                            </div>
                            <!-- <div class="form-group row">

                                <label for="name" class="col-md-4 col-form-label text-md-right">Name</label>

                                <div class="col-md-6">

                                    <input type="text" id="name" class="form-control" name="name" value="@if(isset($user['name'])){{ $user['name'] }}@endif" required>

                                    @if ($errors->has('name'))

                                    <span class="text-danger">{{ $errors->first('name') }}</span>

                                    @endif

                                </div>

                            </div> -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputcommisionamount">Commision</label>
                                    <input type="text" id="price"  class="form-control" name="commision_amount"  value="@if(isset($user['commision_amount'])){{ $user['commision_amount'] }}@endif"  required="" data-parsley-type="number" placeholder="Commision Amount">

                                    @if ($errors->has('commision_amount'))

                                    <span class="text-danger">{{ $errors->first('commision_amount') }}</span>

                                    @endif
                                </div>
                            </div>
                            <!-- <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputcommisiontype">Commision Type</label><br>
                                    <span>Percent</span>
                                    <input type="radio" id="percent" data-type="percent" name="commision_type" required checked
                                    value="percent"@if(isset($user) && !empty($user->commision_type))
                                    {{$user->commision_type=='percent' ?'checked':''}}@endif>
                                    <span>Cash</span>
                                    <input type="radio" id="cash" data-type="cash" class="data_type" name="commision_type" value="cash"@if(isset($user) && !empty($user->commision_type))
                                    {{$user->commision_type=='cash' ?'checked':''}}@endif>
                                    @if ($errors->has('commision_type'))

                                    <span class="text-danger">{{ $errors->first('commision_type') }}</span>

                                    @endif
                                </div>
                            </div> -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputroyaltytype">Royalty Type</label><br>
                                    <span>Percent</span>
                                    <input type="radio" id="percent" data-type="percent" name="royalty_type" required checked
                                    value="percent"@if(isset($user) && !empty($user->royalty_type))
                                    {{$user->royalty_type=='percent' ?'checked':''}}@endif>
                                    <span>Cash</span>
                                    <input type="radio" id="cash" data-type="cash" class="data_type" name="royalty_type" value="cash"@if(isset($user) && !empty($user->royalty_type))
                                    {{$user->royalty_type=='cash' ?'checked':''}}@endif>
                                    @if ($errors->has('royalty_type'))

                                    <span class="text-danger">{{ $errors->first('royalty_type') }}</span>

                                    @endif
                                </div>
                            </div>
                         
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputroyaltyamount">Royalty</label>
                                    <input type="text" id="royalty_amount"  class="form-control" name="royalty_amount"  value="@if(isset($user['royalty_amount'])){{ $user['royalty_amount'] }}@endif"  required="" data-parsley-type="number" placeholder="Royalty Amount">

                                    @if ($errors->has('royalty_amount'))

                                    <span class="text-danger">{{ $errors->first('royalty_amount') }}</span>

                                    @endif
                                </div>
                            </div>
                          
                           
                            <!-- <div class="form-group row">

                                <label for="desc_short" class="col-md-4 col-form-label text-md-right">Desc Short</label>

                                <div class="col-md-6">

                                    <input type="text" id="desc_short" class="form-control" name="desc_short" value="@if(isset($user['desc_short'])){{ $user['desc_short'] }}@endif" required
                                        autofocus>

                                    @if ($errors->has('desc_short'))

                                    <span class="text-danger">{{ $errors->first('desc_short') }}</span>

                                    @endif

                                </div>

                            </div> -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sp_type" class="form-label">Service Type</label>
                                    <div class="d-flex align-items-center">
                                    <select class="form-select flexCheckServiceType" aria-label="Default select example" name="service_type" id="flexCheckServiceType" required>
                                   
                                            </select>
                                    </div>
                                            @if ($errors->has('service_type'))

                                                <span class="text-danger">{{ $errors->first('service_type') }}</span>

                                            @endif
                                            
                                  
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="period_city" class="form-label">Periodcity</label>
                                    <select class="form-select" aria-label="Default select example" name="period_city" id="period_city" required>
                                    <option value="none" selected disabled hidden>Select an Option</option>
                                        <option value='annual' @if(isset($users) && !empty($users->period_city)){{ $users->period_city == 'annual' ? 'selected' : '' }}@endif>Annual</option>
                                            <option value='monthly' @if(isset($users) && !empty($users->period_city)){{ $users->period_city == 'monthly' ? 'selected' : '' }}@endif>Monthy</option>
                                            <option value='quarterly' @if(isset($users) && !empty($users->period_city)){{ $users->period_city == 'quarterly' ? 'selected' : '' }}@endif>Quarterly</option>
                                            <option value='once' @if(isset($users) && !empty($users->period_city)){{ $users->period_city == 'once' ? 'selected' : '' }}@endif>Once</option>
                                            @if ($errors->has('period_city'))

                                                <span class="text-danger">{{ $errors->first('period_city') }}</span>

                                            @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampledocument">Document Name</label>
                                    <div class="d-flex align-items-center">
                                    <select name="document" class="form-select flexCheckDocument" id="flexCheckDocument"  required>
                                    </select>
                                 </div>
                                    @if ($errors->has('document'))

                                        <span class="text-danger">{{ $errors->first('document') }}</span>

                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputDesc">Short Description</label>
                                    <textarea type="text" id="desc_short"  class="form-control" name="desc_short"  value="@if(isset($user['desc_short'])){{ $user['desc_short'] }}@endif" required="" data-parsley-pattern="^[a-zA-Z\s\.]+$" placeholder="Short Description">@if(isset($user['desc_short'])){{ $user['desc_short'] }}@endif</textarea>

                                    @if ($errors->has('desc_short'))

                                    <span class="text-danger">{{ $errors->first('desc_short') }}</span>

                                    @endif
                                </div>
                            </div>
                           
                          
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputlong">Long Description</label>
                                    <textarea type="text" id="long_short"  class="form-control" rows="5" cols="80" name="long_short"  value="@if(isset($user['long_short'])){!! ($user['long_short']) !!}@endif"  required="" data-parsley-pattern="^[a-zA-Z]+$"  placeholder="long description">@if(isset($user['long_short'])){{ $user['long_short'] }}@endif</textarea>

                                    @if ($errors->has('long_short'))

                                    <span class="text-danger">{{ $errors->first('long_short') }}</span>

                                    @endif
                                </div>
                            </div>
                           
                            <!-- <div class="form-group row">

                                <label for="long_short" class="col-md-4 col-form-label text-md-right">Long Short</label>

                                <div class="col-md-6">

                                <textarea  id="long_short" class="form-control" name="long_short" value="@if(isset($user['long_short'])){{ $user['long_short'] }}@endif" required>
                                        </textarea>
                                    @if ($errors->has('long_short'))

                                    <span class="text-danger">{{ $errors->first('long_short') }}</span>

                                    @endif

                                </div>

                            </div> -->
                            
                            
                            <!-- <div class="form-group row">

                                <label for="price" class="col-md-4 col-form-label text-md-right">Price</label>

                                <div class="col-md-6">

                                    <input type="text" id="price" class="form-control" name="price" value="@if(isset($user['price'])){{ $user['price'] }}@endif" required>

                                    @if ($errors->has('price'))

                                    <span class="text-danger">{{ $errors->first('price') }}</span>

                                    @endif
                                </div>

                            </div> -->
                            
                            <!-- <div class="form-group row">

                                <label for="min_payment" class="col-md-4 col-form-label text-md-right">Minimum Payment</label>

                                <div class="col-md-6">

                                    <input type="text" id="min_payment" class="form-control" name="min_payment" value="@if(isset($user['min_payment'])){{ $user['min_payment'] }}@endif"
                                        required>

                                    @if ($errors->has('min_payment'))

                                    <span class="text-danger">{{ $errors->first('min_payment') }}</span>

                                    @endif

                                </div>

                            </div> -->
                            
                            <!-- <div class="form-group row">

                                <label for="commision_type" class="col-md-4 col-form-label text-md-right">Commision
                                    Type</label>

                                <div class="col-md-6">

                                    <span>Percent</span>
                                    <input type="radio" id="percent" data-type="percent" name="commision_type"
                                        value="percent"@if(isset($user) && !empty($user->commision_type))
                                        {{$user->commision_type=='percent' ?'checked':''}}@endif>
                                    <span>Cash</span>
                                    <input type="radio" id="cash" data-type="cash" class="data_type" name="commision_type" value="cash"@if(isset($user) && !empty($user->commision_type))
                                        {{$user->commision_type=='cash' ?'checked':''}}@endif>



                                    @if ($errors->has('commision_type'))

                                    <span class="text-danger">{{ $errors->first('commision_type') }}</span>

                                    @endif

                                </div>


                            </div> -->
                            
                            <!-- <div class="form-group row">

                                <label for="commision_amount" class="col-md-4 col-form-label text-md-right">Commision
                                    Amount</label>

                                <div class="col-md-6">

                                    <input type="text" id="commision_amount" class="form-control"
                                        name="commision_amount" value="@if(isset($user['commision_amount'])){{ $user['commision_amount'] }}@endif" required>

                                    @if ($errors->has('commision_type'))

                                    <span class="text-danger">{{ $errors->first('commision_amount') }}</span>

                                    @endif

                                </div>

                            </div> -->
                            
                            

                            <!-- <div class="form-group row">

                                <label for="type_of_service" class="col-md-4 col-form-label text-md-right">Type of
                                    Service
                                </label>

                                <div class="col-md-6">

                                    <span>Normal</span>
                                    <input type="radio" id="normal" data-type="normal" name="type_of_service" class="data_type" value="normal"@if(isset($user) && !empty($user->type_of_service))
                                        {{$user->type_of_service=='normal' ?'checked':''}}@endif>
                                    <span>Special</span>
                                    <input type="radio" id="special" data-type="special" class="data_type" name="type_of_service"
                                        value="special"@if(isset($user) && !empty($user->type_of_service))
                                        {{$user->type_of_service=='special' ?'checked':''}}@endif>

                                    @if ($errors->has('type_of_service'))

                                    <span class="text-danger">{{ $errors->first('type_of_service') }}</span>

                                    @endif

                                </div>

                            </div> --> 

                            <!-- <div class="form-group">
                            <div class="text-center">
                                    <span>Payment Required Yes</span>
                                    <input type="radio" id="yes" data-type="yes" name="payment_required" class="data_type" value="yes"@if(isset($user) && !empty($user->payment_required))
                                    {{$user->payment_required=='normal' ?'checked':''}}@endif>
                                    <span>Payment Required No</span>
                                    <input type="radio" id="no" data-type="no" class="data_type" name="payment_required" required
                                    value="no"@if(isset($user) && !empty($user->payment_required))
                                    {{$user->payment_required=='special' ?'checked':''}}@endif>

                                    @if ($errors->has('type_of_service'))

                                    <span class="text-danger">{{ $errors->first('type_of_service') }}</span>

                                    @endif

                                </div>
                            </div> -->
                            <div class="col-md-6 offset-md-4">

                                <button type="submit" class="btn btn-primary" style="margin-left:100px">

                                    Submit

                                </button>

                            </div>

                        </form>



                    </div>

                </div>

            </div>

        </div>

    </div>



    @endsection

    @section('admin-table-js2')

    <script>

        $(document).ready(function() {

           $.ajaxSetup({
            headers:
            { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

       } );
       $(document).ready(function () {  
     
   getDocumentSelect();
   getServiceTypeSelect();


   });
function getDocumentSelect(){
   $.ajax({
       url: "{{URL::to('/admin/ajax/get-document')}}",
       type: "POST",
       success:function(deme){
    
          var select='<option value="">Select Document</option>';
           for(i=0;i<deme.length;i++){
           
               select+='<option value="' + deme[i].id + '">' + deme[i].document_name + '</option>';  
           }
 
                $('.flexCheckDocument').html(select);
       }
   });
   }
   function getServiceTypeSelect(){
   $.ajax({
       url: "{{URL::to('admin/ajax/get-serviceType')}}",
       type: "POST",
       success:function(demo){
    
          var select1='<option value="">Select Service Type</option>';
           for(i=0;i<demo.length;i++){
           
               select1+='<option value="' + demo[i].id + '">' + demo[i].name + '</option>';  
           }
 
                $('.flexCheckServiceType').html(select1);
       }
   });
   }

        CKEDITOR.replace( 'long_short');
        CKEDITOR.replace( 'description');

        CKEDITOR.config.autoParagraph = false;
        $(function() {
            $('#long_short').ckeditor({
                toolbar: 'Full',
                enterMode : CKEDITOR.ENTER_BR,
                shiftEnterMode: CKEDITOR.ENTER_P
            });
            $('#description').ckeditor({
                toolbar: 'Full',
                enterMode : CKEDITOR.ENTER_BR,
                shiftEnterMode: CKEDITOR.ENTER_P
            });
        });
        CKEDITOR.editorConfig = function( config )
        {
         config.height = eval(this.element.$.rows*40) + 'px';
     };
     

     $('#form').parsley();
     $(function () {
      $('#name').keydown(function (e) {
          if (e.shiftKey || e.ctrlKey || e.altKey) {
              e.preventDefault();
          } else {
              var key = e.keyCode;
              if (!((key == 8) || (key == 32) || (key == 46) || (key >= 35 && key <= 40) || (key >= 65 && key <= 90))) {
                  e.preventDefault();
              }
          }
      });
  });
  $(function () {
  $('.sev_check').click(function(e) {
    $('.sev_check').not(this).prop('checked', false);
  });
});

</script>

@endsection