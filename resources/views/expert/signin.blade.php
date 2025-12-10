@extends('expert.expert-master')
@extends('expert.expert-navbar')
@extends('expert.expert-footer')
@section('title','expert Login')
@section('content')

    <div class="container">
        <div class="row">
        <div class="col-md-6 mx-auto">
            @include('flash-message')
        </div>
        </div>
    </div> 

    <main class="login-form login-bg">
        <div class="container">
            <div class="row justify-content-center">

                <div class="log">
                    <h2 class="mb-5"> Expert Sign In </h2>
                    <form method="POST" action="{{ route('login.expert') }}" id="login_form" data-parsley-validate="">
                        @csrf
                        <div class="form-group">
                            <div class="input-cont">
                                <input type="email" id="email" class="form-control" name="email" required data-parsley-type="email" data-parsley-errors-container="#email-error"  autofocus>
                                <label><i class="fas fa-user"></i> User Email</label>
                                <div class="border1"></div>
                                <input type="hidden" name="type" value="2">
                                
                                @if ($errors->has('email'))
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <div id="email-error"></div>
                        </div>
                       
                        <div class="form-group">
                            <div class="input-cont">
                                <input type="password" id="password" class="form-control" name="password" required data-parsley-errors-container="#password-error">
                                <label><i class="fas fa-lock"></i> Password</label>
                                <div class="border2"></div> 

                                @if ($errors->has('password'))
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                                <!-- <label>Show password:</label>
                                <input type="checkbox" id="show-password"> -->
                            </div>
                            <div id="password-error"></div>
                        </div>
                        <div class="form-group invisible">
                            <span class="check">
                                <input type="checkbox" name="remember"> 
                                <label> Remember Me </label>
                            </span>
                        </div>

                        <div class="form-group ">
                            <a class="text-decoration-none text-dark" href="{{ url('/expert/expert-forget-password') }}">Forgot Password ?</a> 
                            
                            @if (Route::has('password.request'))
                            <a style="text-decoration: none;" class="btn btn-link float-right" href="{{ route('expertforgetPasswordIndex') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                            @endif 
                        </div>

                        <div class="form-group my-2"> 
                            <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}"></div>
                            @if ($errors->has('g-recaptcha-response'))
                                <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                            @endif
                        </div>  
                        
                        <div class="clear"></div>

                        <div class="form-group">
                            <input class="mb-5" type="submit" value="Sign In">
                        </div>
                        

                        <div class="text-center">
                            <strong style="color:black">If haven't account ? <span><a href="{{ url('expert/spExpert') }}" class="signup m-0 fs-6">Sign Up</a></span></strong>
                        </div>

                    </form>
                   
                </div>
            </div>

            <!-- <div class="col-md-4">
                <div class="card">
                    <h3 class="card-header text-center">Expert Login</h3>
                    <div class="card-body">
                        <form method="POST" action="{{ route('login.expert') }}" id="login_form" data-parsley-validate="">
                            @csrf
                            <div class="form-group mb-3">
                                <input type="text" placeholder="Email" id="email" class="form-control" name="email" required data-parsley-type="email"
                                    autofocus>
                                @if ($errors->has('email'))
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <input type="hidden" name="type" value="2">
                            <div class="form-group mb-3">
                                <input type="password" placeholder="Password" id="password" class="form-control" name="password" required> 
                                @if ($errors->has('password'))
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                                <label>Show password:</label>
                                <input type="checkbox" id="show-password">
                            </div>
                            <div class="form-group mb-3 d-none">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="remember"> Remember Me
                                    </label>
                                </div>
                            </div>
                                    <div class="form-group mb-3"> 
                                        <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}"></div>
                                        @if ($errors->has('g-recaptcha-response'))
                                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                        @endif
                                    </div>  

                            <div class="d-grid mx-auto">
                                <button type="submit" class="btn btn-dark btn-block">Signin</button>
                            </div>
                            <div class="text-center">
                                <div class='border-bottom'><span style="color:black"><a href="{{ url('/expert/expert-forget-password') }}" style="text-decoration:none;color:blue">Forgot Password ?</a></span></div>
                            </div>
                             @if (Route::has('password.request'))
                             <a style="text-decoration: none;" class="btn btn-link float-right" href="{{ route('expertforgetPasswordIndex') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                            @endif 
                            <div class="text-center">
                            <strong style="color:black">First Time User ? <span><a href="{{ url('expert/spExpert') }}" class="signup">Sign Up</a></span></strong>
                        </div>
                        </div>
                       
                        </form>
                    </div>
                </div>
            </div> -->

        </div>
    </div>
</main>
@section('expertloginJs') 

<script type="text/javascript">

    $('#login_form').parsley();

    $(document).ready(function() {
        $('#show-password').click(function() {
            if($(this).is(':checked')) {
                $('#password').attr('type', 'text');
            } else {
                $('#password').attr('type', 'password');
            }
        });
    });

</script>
@stop
@endsection