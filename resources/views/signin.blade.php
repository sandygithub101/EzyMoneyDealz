@extends('user-master')
@extends('user-navbar')
@extends('user-footer')
@section('title','User Login')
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
                    <h2 class="mb-5"> Sign In </h2>
                    <form method="POST" action="{{ route('user-login') }}" id="login_form" data-parsley-validate="">
                    @csrf 
                    <div class="form-group">
                        <div class="input-cont">
                            <input type="text" id="email" class="form-control" name="email" required data-parsley-type="email"  data-parsley-errors-container="#email-error"  data-parsley-checkemail-message="Email Address already exist" autofocus>
                            <label><i class="fas fa-user"></i> User Email</label>
                            <div class="border1"></div>
                            <input type="hidden" name="user_type" value="2">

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
                            <input type="hidden" name="type" value="0">

                            @if ($errors->has('password'))
                            <span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
                        </div>
                        <div id="password-error"></div>
                    </div>

                    <div class="form-group d-none">
                        <input class="ms-5" type="checkbox" id="show-password">
                        <label>Show password:</label>
                    </div>
                    <div class="form-group invisible">
                        <span class="check">
                            <input type="checkbox"> <label>Remember Me</label>
                        </span>
                    </div>
                    <div class="form-group">
                        <div class='forget'>
                            <a class="text-decoration-none text-dark" href="{{ route('forget.password.get') }}">
                                Forgot Password ?
                            </a>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('forgetPasswordIndex') }}">{{ __('Forgot Your Password?') }}</a>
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
                        <strong style="color:black">If haven't account ? <span><a href="{{ url('user-registration') }}" class="signup m-0 fs-6">Sign Up</a></span></strong>
                    </div>

                    </form>
                </div>

                <!-- <div class="col-md-4">
                    <div class="card">
                        <h3 class="card-header text-center">User Login</h3>
                        <div class="card-body">
                            <form method="POST" action="{{ route('user-login') }}" id="login_form" data-parsley-validate="">
                                @csrf
                                <div class="form-group mb-3">
                                    <input type="text" placeholder="Email" id="email" class="form-control" name="email" required data-parsley-type="email" data-parsley-trigger="foucsout"  data-parsley-trigger="keyup" data-parsley-checkemail data-parsley-checkemail-message="Email Address already exist" 
                                        autofocus>
                                    @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>
                                <input type="hidden" name="user_type" value="2">
                                <div class="form-group mb-3">
                                    <input type="password" placeholder="Password" id="password" class="form-control" name="password" required data-parsley-trigger="foucsout" data-parsley-trigger="keyup">
                                    <input type="hidden" name="type" value="0">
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
                                    <button type="submit" class="btn btn-dark btn-block">Sign In</button>
                                </div>
                                <div class="text-center">
                                    <div class='border-bottom forget'><span style="color:black"><a href="{{ route('forget.password.get') }}" style="text-decoration:none;color:blue">Forgot Password ?</a></span></div>
                                </div>
                                <div class="text-center">
                                @if (Route::has('password.request'))
                                <a style="text-decoration: none;" class="btn btn-link float-right" href="{{ route('forgetPasswordIndex') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                                @endif 
                                <div class="text-center">
                                <strong style="color:black">First Time User ? <span><a href="{{ url('user-registration') }}" class="signup">Sign Up</a></span></strong>
                            </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>
    </main>
@section('userloginJs') 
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