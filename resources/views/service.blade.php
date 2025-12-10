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
                        <form class="row" action="{{ route('service-insert') }}" method="POST" >
                    @endif 

                            @csrf
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" id="name"  class="form-control" value="@if(isset($user['name'])){{ $user['name'] }}@endif"  data-parsley-pattern="" aria-describedby="nameHelp"  name="name" placeholder="Enter Name">
                                   

                                    @if ($errors->has('name'))

                                        <span class="text-danger">{{ $errors->first('name') }}</span>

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
                                    <label for="exampleInputprice">Price</label>
                                    <input type="text" id="price"  class="form-control" name="price"  value="@if(isset($user['price'])){{ $user['price'] }}@endif"  required="" data-parsley-type="number"   placeholder="Price">

                                    @if ($errors->has('price'))

                                        <span class="text-danger">{{ $errors->first('price') }}</span>

                                    @endif
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputDesc">Short Description</label>
                                    <input type="text" id="desc_short"  class="form-control" name="desc_short"  value="@if(isset($user['desc_short'])){{ $user['desc_short'] }}@endif" required="" data-parsley-pattern="^[a-zA-Z]+$" placeholder="Short Description">

                                    @if ($errors->has('desc_short'))

                                        <span class="text-danger">{{ $errors->first('desc_short') }}</span>

                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputminpayment">Minimum Payment</label>
                                    <input type="text" id="price"  class="form-control" name="min_payment"  value="@if(isset($user['min_payment'])){{ $user['min_payment'] }}@endif"  required="" data-parsley-type="number" data-parsley-minlength="1" placeholder="Minimum Payment">

                                    @if ($errors->has('price'))

                                        <span class="text-danger">{{ $errors->first('price') }}</span>

                                    @endif
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputcommisiontype">Commision Type</label><br>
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
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputcommisionamount">Commision Amount</label>
                                    <input type="text" id="price"  class="form-control" name="commision_amount"  value="@if(isset($user['commision_amount'])){{ $user['commision_amount'] }}@endif"  required="" data-parsley-type="number" placeholder="Commision Amount">

                                    @if ($errors->has('commision_amount'))

                                        <span class="text-danger">{{ $errors->first('commision_amount') }}</span>

                                    @endif
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputtypeofservice">Type of Service</label><br>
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


                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputlong">Long Description</label>
                                    <textarea type="text" id="long_short"  class="form-control" name="long_short"  value="@if(isset($user['long_short'])){{ $user['long_short'] }}@endif"  required="" data-parsley-pattern="^[a-zA-Z]+$" placeholder="Long Description">@if(isset($user['long_short'])){{ $user['long_short'] }}@endif</textarea>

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