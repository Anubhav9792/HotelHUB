<div class="main-nav">

    <div class="logo-box">
        <a href="{{ url('/') }}" class="logo-dark">
            <img src="{{asset('images/hotel.png')}}?a" class="logo-sm" alt="logo sm">
            <img src="{{asset('images/hotel.png')}}?a" class="logo-lg" alt="logo light">
        </a>

        <a href="{{ url('/') }}" class="logo-light">
            <img src="{{asset('images/hotel.png')}}" class="logo-sm" alt="logo sm">
            <img src="{{asset('images/hotel.png')}}" class="logo-lg" alt="logo light" style="width:80px;height:auto">
        </a>
    </div>

    <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
        <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="button-sm-hover-icon"></iconify-icon>
    </button>

    <div class="scrollbar" data-simplebar>
        <ul class="navbar-nav">
          @if (auth()->user()->login_type==="vendor")
            <li class="nav-item">
                <a class="nav-link" href="{{ route('vendor.user.dashboards.index') }}">
                    <span class="nav-icon">
                        <iconify-icon icon="solar:widget-5-bold-duotone"></iconify-icon>
                    </span>
                    <span class="nav-text"> Dashboard </span>
                </a>
            </li>

          @endif


            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.bookings.*') ? 'active' : '' }}"
                    href="{{ route('vendor.bookings.index') }}">
                    <iconify-icon icon="mdi:office-building-outline"></iconify-icon>
                    <span class="nav-text"> Bookings </span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.hotels.*') ? 'active' : '' }}"
                    href="{{ route('vendor.hotels.index') }}">
                    <iconify-icon icon="mdi:office-building-outline"></iconify-icon>
                    <span class="nav-text"> Hotels </span>
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.rooms.*') ? 'active' : '' }}"
                    href="{{ route('vendor.rooms.index') }}">
                    <iconify-icon icon="mdi:office-building-outline"></iconify-icon>
                    <span class="nav-text"> Rooms </span>
                </a>
            </li>

            <li class="nav-item has-submenu {{ request()->routeIs('vendor.settings*') ? 'active' : '' }}">
                <a class="nav-link" href="#">
                    <iconify-icon icon="mdi:cog-outline"></iconify-icon>
                    <span>Settings</span>
                    <span class="submenu-arrow">&#9654;</span>
                </a>

                <ul class="submenu"
                    style="{{ request()->routeIs('vendor.settings*') ? 'display: block;' : 'display: none;' }}">
                    <li>
                        <a class="nav-link {{ request()->routeIs('vendor.settings') ? 'active' : '' }}"
                            href="{{ route('vendor.settings') }}">Profile</a>
                    </li>
                       <li>
                        <a class="nav-link {{ request()->routeIs('vendor.settings.notifications') ? 'active' : '' }}"
                            href="{{ route('vendor.settings.notifications') }}">Notification</a>
                    </li>
                    <li>
                        <a class="nav-link {{ request()->routeIs('vendor.settings.payment') ? 'active' : '' }}"
                            href="{{ route('vendor.settings.payment') }}">Payment & Bank</a>
                    </li>
                </ul>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="{{ route('logout') }}">
                    <iconify-icon icon="solar:logout-broken"></iconify-icon>
                    <span class="nav-text"> Logout </span>
                </a>
            </li>
        </ul>

    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuItems = document.querySelectorAll('.nav-item.has-submenu > .nav-link');

        menuItems.forEach(item => {
            item.addEventListener('click', function (e) {
                e.preventDefault();

                const submenu = this.nextElementSibling;
                submenu.style.display = (submenu.style.display === 'block') ? 'none' : 'block';


                const arrow = this.querySelector('.submenu-arrow');
                if (arrow) {
                    arrow.classList.toggle('rotate-arrow');
                }
            });
        });
    });
</script>

<style>
    .rotate-arrow {
        transform: rotate(90deg);
        transition: transform 0.2s ease;
    }

    .submenu-arrow {
        float: right;
        transition: transform 0.2s ease;
    }
</style>
