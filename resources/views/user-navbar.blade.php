@section('user-navbar')  
  <nav class="navbar navbar-expand-lg sticky-top" >
    <div class="container-fluid py-2">
      <!-- <a class="navbar-brand" href="#myPage">MoneyGain4u</a> -->
      <a class="navbar-brand" href="{{env('APP_URL')}}"><img src="{{url('uploads')}}/mg4u_logo.jpg?ver=1" class="img-fluid" style="width: 60px;max-width: 100%;"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse " id="navbarNav"> 
        <ul class="nav navbar-nav ms-auto">
          @guest 
          <li class="nav-item">
          <a class="nav-link text-white active" aria-current="page" href="{{env('APP_URL')}}"> <i class="fa fa-home"></i> HOME</a>
        </li> 
          <li class="nav-item">
            <a class="nav-link "href="{{ url('expert/spExpert') }}">PARTNER WITH US</a>
          </li>
          <!-- <li class="nav-item">
            <a class="nav-link "href="{{ url('user-registration') }}">REGISTRATION</a>
            </li>   -->
          <!-- <li class="nav-item">
          <a class="nav-link text-white" href="{{ url('login') }}">LOGIN</a>
        </li> -->
          </li>
          @else
          <li class="nav-item">
          <a class="nav-link text-white active" aria-current="page" href="{{env('APP_URL')}}"> <i class="fa fa-home"></i> HOME</a>
        </li> 
        <li class="nav-item">
          <a class="nav-link text-white active" aria-current="page" href="{{ url('/user-dashboard')}}"> <i class="fa fa-dashboard"></i> DASHBOARD</a>
        </li> 
        <li class="nav-item">
          <a class="nav-link text-white active" aria-current="page" href="{{ url('/serviceDetails')}}"> <i class="fa  fa-wrench"></i> SERVICE</a>
        </li> 
       
          <!-- <li class="nav-item">
            <a class="nav-link "href="{{ url('expert/spExpert') }}">PARTNER WITH US</a>
          </li> -->
         
          <li class="nav-item">
            <a class="nav-link text-white" href="{{ url('/user-refferal') }}">REFERRAL MANAGEMENT</a>
          </li>
          
          <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('signout') }}">LOGOUT</a>
          </li>
          @endguest 
        </ul>
      </div>
    </div>
  </nav>
@endsection('user-navbar')