<div class="main-nav">
    <!-- Sidebar Logo -->
    <div class="logo-box">
        <a href="{{ route('admin.dashboard') }}" class="logo-dark">
            <img src="/uploads/logo/UZR-land.png" class="logo-sm" alt="logo sm" style="height: 40px;">
            <img src="/uploads/logo/UZR-land.png" class="logo-lg" alt="logo dark" style="height: 50px;">
        </a>

        <a href="{{ route('admin.dashboard') }}" class="logo-light">
            <img src="/uploads/logo/UZR-land.png" class="logo-sm" alt="logo sm" style="height: 40px;">
            <img src="/uploads/logo/UZR-land.png" class="logo-lg" alt="logo light" style="height: 50px;">
        </a>
    </div>

    <!-- Menu Toggle Button (sm-hover) -->
    <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
        <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="button-sm-hover-icon"></iconify-icon>
    </button>

    <div class="scrollbar" data-simplebar>
        <ul class="navbar-nav" id="navbar-nav">

            <li class="menu-title">General</li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:widget-5-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Dashboard </span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarProducts" data-bs-toggle="collapse" role="button"
                   aria-expanded="false" aria-controls="sidebarProducts">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:t-shirt-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Products </span>
                </a>
                <div class="collapse" id="sidebarProducts">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('admin.third', ['general', 'products', 'list'])}}">List</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarCategory" data-bs-toggle="collapse" role="button"
                   aria-expanded="false" aria-controls="sidebarCategory">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:clipboard-list-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Category </span>
                </a>
                <div class="collapse" id="sidebarCategory">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('admin.third', ['general', 'category', 'list'])}}">List</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarInventory" data-bs-toggle="collapse" role="button"
                   aria-expanded="false" aria-controls="sidebarInventory">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:box-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Inventory </span>
                </a>
                <div class="collapse" id="sidebarInventory">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('admin.third', ['general', 'inventory', 'stocks'])}}">Inventory & Stock Management

                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarOrders" data-bs-toggle="collapse" role="button"
                   aria-expanded="false" aria-controls="sidebarOrders">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:bag-smile-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Orders </span>
                </a>
                <div class="collapse" id="sidebarOrders">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('admin.third', ['general', 'orders', 'list'])}}">List</a>
                        </li>
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['general', 'orders', 'details'])}}">Details</a>--}}
{{--                        </li>--}}
                    </ul>
                </div>
            </li>

{{--            <li class="nav-item">--}}
{{--                <a class="nav-link menu-arrow" href="#sidebarInvoice" data-bs-toggle="collapse" role="button"--}}
{{--                   aria-expanded="false" aria-controls="sidebarInvoice">--}}
{{--                         <span class="nav-icon">--}}
{{--                              <iconify-icon icon="solar:bill-list-bold-duotone"></iconify-icon>--}}
{{--                         </span>--}}
{{--                    <span class="nav-text"> Invoices </span>--}}
{{--                </a>--}}
{{--                <div class="collapse" id="sidebarInvoice">--}}
{{--                    <ul class="nav sub-navbar-nav">--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['general', 'invoice', 'details'])}}">Details</a>--}}
{{--                        </li>--}}

{{--                    </ul>--}}
{{--                </div>--}}
{{--            </li>--}}

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.second', ['general', 'settings'])}}">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:settings-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Settings </span>
                </a>
            </li>

            <li class="menu-title mt-2">Admin Profile</li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.second', ['users', 'pages-profile'])}}">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:chat-square-like-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Profile </span>
                </a>
            </li>

{{--            <li class="nav-item">--}}
{{--                <a class="nav-link menu-arrow" href="#sidebarRoles" data-bs-toggle="collapse" role="button"--}}
{{--                   aria-expanded="false" aria-controls="sidebarRoles">--}}
{{--                         <span class="nav-icon">--}}
{{--                              <iconify-icon icon="solar:user-speak-rounded-bold-duotone"></iconify-icon>--}}
{{--                         </span>--}}
{{--                    <span class="nav-text"> Roles </span>--}}
{{--                </a>--}}
{{--                <div class="collapse" id="sidebarRoles">--}}
{{--                    <ul class="nav sub-navbar-nav">--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'role', 'list'])}}">List</a>--}}
{{--                        </li>--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'role', 'edit'])}}">Edit</a>--}}
{{--                        </li>--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'role', 'create'])}}">Create</a>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </li>--}}

{{--            <li class="nav-item">--}}
{{--                <a class="nav-link" href="{{ route('admin.second', ['users', 'pages-permission'])}}">--}}
{{--                         <span class="nav-icon">--}}
{{--                              <iconify-icon icon="solar:checklist-minimalistic-bold-duotone"></iconify-icon>--}}
{{--                         </span>--}}
{{--                    <span class="nav-text"> Permissions </span>--}}
{{--                </a>--}}
{{--            </li>--}}

{{--            <li class="nav-item">--}}
{{--                <a class="nav-link menu-arrow" href="#sidebarCustomers" data-bs-toggle="collapse" role="button"--}}
{{--                   aria-expanded="false" aria-controls="sidebarCustomers">--}}
{{--                         <span class="nav-icon">--}}
{{--                              <iconify-icon icon="solar:users-group-two-rounded-bold-duotone"></iconify-icon>--}}
{{--                         </span>--}}
{{--                    <span class="nav-text"> Customers </span>--}}
{{--                </a>--}}
{{--                <div class="collapse" id="sidebarCustomers">--}}
{{--                    <ul class="nav sub-navbar-nav">--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'customer', 'list'])}}">List</a>--}}
{{--                        </li>--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'customer',  'details'])}}">Details</a>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </li>--}}

{{--            <li class="nav-item">--}}
{{--                <a class="nav-link menu-arrow" href="#sidebarSellers" data-bs-toggle="collapse" role="button"--}}
{{--                   aria-expanded="false" aria-controls="sidebarSellers">--}}
{{--                         <span class="nav-icon">--}}
{{--                              <iconify-icon icon="solar:shop-bold-duotone"></iconify-icon>--}}
{{--                         </span>--}}
{{--                    <span class="nav-text"> Sellers </span>--}}
{{--                </a>--}}
{{--                <div class="collapse" id="sidebarSellers">--}}
{{--                    <ul class="nav sub-navbar-nav">--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'seller', 'list'])}}">List</a>--}}
{{--                        </li>--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'seller', 'details'])}}">Details</a>--}}
{{--                        </li>--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'seller', 'edit'])}}">Edit</a>--}}
{{--                        </li>--}}
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.third', ['users', 'seller', 'create'])}}">Create</a>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </li>--}}

            <li class="menu-title mt-2">Other</li>

            <li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarCoupons" data-bs-toggle="collapse" role="button"
                   aria-expanded="false" aria-controls="sidebarCoupons">
                         <span class="nav-icon">
                              <iconify-icon icon="solar:leaf-bold-duotone"></iconify-icon>
                         </span>
                    <span class="nav-text"> Coupons </span>
                </a>
                <div class="collapse" id="sidebarCoupons">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('admin.coupons.index') }}"
                            >Coupon List</a>
                        </li>
{{--                        <li class="sub-nav-item">--}}
{{--                            <a class="sub-nav-link" href="{{ route('admin.second', ['other', 'coupons-add'])}}">Add</a>--}}
{{--                        </li>--}}
                    </ul>
                </div>
            </li>

{{--            <li class="nav-item">--}}
{{--                <a class="nav-link" href="{{ route('admin.second', ['other', 'pages-review'])}}">--}}
{{--                         <span class="nav-icon">--}}
{{--                              <iconify-icon icon="solar:chat-square-like-bold-duotone"></iconify-icon>--}}
{{--                         </span>--}}
{{--                    <span class="nav-text"> Reviews </span>--}}
{{--                </a>--}}
{{--            </li>--}}

        </ul>
    </div>
</div>
