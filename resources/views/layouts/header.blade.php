<body>
    <header id="header">
        <div id="topbar" class="custom-back-color hide-preview">
            <div class="topbar-right">
                <ul class="st-list topbar-items">
                    <li><a class="top-right-link" href="#">Log In</a></li>
                </ul>
            </div>
        </div>
        <div class="container-fluid top-container-padding top-container-home">
            <nav class="navbar hide-preview">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#website-menu" aria-expanded="false">
                        <img src="images/menu-icon.jpg" alt="Menu" style="position: relative; top: 8px; left: 5px; height: 40px;" />
                    </button>
                    <div class="logo"><a class="navbar-brand text-logo" href="{{ url('/') }}">Hotel Marketplace</a></div>
                </div>
                <style>
                    .nav li {
                        padding-top: 20px;
                        padding-left: 15px;
                        color: #1a2b48;
                        font-size: 16px;
                    }
                </style>
                <a href="mod-en-hotel-registration.html" class="show-md btn btn-primary list-business-button">List Your Hotel</a>
                <div class="collapse navbar-collapse" id="website-menu">
                    <ul class="nav navbar-nav">
                        <li><a class="custom-color" href="{{url('/')}}">Home</a></li>
                        <li><a class="custom-color" href="{{route(name: 'Special-offers')}}">Special Offers</a></li>
                        <li><a class="custom-color" href="{{route('Browse-properties')}}">Browse Properties</a></li>
                        <li><a class="custom-color" href="{{route('FAQ')}}">FAQ</a></li>
                        <li><a class="custom-color" href="{{route('About-Us')}}">About Us</a></li>
                        <li><a class="custom-color" href="{{route('Contact')}}">Contact</a></li>
                    </ul>
                </div>
            </nav>
            <style>
                .top-container-home {
                      background-image: url("{{ asset('uploaded_images/1.webp') }}") !important;
                }
            </style>
            <div class="main-search-form">
                <div class="container search-form-padding">
                    <div class="row padding-sm">
                        <div class="col-md-12">
                            <div class="bn-forms">
                                <div class="text-center" style="padding-top: 70px;">
                                    <h1 style="font-size: 54px;" class="white-font">Find Your Perfect Hotel</h1>
                                    <h4 class="white-font">Get exclusive discounts for hundreds of hotels</h4>
                                </div>
                                <script>
                                    function ValidateForm(form) {
                                        if (form.start_time.value == "") {
                                            alert("Please select the check in date!");
                                            form.start_time.focus();
                                            return false;
                                        }
                                        if (form.end_time.value == "") {
                                            alert("Please select the check out date!");
                                            form.end_time.focus();
                                            return false;
                                        }
                                        var start_time = Date.parse(form.start_time.value);
                                        var end_time = Date.parse(form.end_time.value);
                                        if (start_time > end_time) {
                                            alert("The check in date should be before the check out date!");
                                            return false;
                                        }
                                        if (form.guests.value == "") {
                                            alert("Please select the number of guests!");
                                            form.guests.focus();
                                            return false;
                                        }
                                        return true;
                                    }
                                </script>
                                <form action="#" onsubmit="return ValidateForm(this)" method="post">
                                    <input type="hidden" name="lang" value="en" /><input type="hidden" name="location" id="location" value="" /><input type="hidden" name="mod" value="search" />
                                    <div class="row" style="background: white; margin-top: 20px; border-radius: 6px;">
                                        <div class="book-field-1 right-border-column col-md-3">
                                            <div class="column-padding">
                                                <img src="{{ asset('images/icon-location-4.jpg') }}" style="position: absolute; left: 15px; top: 28px;" />
                                                <input
                                                    autocomplete="off"
                                                    onkeyup="javascript:SuggestLocation(this);"
                                                    id="book_location"
                                                    name="book_location"
                                                    type="text"
                                                    class="main-control form-control form-control-lg"
                                                    placeholder="Destination"
                                                />
                                                <div id="location_suggest" class="dropdown-menu"></div>
                                            </div>
                                        </div>
                                        <div class="book-field-2 right-border-column col-md-2">
                                            <div class="column-padding-side">
                                                <div class="input-group date check-in">
                                                    <div style="background: white; border: 0;" class="input-group-addon"><img src="{{ asset('images/calendar-2.jpg') }}" alt="Calendar" /></div>
                                                    <input autocomplete="off" name="start_time" type="text" class="main-control form-control" placeholder="Check In" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="book-field-3 right-border-column col-md-2">
                                            <div class="column-padding-side">
                                                <div class="input-group date check-out">
                                                    <div style="background: white; border: 0;" class="input-group-addon"><img src="{{ asset('images/calendar-2.jpg') }}" alt="Calendar" /></div>
                                                    <input autocomplete="off" name="end_time" type="text" class="main-control form-control" placeholder="Check Out" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="book-field-4 right-border-column col-md-2">
                                            <div class="column-padding-side">
                                                <select autocomplete="off" name="guests" id="guests" class="main-control form-control">
                                                    <option value="" disabled selected>Adults</option>
                                                    <option value="1" class="black-font">1</option>
                                                    <option value="2" class="black-font">2</option>
                                                    <option value="3" class="black-font">3</option>
                                                    <option value="4" class="black-font">4</option>
                                                    <option value="5" class="black-font">5</option>
                                                    <option value="6" class="black-font">6</option>
                                                    <option value="7" class="black-font">7</option>
                                                    <option value="7" class="black-font">8</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1 book-field-5">
                                            <div class="column-padding-side">
                                                <select autocomplete="off" name="children" id="children" class="main-control form-control">
                                                    <option value="" disabled selected>Children</option>
                                                    <option value="1" class="black-font">1</option>
                                                    <option value="2" class="black-font">2</option>
                                                    <option value="3" class="black-font">3</option>
                                                    <option value="3" class="black-font">4</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2 book-field-6">
                                            <div class="column-padding-side search-button-container">
                                                <button type="submit" style="padding: 15px; text-transform: uppercase; max-width: 140px; position: relative; top: -5px;" class="btn btn-primary btn-block pull-right">Search</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <script></script>
