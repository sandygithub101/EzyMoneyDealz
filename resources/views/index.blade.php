<!DOCTYPE html>
<html lang="en">
<head>
	<title>MoneyGain4u</title>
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
		/* footer css */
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
p{
	text-align: justify;
}

	</style>
</head>
<body id="myPage" data-spy="scroll" data-bs-target=".navbar" data-bs-offset="60">
	<!-- vavbar start -->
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
						<a class="nav-link active" aria-current="page" href="#about">ABOUT</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#why">WHY</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#services">HOW IT WORKS ?</a>
					</li>
					<li class="nav-item">
						<a class="nav-link "href="{{ url('expert/spExpert') }}">PARTNER WITH US</a>
					</li>
					<li class="nav-item">
						<a class="nav-link "href="login">LOGIN</a>
					</li>
					@else
					<li class="nav-item">
         			 <a class="nav-link text-white active" aria-current="page" href="{{ url('/user-dashboard')}}"> <i class="fa fa-dashboard"></i> DASHBOARD</a>
        				</li> 
					<li class="nav-item">
						<a class="nav-link active" aria-current="page" href="#about">ABOUT</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#why">WHY</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#services">HOW IT WORKS ?</a>
					</li>
					<li class="nav-item">
						<a class="nav-link "href="{{ url('expert/spExpert') }}">PARTNER WITH US</a>
					</li>
					<li class="nav-item">
						<a class="nav-link text-white" href="{{ route('signout') }}"><i class="fa fa-sign-out-alt"></i> LOGOUT</a>
					</li>
					@endguest 
				</ul>
			</div>
		</div>
	</nav>
	 <!-- navbar end -->
	<div class="jumbotron text-center">
		<!-- <h1>MoneyGain4u</h1> -->
		<h1 class="mb-3" style="color: white;">Welcome to MoneyGain4u Website</h1>
		<h2 class="m-0 p-2 d-inline rounded-1" id="demo" style="color: #F36723;background-color:#fff;width:auto"></h2> 
		<br> 
		
		<!-- <h5>NEW WEBSITE LAUNCHING SOON</h5> -->
		
	</div>

	<div id="service" class="container-fluid">
		<div class="row">

			<div class="col-12 text-center mb-5">
				<h3 class="m-0 fw-bold heading-title">Our Services</h3>
			</div>

			 @for ($i = 0; $i < count($services); $i++)
			 <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 col-xxl-3 mb-3">
			 	<div class="card h-100 card-border-1 ">
					<div class="card-body position-relative">
						<div class="position-relative mb-5">
							<h6 class="card-title m-0 text-uppercase py-3">{{$services[$i]->name}}</h5>
							<p class="card-text m-0">{{$services[$i]->desc_short}}</p> 
						</div>
						<a href="services/{{$services[$i]->slug}}">
							<button class="btn btn-outline-dangerous float-end py-1" style="bottom: 0px !important;position: absolute;margin: 10px auto;right: 10px;">Know more</button>
						</a>
					 </div>
			 	</div>
			 </div>
			@endfor
		</div>
	</div>


	<div id="about" class="container-fluid">
		<div class="row">
			<div class="col-sm-8">
				<h2>About MoneyGain4u</h2><br>
				<h4 style="text-align: justify;">EZYMONEYDEALS (a Unit of Ezymoneydeals Capital Pvt. Ltd) is a group of diligent, progressive, dynamic professionals having expertise in various streams like: Direct tax, Indirect Tax, Insurance, Legal, Accounting etc. </h4><br>
				
				<p><b>EZYMONEYDEALS</b>  is a unique platform designed for providing our clients / business partners various services related to finance, insurance, legal, accounting, taxation, trademark, patent, copyright, certifications, legal and many other auxiliary services. 
				</p>
				<p>
				We provide and encourage lot of part time / full time employment to the society through our multiple business partners & exclusive networking model and creating lot of opportunities to earn money by working with us.
				</p>
				<p><b>EZYMONEYDEALS</b> emphasis on clubbing of hands, work and at the same time it endeavor incremental income of each associate & business partner.<br/> 

					<b>EZYMONEYDEALS</b> is a chain of individuals belonging from different spheres with the aim to earn money and share services with society.

					We believe to work together for long-term satisfaction as you develop, progress, and succeed.
					</p>
					<p>We also offer our business partners / clients the most practical and finest solution of their problems and keep them real time update with changing events & knowledge.<br><br>

					We have a robust AI, IT and backend infrastructure to support seamless and smooth processing of data in real time effect. The dedicated backend team remains in constant touch with clients, associates and business partners for their queries, solutions and support.</p>
				<br><button class="btn btn-default btn-lg">Get in Touch</button>
			</div>
			<div class="col-sm-4">
				<!-- <span class="glyphicon glyphicon-signal logo"></span> -->
				<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" fill="currentColor" class="bi bi-reception-4 logo" viewBox="0 0 16 16">
					<path d="M0 11.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-2zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-5zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-8zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v11a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-11z"/>
				</svg>
			</div>
		</div>
	</div>
	<div id="why" class="container-fluid bg-grey">
		<div class="row">
			<div class="col-sm-4">
				<!-- <span class="glyphicon glyphicon-globe logo"></span> -->
				<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" fill="currentColor" class="bi bi-globe-asia-australia logo" viewBox="0 0 16 16">
					<path d="m10.495 6.92 1.278-.619a.483.483 0 0 0 .126-.782c-.252-.244-.682-.139-.932.107-.23.226-.513.373-.816.53l-.102.054c-.338.178-.264.626.1.736a.476.476 0 0 0 .346-.027ZM7.741 9.808V9.78a.413.413 0 1 1 .783.183l-.22.443a.602.602 0 0 1-.12.167l-.193.185a.36.36 0 1 1-.5-.516l.112-.108a.453.453 0 0 0 .138-.326ZM5.672 12.5l.482.233A.386.386 0 1 0 6.32 12h-.416a.702.702 0 0 1-.419-.139l-.277-.206a.302.302 0 1 0-.298.52l.761.325Z"/>
					<path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0ZM1.612 10.867l.756-1.288a1 1 0 0 1 1.545-.225l1.074 1.005a.986.986 0 0 0 1.36-.011l.038-.037a.882.882 0 0 0 .26-.755c-.075-.548.37-1.033.92-1.099.728-.086 1.587-.324 1.728-.957.086-.386-.114-.83-.361-1.2-.207-.312 0-.8.374-.8.123 0 .24-.055.318-.15l.393-.474c.196-.237.491-.368.797-.403.554-.064 1.407-.277 1.583-.973.098-.391-.192-.634-.484-.88-.254-.212-.51-.426-.515-.741a6.998 6.998 0 0 1 3.425 7.692 1.015 1.015 0 0 0-.087-.063l-.316-.204a1 1 0 0 0-.977-.06l-.169.082a1 1 0 0 1-.741.051l-1.021-.329A1 1 0 0 0 11.205 9h-.165a1 1 0 0 0-.945.674l-.172.499a1 1 0 0 1-.404.514l-.802.518a1 1 0 0 0-.458.84v.455a1 1 0 0 0 1 1h.257a1 1 0 0 1 .542.16l.762.49a.998.998 0 0 0 .283.126 7.001 7.001 0 0 1-9.49-3.409Z"/>
				</svg>
			</div>
			<div class="col-sm-8">
				<h2>Our Values</h2><br>
				<h4 style="text-align: justify;"><strong>MISSION:</strong> "To create Earning & Serving platform for all and at the same time to achieve the objective of Quality services at affordable price & customer first". </h4><br>
				<p><strong>VISION:</strong> "To create Earning & Serving platform for All".</p>
			</div>
		</div>
	</div>

	<!-- <div id="services" class="container-fluid text-center">
		<h2>How It Works ?</h2>
		<h4>What we offer</h4>
		<br>
		<div class="row">
			<div class="col-sm-4">
				<i class="fa fa-star-o logo-small"></i>
				<h4>Process 1</h4>
				<p>50 questions, 30 minutes, pen-paper based exam.
				Question based on aptitude and general awareness. </p>
			</div>
			<div class="col-sm-4">
				<i class="fa fa-star-half logo-small"></i>
				<h4>Process 2</h4>
				<p>Two sub rounds to judge public speaking ability of the candidate through group discussion and personal interview
				</p>
			</div>
			<div class="col-sm-4">
				<i class="fa fa-star logo-small"></i>
				<h4>Final Process</h4>
				<p>Winners from all participating school will be invited to <b>“ZENITH Conclave “</b> and winners shall be awarded cash prizes gift hampers and participation certificate
				</p>
			</div>
		</div> -->
		<br><br>
		<!-- <div class="row">
			<div class="col-md-4">
				 <i class="glyphicon glyphicon-chevron-left logo1"></i> 
				<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" fill="currentColor" class="bi bi-chevron-right logo1" viewBox="0 0 16 16">
					<path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
				</svg>
			</div>
			<div class="col-md-8">
				<p class="m-0">In this challenging world we need to make our students ready to face it. And they need something more than just academic knowledge. Academics has a very vital role to play in students life but apart from this they need to build their overall personality and be growth ready.
					So let’s join hands and help our students think <br>
					<big><b>“ Beyond Academic Excellence “</b></big>
				</p>
			</div>
		</div>
	</div> -->

	<div id="portfolio" class="text-center bg-grey pt-5 pb-4" >
		<h2>What our PARTNER say</h2>
		<div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

			<div class="carousel-indicators mb-0 pt-4">
				<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
				<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
				<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
			</div>
			<div class="carousel-inner">
				<div class="carousel-item active">
					<!-- <div class="carousel-caption d-none d-md-block"> -->
						<h4>"Fillandfind is the best place for career counselling and many more."<br><span style="font-style:normal;">Samiulla Ansari, Student </span></h4>
						<!-- </div> -->
					</div>
					<div class="carousel-item">
						<!-- <div class="carousel-caption d-none d-md-block"> -->
							<h4>"It is a great website which helps in getting information about various institutions and helps in clearing all the doubts."<br><span style="font-style:normal;">Nitika Pandey, B.Tech. </span></h4>
							<!-- </div> -->
						</div>
						<div class="carousel-item">
							<!-- <div class="carousel-caption d-none d-md-block"> -->
								<h4>"Good job , it is beneficial for many students who want admission in best colleges."<br><span style="font-style:normal;">Manoj Patel, Student</span></h4>
								<!-- </div> -->
							</div>
						</div>

						<button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
							<!-- <span class="carousel-control-prev-icon" aria-hidden="true"></span> -->
							<svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" class="bi bi-chevron-left logo1" viewBox="0 0 16 16">
								<path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
							</svg>
						</button>
						<button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
							<!-- <span class="carousel-control-next-icon" aria-hidden="true"></span> -->
							<svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" class="bi bi-chevron-right logo1" viewBox="0 0 16 16">
								<path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
							</svg>
						</button>
					</div>
				</div>
				<!-- footer start -->
				<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 footer-column">
        <ul class="nav flex-column">
          <li class="nav-item">
            <span class="footer-title">EZYMONEYDEALS</span>
          </li>
          <li class="nav-item">
             <p>EZYMONEYDEALS (a Unit of Ezymoneydeals Capital Pvt. Ltd) is a group of diligent, progressive, dynamic professionals having expertise in various streams like: Direct tax, Indirect Tax, Insurance, Legal, Accounting etc.</p>  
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
          <!-- <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa fa-angle-double-right"></i> Why</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="fa fa-angle-double-right"></i> How it works?</a>
          </li> -->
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


			<!-- footer close -->


				<!-- <div id="contact" class="container-fluid bg-grey">
					<h2 class="text-center m-0 p-3">PARTNER WITH US</h2>
					<div class="row">
						<div class="col-sm-5">
							<p>Contact us and we'll get back to you within 24 hours.</p>
							<p><span class="glyphicon glyphicon-map-marker"></span> Kanpur, UP , India</p>
							<p><span class="glyphicon glyphicon-phone"></span> +91 723 40 40 400</p>
							<p><span class="glyphicon glyphicon-envelope"></span> <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="caa9a5a4beaba9be8aaca3a6a6aba4aeaca3a4aee4a9a5a7">[email&#160;protected]</a></p>
						</div>
						<div class="col-sm-7 ">
							 <form method="post" action="partnermail.php" class=""> -->
							<!-- <form method="post" action="#" class="">
								<div class="row">
									<div class="col-sm-6 form-group mb-3">
										<input class="form-control" id="name" name="name" placeholder="Name" type="text" required>
									</div>
									<div class="col-sm-6 form-group mb-3">
										<input class="form-control" id="email" name="email" placeholder="Email" type="email" required>
									</div>
								</div>
								<div class="row">
									<div class="col-sm-6 form-group mb-3">
										<input class="form-control" name="mobnum" placeholder="Mobile Number" type="text" required>
									</div>
									<div class="col-sm-6 form-group mb-3">
										<select class="form-control" name="why" required>
											<option>Who Are You ?</option>
											<option value="Student">Student</option>
											<option value="School">School</option>
											<option value="sponsor">Sponsor</option>
											<option value="Others">Others</option>
										</select>
									</div>
								</div>
								<textarea class="form-control mb-3" name="comment" placeholder="Comment" rows="5"></textarea><br>
								<input type="hidden" name="date" value="2023/02/07">
								<input type="hidden" name="time" value="10:52:33am">
								<input type="hidden" name="ip" value="122.160.5.38">
								<input type="hidden" name="useragent" value="Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/109.0">
								<div class="row">
									<div class="col-sm-12 form-group">
										<input name="soontype" type="hidden" value="/index.php">
										<button style="width: 30%;background-color: #F36723" class="btn btn-md center-block float-end text-white" type="submit">Send</button>
									</div>
								</div>
							</div>
						</form>
					</div> -->
				<!-- </div>  -->
			</div>
			<footer class="container-fluid text-center bg-grey">
				<a href="#myPage" title="To Top">
					<span class="glyphicon glyphicon-chevron-up"></span>
				</a> 
				<p class="float-right"><a href="http://www.tzisolutions.com/">&copy; Developed By TZi Solutions Private Limited</a></p>
			</footer>
			<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="29c23281c3414265cf337360-text/javascript">
				$(document).ready(function(){
					// Add smooth scrolling to all links in navbar + footer link
					$(".navbar a, footer a[href='#myPage']").on('click', function(event) {

						// Prevent default anchor click behavior
						event.preventDefault(); 

						// Store hash
						var hash = this.hash;

						// Using jQuery's animate() method to add smooth page scroll
						// The optional number (900) specifies the number of milliseconds it takes to scroll to the specified area
						$('html, body').animate({
							scrollTop: $(hash).offset().top
						}, 900, function(){

							// Add hash (#) to URL when done scrolling (default click behavior)
							window.location.hash = hash;
						});
					});

					// Slide in elements on scroll
					$(window).scroll(function() {
						$(".slideanim").each(function(){
							var pos = $(this).offset().top;

							var winTop = $(window).scrollTop();
							if (pos < winTop + 600) {
								$(this).addClass("slide");
							}
						});
					});
				})
			</script>

			<div class="modal  fade" id="partner" role="dialog" style="margin-top:18%;">
				<div class="modal-dialog ">

					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h3 class="modal-title"> Thank You </h3>
						</div>
						<div class="modal-body">
							<center>
								<div class="row">
									<div class="col-md-12">
										<h3>
											Thank You For Contacting Us.
										</h3>
										Please Check your registered email for details
									</div>
								</div>

							</div>
						</center>
						<div class="modal-footer">
							<button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
			</div>


			<div class="modal  fade" id="registration" role="dialog" style="margin-top:18%;">
				<div class="modal-dialog ">

					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h3 class="modal-title"> Thank You </h3>
						</div>
						<div class="modal-body">
							<center>
								<div class="row">
									<div class="col-md-12">
										<h3>
											Thank You For Subscribing Us.
										</h3>
										Please Check your registered email for details
									</div>
								</div>

							</div>
						</center>
						<div class="modal-footer">
							<button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
			</div>
			<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js" type="text/javascript"></script> 
			<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
			<script type="text/javascript">
				
// Set the date we're counting down to
				var countDownDate = new Date("august 10, 2023 15:37:25").getTime();

// Update the count down every 1 second
				var x = setInterval(function() {

  // Get today's date and time
					var now = new Date().getTime();

  // Find the distance between now and the count down date
					var distance = countDownDate - now;

  // Time calculations for days, hours, minutes and seconds
					var days = Math.floor(distance / (1000 * 60 * 60 * 24));
					var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
					var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
					var seconds = Math.floor((distance % (1000 * 60)) / 1000);

  // Output the result in an element with id="demo"
					document.getElementById("demo").innerHTML = days + "d" + hours + "h "
					+ minutes + "m " + seconds + "s ";

  // If the count down is over, write some text 
					if (distance < 0) {
						clearInterval(x);
						document.getElementById("demo").innerHTML = "EXPIRED";
					}
				}, 1000);
			</script>
			

		</body>
		</html>