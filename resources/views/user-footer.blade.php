@section('user-footer') 
<style>
  .theme-black-color1{
    background-color:#f36723!important
  }


  a {
  color: #6c757d;
}

a:hover {
  color: #fec503;
  text-decoration: none;
}

::selection {
  background: #fec503;
  text-shadow: none;
}

footer {
  padding: 2rem 0;
  background-color: #f36723;
}

.footer-column:not(:first-child) {
  padding-top: 2rem;
}
@media (min-width: 768px) {
  .footer-column:not(:first-child) {
    padding-top: 0rem;
  }
}

.footer-column {
  text-align: center;
}
.footer-column .nav-item .nav-link {
  padding: 0.1rem 0;
}
.footer-column .nav-link {
color: #fff!important;
}

.footer-column .nav-item {
color: #fff!important;
}

.footer-column .nav-item span.nav-link {
  color: #6c757d;
}
.footer-column .nav-item span.footer-title {
  font-size: 14px;
  font-weight: 700;
  color: #fff;
  text-transform: uppercase;
}
.footer-column .nav-item .fas {
  margin-right: 0.5rem;
}
.footer-column ul {
  display: inline-block;
}
@media (min-width: 768px) {
  .footer-column ul {
    text-align: left;
  }
}

ul.social-buttons {
  margin-bottom: 0;
}

ul.social-buttons li a:active,
ul.social-buttons li a:focus,
ul.social-buttons li a:hover {
/*  background-color: #fec503;*/
}

ul.social-buttons li a {
  font-size: 20px;
  line-height: 40px;
  display: block;
  width: 40px;
  height: 40px;
  -webkit-transition: all 0.3s;
  -moz-transition: all 0.3s;
  transition: all 0.3s;
  color: #fff;
  border-radius: 100%;
  outline: 0;
/*  background-color: #1a1d20;*/
}

footer .quick-links {
  font-size: 90%;
  line-height: 40px;
  margin-bottom: 0;
  text-transform: none;
  font-family: Montserrat, "Helvetica Neue", Helvetica, Arial, sans-serif;
}

.copyright {
  color: white;
}

.fa-ellipsis-h {
  color: white;
  padding: 2rem 0;
}
</style>
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 footer-column">
        <ul class="nav flex-column">
          <li class="nav-item">
            <span class="footer-title">MoneyGain4U</span>
          </li>
          <li class="nav-item">
             <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</span>  
          </li> 
        </ul>
      </div>
      <div class="col-md-4 footer-column">
        <ul class="nav flex-column">
          <li class="nav-item">
            <span class="footer-title">Company</span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa fa-angle-double-right"></i> About us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa fa-angle-double-right"></i> Why</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa fa-angle-double-right"></i> How it works?</a>
          </li>
        </ul>
      </div>
      <div class="col-md-4 footer-column">
        <ul class="nav flex-column">
          <li class="nav-item">
            <span class="footer-title">Contact & Support</span>
          </li>
          <li class="nav-item">
            <span class="nav-link"><i class="fa fa-phone"></i> +91 723 40 40 400</span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa fa-envelope"></i> contact@fillandfind.com</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa fa-map-marker"></i> Kanpur, UP , India</a>
          </li> 
        </ul>
      </div>
    </div>
</footer>
<div style="background-color: #fff;" class="text-center"> 
      <!-- <div class="text-center"><i class="fa fa-ellipsis-h"></i></div> -->
    
    <div class="row text-center">
      <div class="col-md-4">
        <span>Copyright &copy; <script>document.write(new Date().getFullYear())</script> MoneyGain4u 
        </span>
         <p style="font-size: 11px;">Developed By <a href="https://www.tzisolutions.com/">TZi Solutions Private Limited</a></p>
      </div>
      <div class="col-md-4">
     <!--    <ul class="list-inline social-buttons">
          <li class="list-inline-item">
            <a href="#">
            <img src="{{url('uploads')}}/youtube-48.png">
          </a>
          </li>
          <li class="list-inline-item">
            <a href="#">
           <img src="{{url('uploads')}}/facebook-48.png">
          </a>
          </li>
          <li class="list-inline-item">
            <a href="#">
             <img src="{{url('uploads')}}/twitter-48.png">
          </a>
          </li>
        </ul> -->
      </div>
      <div class="col-md-4 ">
        <ul class="list-inline quick-links">
          <li class="list-inline-item">
            <a href="#">Privacy Policy</a>
          </li>
          <li class="list-inline-item">
            <a href="#">Terms of Use</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
    </div>
@endsection('user-footer')