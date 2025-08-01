<style>
    .translate-middle.bg-danger {width:20px}
    .topbar-item {height: 90px!important;}
    .topbar .topbar-item .topbar-button{padding:0.1rem!important}
    @media (max-width:420px) {
        .topbar-item > * {
            font-size: 12px!important;
        }
        .topbar-item button > * {
            font-size: 20px!important;
        }
    }
</style>
<header class="topbar">
    <div class="container-fluid">
        <div class="navbar-header">
            <div class="d-flex align-items-center">
                <!-- Menu Toggle Button -->
                <div class="topbar-item">
                    <button type="button" class="button-toggle-menu me-2">
                        <iconify-icon icon="solar:hamburger-menu-broken" class="fs-24 align-middle"></iconify-icon>
                    </button>
                </div>

                <!-- Menu Toggle Button -->
                <div class="topbar-item">
                    <h4 class="fw-bold topbar-button pe-none text-uppercase mb-0">{{ $title ?? 'XS' }}</h4>
                </div>
            </div>

            <div class="d-flex align-items-center gap-1">
            <?php
                $notifications = auth()->guard()==='vendor'? auth()->guard('vendor')->user()->notifications : auth()->user()->notifications();
            ?>

                <div class="topbar-item">
                    <button type="button" class="topbar-button" id="light-dark-mode">
                        <iconify-icon icon="solar:moon-bold-duotone" class="fs-24 align-middle"></iconify-icon>
                    </button>
                </div>


                <div class="dropdown topbar-item">
                    <button type="button" class="topbar-button position-relative"
                            id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                        <iconify-icon icon="solar:bell-bing-bold-duotone" class="fs-24 align-middle"></iconify-icon>

                    </button>
                    <div class="dropdown-menu py-0 dropdown-lg dropdown-menu-end"
                         aria-labelledby="page-header-notifications-dropdown">
                        <div class="p-3 border-top-0 border-start-0 border-end-0 border-dashed border">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0 fs-16 fw-semibold"> Notifications</h6>
                                </div>
                                <div class="col-auto">
                                </div>
                            </div>
                        </div>
                        <div data-simplebar style="max-height: 280px;" class="notifications">

                            <a href="javascript:void(0);" class="dropdown-item py-1 border-bottom text-wrap">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="mb-0">
                                            <span>
                                             message here
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </a>

                            <a href="javascript:void(0);" class="dropdown-item py-3 border-bottom text-wrap">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="mb-0">
                                            <span>
                                                No notifications
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </a>

                        </div>

                        <div class="text-center py-3 clear-notifications">
                            <a href="javascript:void(0);" onclick="clearNotifications()" class="btn btn-primary btn-sm">
                                Clear All Notifications
                            </a>
                        </div>

                    </div>

                    <div class="topbar-item ms-3">
                        <span class="text-primary">{{ auth()->user()->type!=='admin'? auth()->user()->name : auth()->user()->name .' - Admin' }}</span>
                    </div>

                </div>

            </div>
        </div>
    </div>
</header>
<script>
    function clearNotifications(){
        $.ajax({
            url:"#",
            success: res => {
                if(res.status) {
                    $('.notifications').html(`<a href="javascript:void(0);" class="dropdown-item py-3 border-bottom text-wrap">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <p class="mb-0">
                                    <span>
                                        No notifications
                                    </span>
                                </p>
                            </div>
                        </div>
                    </a>`)

                    $('.clear-notifications').remove()
                    $('.rounded-pill.badge').remove()
                }
            }
        })
    }
</script>
