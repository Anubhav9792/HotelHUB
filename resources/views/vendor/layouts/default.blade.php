
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <script>
        const loggedIn = "{{ auth()->check() }}"
    </script>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Premium HTML5 Template by Indonez">
	<meta name="keywords" content="blockit, uikit3, indonez, handlebars, scss, javascript">
	<meta name="author" content="Indonez">
	<meta name="theme-color" content="#FCB42D">

    <!-- preload assets -->
	<link rel="preload" href="{{asset('vendor/fonts/fa-brands-400.woff2')}}" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="{{asset('vendor/fonts/fa-solid-900.woff2')}}" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="{{asset('vendor/fonts/rubik-v9-latin-regular.woff2') }}" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="{{asset('vendor/fonts/rubik-v9-latin-500.woff2') }}" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="{{asset('vendor/fonts/rubik-v9-latin-300.woff2') }}" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="{{asset('vendor/css/style.css')}}" as="style">
	<link rel="preload" href="{{asset('vendor/js/uikit.min.js')}}" as="script">
	<link rel="preload" href="{{asset('vendor/js/config-theme.js')}}" as="script">
	<link rel="stylesheet" href="{{asset('vendor/css/style.css')}}">
	<link rel="stylesheet" href="{{asset('vendor/css/alertify/alertify.css')}}">
	<link rel="stylesheet" href="{{asset('vendor/css/alertify/alertify.min.css')}}">
	<!-- <link rel="stylesheet" href="{{asset('css/alertify/alertify.rtl.min.css')}}"> -->
	<script src="{{asset('vendor/js/uikit.min.js')}}"></script>
	<link rel="shortcut icon" href="{{asset('img/favicon.ico')}}" type="image/x-icon">
	<link rel="apple-touch-icon-precomposed" href="{{asset('img/apple-touch-icon.png')}}">
	<title> {{$title??''}} - Hotel HUB </title>
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}" ></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <!-- <script src="{{ asset('js/jquery.min.js') }}" ></script> -->
    <script src="{{ asset('vendor/js/al.js') }}" ></script>
    <script src="{{ asset('vendor/js/common.js') }}" defer></script>

</head>
<body>
    <!-- page loader begin -->
	<div class="page-loader">
		<div></div>
		<div></div>
		<div></div>
	</div>

    @yield('content')

    <!-- javascript -->
	<script src="{{asset('vendor/js/utilities.min.js')}}"></script>
	<script src="{{asset('vendor/js/config-theme.js')}}"></script>
    <script src="{{ asset('vendor/js/alertify/alertify.js') }}"></script>
    <script src="{{ asset('vendor/js/alertify/alertify.min.js') }}"></script>
    <script>
        const success = "{{ session('success') }}";
        const error = "{{ session('error') }}";
        if(success) {
            alertify.success(`✅ ${success}`)
        }
        if(error) {
            alertify.error(`✗ ${error}`)
        }

    </script>
</body>
</html>
