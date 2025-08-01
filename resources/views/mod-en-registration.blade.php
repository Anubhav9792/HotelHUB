@extends('vendor.layouts.default')

@section('content')

    <div id="st-content-wrapper" class="xsearch-result-page">
        <div>
            <div class="vc_row-full-width vc_clearfix"></div>
            <div class="page-wrap container">
                <div class="page-header">
                    <h3 class="no-margin">Are you a hotel owner?</h3>
                </div>List your hotel, find new customers and accept online bookings easily through our site.<br/><br/> <a href="mod-en-hotel-registration.html" class="min-width-200 btn btn-primary no-decoration">Click here to register</a><br/><br/>
                <div class="page-header">
                    <h3 class="no-margin">Interested in great deals?</h3>
                </div>Create your user account, get special discounts and manage easily your reservations.<br/><br/> <a href="mod-en-user-registration.html" class="min-width-200 btn btn-primary no-decoration">Create your account</a><br/><br/></div><br/><br/></div>
    </div>
    <div class="mailchimp hide-preview">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-lg-10 col-lg-offset-1">
                    <div class="row">
                        <div class="col-xs-12 col-md-7 col-lg-6">
                            <div class="media ">
                                <div class="media-left pr30 hidden-xs"> <img class="media-object" src="{{ asset('images/newsletter.png') }}" alt="newsletter" /> </div>
                                <div class="media-body">
                                    <h4 class="media-heading st-heading-section f24">Subscribe for our newsletter</h4>
                                    <p class="f16 c-grey">Get exclusive deals and latest news direct in your mailbox</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-md-5 col-lg-6">
                            <form action="#" method="post" class="subcribe-form"><input type="hidden" name="proceed_newsletter" value="1" /><input type="hidden" name="mod" value="registration" />
                                <div class="form-group"> <input name="newsletter_mail" type="text" class="form-control" placeholder="Your Email"> <input type="submit" name="submit" value="Subcribe"> </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

