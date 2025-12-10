<!DOCTYPE html>
<html lang="en">
<head>
	<title>Service</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
	<link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" type="text/css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.css" rel="stylesheet" type="text/css">
	<link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet" type="text/css">
	<style>
		body {
			font: 400 15px Lato, sans-serif;
			line-height: 1.8;
			color: #818181;
		}
		h2 {
			font-size: 24px;
			text-transform: uppercase;
			color: #303030;
			font-weight: 600;
			margin-bottom: 30px;
		}
		h4 {
			font-size: 19px;
			line-height: 1.375em;
			color: #303030;
			font-weight: 400;
			margin-bottom: 30px;
		} 
		
		.btn-outline-dangerous{
			border: 1px solid #F36723!important;
			color: #fff!important;
			background-color: #F36723!important;
		}
		.btn-outline-dangerous:hover{
			color: #000!important;
			background-color: #fff!important;
		}

		.card-border-1{
			border: 1px solid #F36723!important;
		}

		.heading-title{
			color: #F36723!important;
		}

		.jumbotron {
			background-color: #f36723;
			color: #fff;
			padding: 100px 25px;
			font-family: Montserrat, sans-serif;
		}
		.container-fluid {
			padding: 60px 50px;
		}
		.bg-grey {
			background-color: #f6f6f6;
		}
		.logo-small {
			color: #f36723;
			font-size: 50px;
		}
		.logo {
			color: #f36723;
			font-size: 200px;
		}

		.logo1 {
			color: #f36723;
			font-size: 500px;
		}
		.thumbnail {
			padding: 0 0 15px 0;
			border: none;
			border-radius: 0;
		}
		.thumbnail img {
			width: 100%;
			height: 100%;
			margin-bottom: 10px;
		}
		.carousel-control.right, .carousel-control.left {
			background-image: none;
			color: #f36723;
		}
		.carousel-indicators li {
			border-color: #f36723;
		}
		.carousel-indicators li.active {
			background-color: #f36723;
		}
		.item h4 {
			font-size: 19px;
			line-height: 1.375em;
			font-weight: 400;
			font-style: italic;
			margin: 70px 0;
		}
		.item span {
			font-style: normal;
		}
		.panel {
			border: 1px solid #f36723; 
			border-radius:0 !important;
			transition: box-shadow 0.5s;
		}
		.panel:hover {
			box-shadow: 5px 0px 40px rgba(0,0,0, .2);
		}
		.panel-footer .btn:hover {
			border: 1px solid #f36723;
			background-color: #fff !important;
			color: #f36723;
		}
		.panel-heading {
			color: #fff !important;
			background-color: #f36723 !important;
			padding: 25px;
			border-bottom: 1px solid transparent;
			border-top-left-radius: 0px;
			border-top-right-radius: 0px;
			border-bottom-left-radius: 0px;
			border-bottom-right-radius: 0px;
		}
		.panel-footer {
			background-color: white !important;
		}
		.panel-footer h3 {
			font-size: 32px;
		}
		.panel-footer h4 {
			color: #aaa;
			font-size: 14px;
		}
		.panel-footer .btn {
			margin: 15px 0;
			background-color: #f36723;
			color: #fff;
		}
		.navbar {
			margin-bottom: 0;
			background-color: #f36723;
			z-index: 9999;
			border: 0;
			font-size: 12px !important;
			line-height: 1.42857143 !important;
			letter-spacing: 4px;
			border-radius: 0;
			font-family: Montserrat, sans-serif;
		}
		.navbar li a, .navbar .navbar-brand {
			color: #fff !important;
		}
		.navbar-nav li a:hover, .navbar-nav li.active a {
			color: #f36723 !important;
			background-color: #fff !important;
		}
		.navbar-default .navbar-toggle {
			border-color: transparent;
			color: #fff !important;
		}
		footer .glyphicon {
			font-size: 20px;
			margin-bottom: 20px;
			color: #f36723;
		}

		#myCarousel button.active{
			color: #F36723!important;
			background-color: #F36723!important;
		}

		.slideanim {visibility:hidden;}
		.slide {
			animation-name: slide;
			-webkit-animation-name: slide;
			animation-duration: 1s;
			-webkit-animation-duration: 1s;
			visibility: visible;
		}
        
		@keyframes slide {
			0% {
				opacity: 0;
				-webkit-transform: translateY(70%);
			} 
			100% {
				opacity: 1;
				-webkit-transform: translateY(0%);
			}
		}
		@-webkit-keyframes slide {
			0% {
				opacity: 0;
				-webkit-transform: translateY(70%);
			} 
			100% {
				opacity: 1;
				-webkit-transform: translateY(0%);
			}
		}
		@media screen and (max-width: 768px) {
			.col-sm-4 {
				text-align: center;
				margin: 25px 0;
			}
			.btn-lg {
				width: 100%;
				margin-bottom: 35px;
			}
		}
		@media screen and (max-width: 480px) {
			.logo {
				font-size: 150px;
			}
		}

        /* .parallex{
            width: 100px;
            max-height: 300px;
            height: 100%;
        } */

        .parallex{
            width: 100%;
            min-height: 240px;
            /* max-height: 500px; */
             height:100%;
            background-color: bisque;

            /* Create the parallax scrolling effect */
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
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

</head>
<body id="myPage" data-spy="scroll" data-bs-target=".navbar" data-bs-offset="60">
	<nav class="navbar navbar-expand-lg sticky-top" >
		<div class="container-fluid py-2">
			<a class="navbar-brand" href="/">MoneyGain4u</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse " id="navbarNav"> 
				<ul class="nav navbar-nav ms-auto">
					@guest
					<li class="nav-item">
          			<a class="nav-link text-white active" aria-current="page" href="{{env('APP_URL')}}"> <i class="fa fa-home"></i> HOME</a>
      					  </li> 
					<!-- <li class="nav-item">
						<a class="nav-link active" aria-current="page" href="#about">ABOUT</a>
					</li> -->
					<!-- <li class="nav-item">
						<a class="nav-link" href="#why">WHY</a>
					</li> -->
					<!-- <li class="nav-item">
						<a class="nav-link" href="#services">HOW IT WORKS ?</a>
					</li> -->
					<li class="nav-item">
						<a class="nav-link "href="{{ url('expert/spExpert') }}">PARTNER WITH US</a>
					</li>
					<li class="nav-item">
						<a class="nav-link "href="{{ url('user-registration') }}">REGISTRATION</a>
					</li>
					@else

					<!-- <li class="nav-item">
						<a class="nav-link active" aria-current="page" href="#about">ABOUT</a>
					</li> -->
					<!-- <li class="nav-item">
						<a class="nav-link" href="#why">WHY</a>
					</li> -->
					<!-- <li class="nav-item">
						<a class="nav-link" href="#services">HOW IT WORKS ?</a>
					</li> -->
					<li class="nav-item">
						<a class="nav-link "href="{{ url('expert/spExpert') }}">PARTNER WITH US</a>
					</li>
					<li class="nav-item">
						<a class="nav-link text-white" href="{{ route('signout') }}"><i class="fa fa-sign-out-alt"></i> Logout</a>
					</li>
					@endguest 
				</ul>
			</div>
		</div>
	</nav>

											<div class="parallex">
											<div class="text-center pt-5">
												<div class="pt-5">
												<h1 class="text-center" style="color:black;">{{$servicesData->name}}</h1>
												<p  class="text-center"  style="color:black;">{{$servicesData->desc_short}}</p>
												</div>
											</div>
											</div>
											<div class="container mt-5 mb-5">
												<div class="row">
													<div class="col-12 text-center">
														<div class="card">
															<div class="card-body" style="color:black">
																<p class="text-muted">{!! $servicesData->long_short !!}</p>
															</div>
														</div>
													</div>
												</div>
											</div>
                                                
                                          






                                        
<!-- <footer class="container-fluid text-center bg-grey">
				<a href="#myPage" title="To Top">
					<span class="glyphicon glyphicon-chevron-up"></span>
				</a> 
				<p class="float-right"><a href="http://www.tzisolutions.com/">&copy; Developed By TZi Solutions Private Limited</a></p>
			</footer>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js" type="text/javascript"></script> 
			<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script> -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 footer-column">
        <ul class="nav flex-column">
          <li class="nav-item">
            <span class="footer-title">MoneyGain4U</span>
          </li>
          <li class="nav-item">
             <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>  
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
<div class="container-fluid text-center bg-grey">
				<a href="#myPage" title="To Top">
					<span class="glyphicon glyphicon-chevron-up"></span>
				</a> 
				<p class="float-right"><a href="http://www.tzisolutions.com/">&copy; Developed By TZi Solutions Private Limited</a></p>
			</footer>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js" type="text/javascript"></script> 
			<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

</div>
    </body>
    </html>