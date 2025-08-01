<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    @include('vendor.user.layouts.partials/title-meta', ['title' => $title])
    @yield('css')
    @include('vendor.user.layouts.partials/head-css')
</head>

<body class="h-100">

@yield('content')

@include("vendor.user.layouts.partials/footer-scripts")
@vite(['resources/vendor/js/app.js','resources/vendor/js/layout.js'])

</body>

</html>
