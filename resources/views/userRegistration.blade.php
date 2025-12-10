@extends('user-master')
@extends('user-navbar')
@extends('user-footer')
@section('title','User Login')
@section('content')
@if($message = Session::get('success'))
<div class="alert alert-info">
    {{$message}}
</div>
@endif


  <div class="login-bg">
      <div class="container pt-5 pb-5">

          <div class="row justify-content-center align-items-center">

              <div class="col-md-12 mx-auto my-4 log" style="width:34rem;">

                  <div class="card rounded-0 border-0">

                      <h2 class="text-center mb-5">User Registration</h2>

                      <div class="card-body">

                          <form class="row" action="{{route('user-insert')}}" method="POST" data-parsley-validate="" id="user_registration">

                              @csrf
                              <div class="col-12 col-md-6 mb-3">
                                  <div class="form-group">
                                    <div class="input-cont">
                                      <input type="text" id="name"  class="form-control" value="" required name="name" data-parsley-pattern="[a-zA-Z]+$" data-parsley-errors-container="#name-error">

                                      <label><i class="fas fa-user"></i> Name</label>
                                      <div class="border1"></div>

                                      @if ($errors->has('name'))
                                          <span class="text-danger">{{ $errors->first('name') }}</span>
                                      @endif

                                    </div>
                                    <div id="name-error"></div>
                                  </div>
                              </div>


                              <div class="col-12 col-md-6 mb-3">
                                  <div class="form-group">
                                    <div class="input-cont">
                                      <input type="tel" id="phone" data-parsley-errors-container="#phone-error"  class="form-control" name="phone"  value="" data-parsley-pattern="^(\+91[\-\s]?)?[0]?(91)?[6789]\d{9}$"  data-parsley-type="number" required>

                                      <label><i class="fas fa-phone-alt"></i> Phone Number</label>
                                      <div class="border1"></div>
                                          
                                      @if ($errors->has('phone'))
                                          <span class="text-danger">{{ $errors->first('phone') }}</span>
                                      @endif

                                    </div>
                                    <div id="phone-error"></div>
                                  </div>
                              </div>

                              <div class="col-12 col-md-6 mb-3">
                                  <div class="form-group">
                                  <div class="input-cont">
                                     
                                      <input type="email" id="email" data-parsley-errors-container="#email-error" class="form-control" name="email"  value="" required   data-parsley-required="true" data-parsley-type="email">
                                      <label><i class="fas fa-envelope"></i> Email</label>
                                      <div class="border1"></div>

                                      @if ($errors->has('email'))
                                          <span class="text-danger">{{ $errors->first('email') }}</span>
                                      @endif

                                    </div>
                                  </div>
                                  <div id="email-error"></div>
                              </div>

              
                              <div class="col-12 col-md-6 mb-3">
                                  <div class="form-group">                              
                                    <div class="input-cont">
                                      <input type="password" id="password" data-parsley-errors-container="#password-error" class="form-control" name="password"  value="" required   data-parsley-minlength="8"
                                          data-parsley-errors-container=".errorspannewpassinput"
                                          data-parsley-required-message="Please enter your new password."
                                          data-parsley-uppercase="1"
                                          data-parsley-lowercase="1"
                                          data-parsley-number="1"
                                          data-parsley-special="1">

                                          <label><i class="fas fa-lock"></i> Password</label>
                                          <div class="border1"></div>


                                          <span class="errorspannewpassinput"></span>
                                          @if ($errors->has('password'))
                                              <span class="text-danger">{{ $errors->first('password') }}</span>
                                          @endif

                                     
                                      <!--  <label>Show password:</label>
                                      <input type="checkbox" id="show-password"> -->
                                    </div>
                                    <div id="password-error"></div>
                                  </div>
                              </div>
                             
                              <input type="hidden" id="referral_code"  class="form-control" name="referral_code"  value="" required  placeholder="Enter Referral Code"  data-parsley-required="true" readonly>

                              @if ($errors->has('refferal_code'))
                                  <span class="text-danger">{{ $errors->first('refferal_code') }}</span>
                               @endif
                                  
                              <div class="col-md-12 text-center mb-5 mt-3">
                                <div class="form-group"> 
                                    <input class="mb-2" type="submit" value="Register">
                                </div>
                                  <!-- <button type="submit" class="btn btn-primary btn-sm px-2">
                                      Submit
                                  </button> -->
                              </div>

                              <div class="text-center">
                                <strong style="color:black">If Already Signed Up ? <span><a href="{{ url('login') }}" class="signup m-0 fs-6">Sign In</a></span></strong>
                              </div>

                          </form>



                      </div>

                  </div>

              </div>

          </div>

      </div>
  </div>

  @section('userRegistrationJsFile') 


<script type="text/javascript">


  $(document).ready(function () {  
      GetUserId();
      });
      function GetUserId() {
        var text = "";
        var possible = "0123456789";

        for( var i=0; i < 8; i++ )
            text += possible.charAt(Math.floor(Math.random() * possible.length));
        $('#referral_code').val(`EZYUS-${text}`);
    }



          $('#user_registration').parsley();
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

  var mob = /^[1-9]{1}[0-9]{9}$/;
          var currentValue = $("#inputMobile").val();
          if(mob.test(currentValue) == false && currentValue != 10){
              $("p").html("Invalid mobile number").addClass("error").show().fadeOut(1000);
          } else{
              $("p").html("Valid mobile number").addClass("success").show().fadeOut(1000);
          }
          event.preventDefault();
      
  $(document).ready(function() {
    $('#show-password').click(function() {
      if($(this).is(':checked')) {
        $('#password').attr('type', 'text');
      } else {
        $('#password').attr('type', 'password');
      }
    });
  });
  $(document).ready(function() {
    $('#input-field').click(function() {
      $('#input-field1').show();
    });
  });

</script>

@stop
@endsection