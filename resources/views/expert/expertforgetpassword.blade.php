@extends('expert.expert-master')
@extends('expert.expert-navbar')
@extends('expert.expert-footer')
@section('title','expert Login')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-6 mx-auto">
                @if (Session::has('message'))
                    <div class="alert alert-success" role="alert">
                        {{ Session::get('message') }}
                    </div>
                @endif
            </div>
        </div>
    </div> 

    <main class="forget-form login-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="log">
                    <h2 class="mb-5"> Forget Password </h2>
                    <form action="{{ route('expertforgetPasswordInsert') }}" method="POST" data-parsley-validate="">
                        @csrf
                        <div class="form-group">
                            <div class="input-cont">
                                <input type="email" id="email_address" class="form-control" data-parsley-errors-container="#email-error" name="email" required autofocus>
                                <label><i class="fa fa-user"></i> Expert E-Mail</label>
                                <div class="border1"></div>
                            </div>
                            @if ($errors->has('email'))
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            @endif

                            <div id="email-error"></div>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn-send-link">
                                Send  Link
                            </button>
                        </div>
                    </form>   
                </div>
            </div>
        </div>
    </main>

@endsection