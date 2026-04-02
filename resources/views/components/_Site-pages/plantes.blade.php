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
 <title>Nos plans d'abonnement | {{ $plateforme->nom ?? 'SchoolApp RDC' }}</title>

 <meta name="description"
 content="Choisissez le plan adapté à votre école : Basic, Pro ou Premium. Gérez vos élèves, enseignants, notes, paiements et plus encore avec {{ $plateforme->nom ?? 'SchoolApp RDC' }}.">

 <!--
   CSS
   ============================================= -->
 <!-- Ajout des CDN Font Awesome (versions récentes) -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
 <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/linearicons.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/font-awesome.min.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/bootstrap.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/magnific-popup.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/nice-select.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/animate.min.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/owl.carousel.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/jquery-ui.css') }}">
 <link rel="stylesheet" href="{{ asset('assets/educ/css/main.css') }}">
 </head>

 <body>
 @include('Home/contenu/Header-page-plans')

 @include('components/_Site-pages/partiels-site-pages/_slogans-plans')

 @include('components/_Site-pages/partiels-site-pages/_plans')

 @include('Home/contenu/Footer-page-plans')
 <!-- Scripts -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
     < script src = "{{ asset('assets/educ/js/vendor/jquery-2.2.4.min.js') }}" >
 </script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
 <script src="{{ asset('assets/educ/js/vendor/bootstrap.min.js') }}"></script>
 <script src="{{ asset('assets/educ/js/easing.min.js') }}"></script>
 <script src="{{ asset('assets/educ/js/superfish.min.js') }}"></script>
 <script src="{{ asset('assets/educ/js/jquery.ajaxchimp.min.js') }}"></script>
 <script src="{{ asset('assets/educ/js/jquery.magnific-popup.min.js') }}"></script>
 <script src="{{ asset('assets/educ/js/owl.carousel.min.js') }}"></script>
 <script src="{{ asset('assets/educ/js/main.js') }}"></script>

 </body>

 </html>
