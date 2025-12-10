	<nav class="navbar navbar-expand-lg sticky-top" >
		<div class="container-fluid py-2">
			<!-- <a class="navbar-brand" href="#myPage">MoneyGain4u</a> -->
			<a class="navbar-brand" href="#myPage"><img src="{{url('uploads')}}/mg4u_logo.jpg?ver=1" class="img-fluid" style="width: 60px;max-width: 100%;"></a>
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
						<a class="nav-link "href="login">REGISTRATION</a>
					</li>
					@else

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
						<a class="nav-link text-white" href="{{ route('signout') }}"><i class="fa fa-sign-out-alt"></i> Logout</a>
					</li>
					@endguest 
				</ul>
			</div>
		</div>
	</nav>