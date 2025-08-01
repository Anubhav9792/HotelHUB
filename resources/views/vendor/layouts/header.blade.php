<header>
    <div class="uk-section uk-padding-remove-vertical in-header-inverse ">
        <nav class="uk-navbar-container uk-navbar-transparent" data-uk-sticky="show-on-up: true; top: 80; animation: uk-animation-fade">
            <div class="uk-container" data-uk-navbar>
                <div class="uk-navbar-left uk-width-expand uk-flex uk-flex-between">
                    <a class="uk-navbar-item uk-logo" href="{{url('/')}}" data-logo-inverse="filename: CEYPTW_Logo.png">
                        <img src="{{ asset('img/CEYPTW_Logo.png') }}?sfs" alt="logo" width="60" >
                    </a>
                    <ul class="uk-navbar-nav uk-visible@m">
                        <li><a href="{{route('user.refer')}}">Refer & Earn</a></li>
                        <li><a href="{{ route('contact-us') }}">Contact Us</a>
                        <li><a href="{{route('about')}}">About Us</a></li>
                        @if(auth()?->user()?->name)
                            <li>
                                <a href="{{route('user.dashboard')}}">Dashboard</a>
                            </li>
                        @endif
                    </ul>
                </div>
                <div class="uk-navbar-right uk-width-auto">
                    <div class="uk-navbar-item uk-visible@m">
                        <div class="in-optional-nav">
                            @if(!auth()?->user()?->name)
                                <a href="{{route('vendor.login')}}" class="uk-button uk-button-text">
                                    <i class="fas fa-user-circle uk-margin-small-right"></i>Log in
                                </a>
                            @else
                                <a href="{{ route('user.dashboard') }}" class="uk-button uk-button-text">
                                    {{ auth()->user()->name }}
                                </a>
                            @endif
                            @if(!auth()->user()?->name)
                                <a href="{{route('register')}}" class="uk-button uk-button-primary uk-button-small uk-border-pill"> Sign up </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        @if(!in_array(request()->route()->uri,["user/refer"]))
        <div class="uk-container">
            <div class="uk-grid">
                <div class="uk-width-1-1">
                    <div class="uk-card uk-card-secondary uk-card-small uk-card-body uk-border-rounded" style="margin-top:10px">
                        <div class="uk-grid uk-text-small" data-uk-grid>
                            <div class="uk-width-2-3@m uk-visible@m">
                                <p>Trading involves substantial risk and may result in the loss of your invested/greater that your invested capital, respectively.</p>
                            </div>
                            <div class="uk-width-expand@m uk-text-center uk-text-right@m">
                                <a class="" href="https://wa.me/+919126938757" style="padding-left:0px">
                                    <i class="fas fa-comment-alt uk-margin-small-right"></i>Chat on Whatsapp</a>
                                <a href="#"><i class="fas fa-phone-alt uk-margin-small-right uk-margin-small-left"></i>
                                +63 91269 38757
                            </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</header>

@if(session()->has('error'))
    @dd(session()->get('error'))
@endif

@if(session()->has('success'))
    @dd(session()->get('success'))
@endif
