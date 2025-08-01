<!DOCTYPE html>
<html lang="en">

<head>
    @include('vendor.user.layouts.partials/title-meta', ['title' => $title])
    @yield('css')
    @include('vendor.user.layouts.partials/head-css')
     <style>
        @media (max-width:420px) {
            span {
                font-size:13px!important;
            }
            .btn {
                padding:5px!important;
                height: fit-content;
            }
            .btn-soft-success, .btn-success,.btn-soft-danger {
                display: flex;
                text-align: center;
            }
            td span.position-relative > * {
                right:5%!important;
            }
            .table thead > tr > *, .table tbody > tr > *  {
                padding:5px 10px;
                font-size: 12px;
                min-width:110px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{asset('vendor/css/alertify/alertify.css')}}">
	<link rel="stylesheet" href="{{asset('vendor/css/alertify/alertify.min.css')}}">
    <script src="{{ asset('vendor/js/alertify/alertify.js') }}"></script>
    <script src="{{ asset('vendor/js/alertify/alertify.min.js') }}"></script>
</head>

<body>

    <div class="wrapper">

        @include("vendor.user.layouts.partials/topbar", ['title' => $title])
        @include('vendor.user.layouts.partials/main-nav')

        <div class="page-content">

            <div class="container-fluid">
                <div id="messageBox">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn btn-close btn-sm" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true"></span>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-error alert-dismissible fade show" role="alert">
                        <strong> Error!</strong> {{ session('error') }}
                        <button type="button" class="btn btn-close btn-sm" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true"></span>
                        </button>
                        </div>
                    @endif

                </div>
                @yield('content')
            </div>

            @include("vendor.user.layouts.partials/footer")

        </div>

    </div>

@include("vendor.user.layouts.partials/right-sidebar")
@include("vendor.user.layouts.partials/footer-scripts")
@vite(['resources/vendor/js/app.js','resources/vendor/js/layout.js'])

</body>

</html>
