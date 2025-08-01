@extends('vendor.layouts.default')

@section('content')


    <div id="st-content-wrapper" class="xsearch-result-page">
        <div>
            <div class="vc_row-full-width vc_clearfix"></div>
            <div class="container page-wrap"><br />
                <div class="row">
                    <div class="col-md-5">
                        <h3 class="lfloat" id="top_msg_header">Login</h3>
                        <div class="clearfix"></div>
                        <hr class="clear clearfix" style="margin-top:10px;margin-bottom:10px" />
                        <script>
                            function ValidateLoginForm(x) {
                                if (x.login.value == "") {
                                    alert("Please enter email or phone.");
                                    x.login.focus();
                                    return false;
                                } else if (x.password.value == "") {
                                    alert("Please enter password.");
                                    x.password.focus();
                                    return false;
                                }
                                return true;
                            }
                        </script>
                        <form class="no-margin" action="{{ route('vendor.login.submit') }}" method="post"
                            onsubmit="return ValidateLoginForm(this)">
                            @csrf

                            <table class="space-cells bcollapse width-100 max-width-600">
                                <tr height="50">
                                    <td width="25%">Email or Phone:</td>
                                    <td><input type="text" size="40" class="form-control" name="login" /></td>
                                </tr>
                                <tr>
                                    <td width="25%">Password:</td>
                                    <td><input size="40" class="form-control" type="password" name="password" /></td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <br />
                                        <input type="submit" class="btn btn-primary float-right margin-20" value="Login" />
                                        <div class="clearfix"></div><br /><br />
                                        <a class="underline-link custom-color" href="#">Forgotten password?</a>
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <br /><br />
                        <h3>Still don't have an account?</h3>
                        <hr class="clear clearfix" style="margin-top:10px;margin-bottom:0px" /><br /> <a
                            class="btn btn-primary" href="mod-en-registration.html">Click here to create your account
                            now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mailchimp hide-preview">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-lg-10 col-lg-offset-1">
                    <div class="row">
                        <div class="col-xs-12 col-md-7 col-lg-6">
                            <div class="media ">
                                <div class="media-left pr30 hidden-xs"> <img class="media-object"
                                        src="{{ asset('images/newsletter.png') }}" alt="newsletter" /> </div>
                                <div class="media-body">
                                    <h4 class="media-heading st-heading-section f24">Subscribe for our newsletter</h4>
                                    <p class="f16 c-grey">Get exclusive deals and latest news direct in your mailbox</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-md-5 col-lg-6">
                            <form action="#" method="post" class="subcribe-form"><input type="hidden"
                                    name="proceed_newsletter" value="1" /><input type="hidden" name="mod" value="login" />
                                <div class="form-group"> <input name="newsletter_mail" type="text" class="form-control"
                                        placeholder="Your Email"> <input type="submit" name="submit" value="Subcribe">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
