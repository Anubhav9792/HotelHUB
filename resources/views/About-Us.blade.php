@extends('layouts.default')

@section('content')
    <div id="st-content-wrapper" class="xsearch-result-page">
        <div>
            <div class="vc_row-full-width vc_clearfix"></div>
            <div class="page-wrap">
                <div class="container">
                    <p><br/><br/>The content of the About us page goes here ...</p>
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
                                <div class="media-left pr30 hidden-xs"> <img class="media-object" src="{{ asset('images/newsletter.png') }}" alt="newsletter" /> </div>
                                <div class="media-body">
                                    <h4 class="media-heading st-heading-section f24">Subscribe for our newsletter</h4>
                                    <p class="f16 c-grey">Get exclusive deals and latest news direct in your mailbox</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-md-5 col-lg-6">
                            <form action="https://www.phpscriptdemos.com/hotel-marketplace/index.php" method="post" class="subcribe-form"><input type="hidden" name="proceed_newsletter" value="1" /><input type="hidden" name="page" value="en_About Us" />
                                <div class="form-group"> <input name="newsletter_mail" type="text" class="form-control" placeholder="Your Email"> <input type="submit" name="submit" value="Subcribe"> </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   @endsection
