	<!DOCTYPE html>
	<html lang="zxx" class="no-js">
	<head>
		<!-- Mobile Specific Meta -->
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- Favicon-->
		<link rel="shortcut icon" href="img/fav.png">
		<!-- Author Meta -->
		<meta name="author" content="colorlib">
		<!-- Meta Description -->
		<meta name="description" content="">
		<!-- Meta Keyword -->
		<meta name="keywords" content="">
		<!-- meta character set -->
		<meta charset="UTF-8">
		<!-- Site Title -->
		<title>
           Calandrier scolaire
        </title>

			<!--
			CSS
			============================================= -->
			 <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
            <link rel="stylesheet" href="{{asset('assets/educ/css/linearicons.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/font-awesome.min.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/bootstrap.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/magnific-popup.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/nice-select.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/animate.min.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/owl.carousel.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/jquery-ui.css')}}">
            <link rel="stylesheet" href="{{asset('assets/educ/css/main.css')}}">
		</head>
		<body>	
		@include('Home/contenu/Header-page')
			<!-- start banner Area -->
			<section class="banner-area relative about-banner" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Calendrier scolaire année 2026-2027		
							</h1>	
							<p class="text-white link-nav"><a href="{{ route('accueil.index')}}">Page d'accueil </a>  <span class="lnr lnr-arrow-right"></span>  <a href="contact.html"> Contact Us</a></p>
						</div>	
					</div>
				</div>
			</section>
			<!-- End banner Area -->				  
            <h1 class="pt-5 pb-5 text-center text-info">


                Notre Canlendrier scolaire



            </h1>

		@include('Home/contenu/Footer-page')
        <!-- Scripts -->
        <script src="{{asset('assets/educ/js/vendor/jquery-2.2.4.min.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
        <script src="{{asset('assets/educ/js/vendor/bootstrap.min.js')}}"></script>
        <script src="{{asset('assets/educ/js/easing.min.js')}}"></script>
        <script src="{{asset('assets/educ/js/superfish.min.js')}}"></script>
        <script src="{{asset('assets/educ/js/jquery.ajaxchimp.min.js')}}"></script>
        <script src="{{asset('assets/educ/js/jquery.magnific-popup.min.js')}}"></script>
        <script src="{{asset('assets/educ/js/owl.carousel.min.js')}}"></script>
        <script src="{{asset('assets/educ/js/main.js')}}"></script>

		</body>
	</html>