<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="user-id" content="{{ auth()->check() ? auth()->id() : '' }}">
    <link rel="shortcut icon" href="{{asset('assets/educ/img/fav.png')}}">
    <title>
        Détails de la facture
    </title>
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

@include('Home/contenu/Header-page-public')

@include('home/contenu/Bannière-public')

@include('Home/contenu/partiel-show')





@include('Home/contenu/Footer-page-public')


 <!-- Alpine.js pour les notifications -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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