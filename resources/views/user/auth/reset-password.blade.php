@extends('layouts.default', ['title' => "Login"])

@section('content')
    <main>
        <style>
            .in-padding-horizontal\@s{
                padding: 30px 30px;
            }
            * + .uk-margin-small{
                margin-top: 2px!important;
            }
            .uk-heading-line {
                margin: 2px 0px  9px 0px!important;
            }
            .uk-margin-medium-bottom {
                margin-bottom: 10px!important;
            }
            .uk-margin-small.uk-width-auto.uk-text-small {
                margin-top: 10px!important;
            }
        </style>
        <div class="uk-section uk-padding-remove-vertical">
            <div class="uk-container uk-container-expand">
                <div class="uk-grid" data-uk-height-viewport="expand: true">
                    <div class="uk-width-3-5@m uk-background-cover uk-background-center-right uk-visible@m uk-box-shadow-xlarge" style="background-image: url({{asset('img/in-signin-image.jpg')}});">

                    </div>
                    <div class="uk-width-expand@m uk-flex uk-flex-middle">
                        <div class="uk-grid uk-flex-center">
                            <div class="uk-width-3-5@m">
                                <div class="uk-text-center in-padding-horizontal@s">
                                    <a class="uk-logo" href="{{url('/')}}">
                                        <img src="{{asset('img/in-lazy.gif')}}" data-src="{{asset('img/CEYPTW_Logo.png')}}?ds" alt="logo" width="134" height="23" data-uk-img>
                                    </a>
                                    <p class="uk-text-lead uk-margin-small-top uk-margin-medium-bottom">Reset Password</p>
                                    <p>Change your password.</p>

                                    <form class="uk-grid uk-form" method="post" action="{{ route('password.update') }}">
                                        @csrf
                                        <input type="hidden" name="token" value="{{ $token }}">
                                        <div class="uk-margin-small uk-width-1-1 uk-inline">
                                            <span class="uk-form-icon uk-form-icon-flip fas fa-user fa-sm"></span>
                                            <input class="uk-input uk-border-rounded" name="email" type="email" placeholder="Email address" value="{{ $request->email }}" readonly>
                                        </div>
                                        <div class="uk-margin-small uk-width-1-1 uk-inline">
                                            <span class="uk-form-icon uk-form-icon-flip fas fa-lock fa-sm"></span>
                                            <input class="uk-input uk-border-rounded" id="password" type="password" placeholder="New Password" name="password" minlength="8" required>
                                        </div>
                                        <div class="uk-margin-small uk-width-1-1 uk-inline">
                                            <span class="uk-form-icon uk-form-icon-flip fas fa-lock fa-sm"></span>
                                            <input class="uk-input uk-border-rounded" id="password_confirmation" type="password" required placeholder="Confirm Password" name="password_confirmation" minlength="8">
                                        </div>
                                        <div class="uk-margin-small uk-width-1-1 uk-inline">
                                            <button class="uk-button uk-width-1-1 uk-button-primary uk-border-rounded uk-float-left" type="submit" name="submit">
                                                Change Password
                                            </button>
                                        </div>
                                    </form>

                                    <span class="uk-text-small">Go back to <a href="{{route('vendor.login')}}">Login</a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- section content end -->
    </main>
    <script>

        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="password_confirmation"]').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert("Passwords do not match.");
            }

            if (password.length < 8) {
                e.preventDefault();
                alert("Password must be at least 8 characters long.");
            }
        });

    </script>
@endsection
