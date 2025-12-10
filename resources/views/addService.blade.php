@extends('layout')
@section('content')
@if($message = Session::get('success'))
<div class="alert alert-info">
    {{$message}}
</div>
@endif
<main class="add-service">
    <div class="cotainer">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">addService</div>
                    <div class="row">

                        <div class="col-lg-12 margin-tb">

                            <div class="pull-left">

                                <a class="btn btn-success" href="">+Add new service</a>

                            </div>

                        </div>

                    </div>


                    <div class="card-body">



                        <form action="{{ route('addservice') }}" method="POST">

                            @csrf
                            <div class="form-group row">

                                <label for="name" class="col-md-4 col-form-label text-md-right">Name</label>

                                <div class="col-md-6">

                                    <input type="text" id="name" class="form-control" name="name"
                                        value="@if(isset($users['name'])){{ $users['name'] }}@endif" required>

                                    @if ($errors->has('name'))

                                    <span class="text-danger">{{ $errors->first('name') }}</span>

                                    @endif

                                </div>

                            </div>

                            <div class="form-group row">

                                <label for="email" class="col-md-4 col-form-label text-md-right">Email</label>

                                <div class="col-md-6">

                                    <input type="email" id="email" class="form-control" name="email"
                                        value="@if(isset($users['email'])){{ $users['email'] }}@endif" required
                                        autofocus>

                                    @if ($errors->has('email'))

                                    <span class="text-danger">{{ $errors->first('email') }}</span>

                                    @endif

                                </div>

                            </div>



                            <div class="form-group row">

                                <label for="phone_number" class="col-md-4 col-form-label text-md-right">Phone
                                    Number</label>

                                <div class="col-md-6">

                                    <input type="tel" id="phone_number" class="form-control" name="phone_number"
                                        value="@if(isset($users['phone_number'])){{ $users['phone_number'] }}@endif"
                                        required>

                                    @if ($errors->has('phone_number'))

                                    <span class="text-danger">{{ $errors->first('phone_number') }}</span>

                                    @endif

                                </div>
                                <input type="hidden" id="spExpert_id" class="form-control" name="spExpert_id"
                                    value="$users['spExpert_id']" required>

                            </div>



                            <div class="col-md-6 offset-md-4">

                                <button type="submit" class="btn btn-primary">

                                    Submit

                                </button>

                            </div>

                        </form>



                    </div>

                </div>

            </div>

        </div>

    </div>

</main>

@endsection