@extends('layouts.default')

@section('content')
    <div id="st-content-wrapper" class="xsearch-result-page">
        <div>
            <div class="vc_row-full-width vc_clearfix"></div>
            <div class="page-wrap" style="padding-left:50px;padding-right:50px">
                <div class="row">
                    <div class="col-md-9"><br/>
                        <h3>Contact us</h3>
                        <form id="main" action="https://www.phpscriptdemos.com/hotel-marketplace/index.php" method="post" enctype="multipart/form-data" accept-charset="UTF-8"><input type="hidden" name="lang" value="en" /><input type="hidden" name="page" value="en_Contact" /><input type="hidden" name="SubmitContact" value="1" />
                            <fieldset>
                                <legend>Please enter your message or questions below</legend>
                                <ol>
                                    <li><label for="subject">Subject (*)<br></label><input id="subject" name="subject" placeholder="" type="text" required/></li>
                                    <li><label for="description">Message Text (*)<br></label><textarea id="message" name="message" rows="8" required></textarea></li>
                                </ol>
                            </fieldset>
                            <fieldset>
                                <legend>Your Details</legend>
                                <ol>
                                    <li><label for="name">Name (*)</label><input id="name" name="name" placeholder="" type="text" required/></li>
                                    <li><label for="email">Your Email (*)</label><input id="email" name="email" placeholder="example@domain.com" type="email" required/></li>
                                    <li><label for="phone">Phone</label><input id="phone" name="phone" placeholder="" type="text" /></li>
                                    <li><label for="code"><img src="include/sec_image.gif"/></label><input id="code" name="code" placeholder="Please enter the code" type="text" required/>
                                        <div class="clearfix"></div>
                                    </li>
                                </ol>
                            </fieldset>
                            <fieldset><button type="submit" class="btn site-button btn-primary pull-right">Send</button></fieldset>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <site side_column_banners/>side column ads</div>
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
                            <form action="https://www.phpscriptdemos.com/hotel-marketplace/index.php" method="post" class="subcribe-form"><input type="hidden" name="proceed_newsletter" value="1" /><input type="hidden" name="page" value="en_Contact" />
                                <div class="form-group"> <input name="newsletter_mail" type="text" class="form-control" placeholder="Your Email"> <input type="submit" name="submit" value="Subcribe"> </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
