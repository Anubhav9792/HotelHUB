<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>HotelHub.in</title>
    <meta name="description" content="" />
    <meta name="keywords" content="" />

    <!-- Google Fonts -->
     <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">


    <link rel="stylesheet" id="google-font-css-css" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600" type="text/css" media="all" />
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <!-- CSS Assets -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

    <style>
        .custom-back-color,
        .btn-primary {
            background: #20406f !important;
            background-color: #20406f !important;
            border-color: #20406f !important;
        }
        .btn-primary {
            color: #ffffff !important;
        }
        .custom-back-color-light {
            background: #40608f !important;
            background-color: #40608f !important;
        }
        .custom-color,
        h1,
        h2,
        h3 {
            color: #20406f !important;
        }
        .custom-color-light {
            color: #40608f !important;
        }
    </style>
</head>
<body>

    @include('layouts.header')

    @yield('content')

    @include('layouts.footer')

    <!-- JS Assets -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap-datepicker_en.min.js') }}"></script>
    <script src="{{ asset('js/jquery.parallax-1.1.3.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>

</body>
</html>

