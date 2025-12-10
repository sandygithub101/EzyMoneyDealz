@extends('user.user-master')
@extends('user.user-navbar')
@extends('user.user-footer')
@section('title','User Registration')
@section('content')
<div class="container-fluid">
<div class="row">
<main class="signup-form my-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <h3 class="card-header text-center">User Signup</h3>
                    <div class="card-body"> 
                        <form action="" id="registartion_form" method="POST" data-parsley-validate>
                            @csrf
                            <div class="form-group mb-3">
                                <input type="text" placeholder="Enter Name Here" id="name" class="form-control" name="name" data-parsley-pattern="^[a-zA-Z]+$" data-parsley-trigger="foucsout" data-parsley-trigger="keyup"
                                    required autofocus>
                                @if ($errors->has('name'))
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" placeholder="Enter Email-id Here" id="email_address" class="form-control" data-parsley-type="email" data-parsley-trigger="foucsout" data-parsley-checkemail data-parsley-checkemail-message="Email Address already exist" 
                                    autofocus>
                                    name="email" required autofocus>
                                @if ($errors->has('email'))
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" placeholder="Enter Mobile Number Here" id="phone_number" class="form-control" data-parsley-pattern="^(\+91[\-\s]?)?[0]?(91)?[6789]\d{9}$" data-parsley-trigger="foucsout"
                                    name="phone_number" required autofocus>
                                @if ($errors->has('phone_number'))
                                <span class="text-danger">{{ $errors->first('phone_number') }}</span>
                                @endif
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" placeholder="Enter Password Here" id="password" class="form-control" data-parsley-trigger="foucsout"
                                    name="password" required  data-parsley-minlength="8"
                                        data-parsley-errors-container=".errorspannewpassinput"
                                        data-parsley-required-message="Please enter your new password."
                                        data-parsley-uppercase="1"
                                        data-parsley-lowercase="1"
                                        data-parsley-number="1"
                                        data-parsley-special="1"
                                        data-parsley-required />
                                    <span class="errorspannewpassinput"></span>>
                                @if ($errors->has('password'))
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                                @endif
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" placeholder="Enter Refferal Code Here" id="refferal_code" class="form-control" data-parsley-pattern="" data-parsley-trigger="foucsout"
                                    name="refferal_code" required autofocus>
                                @if ($errors->has('refferal_code'))
                                <span class="text-danger">{{ $errors->first('refferal_code') }}</span>
                                @endif
                            </div>
                            <div class="form-group mb-3">
                                <div class="checkbox">
                                    <label><input type="checkbox" name="remember"> Remember Me</label>
                                </div>
                            </div>
                            <div class="d-grid mx-auto"> 
                                <button type="submit" class="btn btn-dark btn-block">Sign up</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</div>
</div>
@section('userRegistrationJsFile')
<script type="text/javascript">
    $(document).ready(()=>{
        // alert('hgfh');
    })
   
     $('#registartion_form').parsley();
    //  $('#email_address').parsley();

    //  window.ParsleyValidator('checkemail',{
    //     validateString:function()
    //  });
     window.Parsley.addValidator('uppercase', {
  requirementType: 'number',
  validateString: function(value, requirement) {
    var uppercases = value.match(/[A-Z]/g) || [];
    return uppercases.length >= requirement;
  },
  messages: {
    en: 'Your password must contain at least (%s) uppercase letter.'
  }
});

//has lowercase
window.Parsley.addValidator('lowercase', {
  requirementType: 'number',
  validateString: function(value, requirement) {
    var lowecases = value.match(/[a-z]/g) || [];
    return lowecases.length >= requirement;
  },
  messages: {
    en: 'Your password must contain at least (%s) lowercase letter.'
  }
});

//has number
window.Parsley.addValidator('number', {
  requirementType: 'number',
  validateString: function(value, requirement) {
    var numbers = value.match(/[0-9]/g) || [];
    return numbers.length >= requirement;
  },
  messages: {
    en: 'Your password must contain at least (%s) number.'
  }
});

//has special char
window.Parsley.addValidator('special', {
  requirementType: 'number',
  validateString: function(value, requirement) {
    var specials = value.match(/[^a-zA-Z0-9]/g) || [];
    return specials.length >= requirement;
  },
  messages: {
    en: 'Your password must contain at least (%s) special characters.'
  }
});

</script>
@stop
@endsection