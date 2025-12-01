<aside class="navbar-aside" id="offcanvas_aside">
    <div class="aside-top">
        <a href="{{ route('index') }}" class="brand-wrap">
            <img src="{{ asset('public/assets/imgs/theme/ChennaiAngadiLogo.png') }}" class="logo" alt="Chennai Angandi" />
        </a>
        <div>
            <button class="btn btn-icon btn-aside-minimize">
                <i class="text-muted material-icons md-menu_open"></i>
            </button>
        </div>
    </div>

    <nav>
        <ul class="menu-aside">

            {{-- Dashboard --}}
            <li class="menu-item {{ request()->routeIs('index') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('index') }}">
                    <i class="icon material-icons md-home"></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            {{-- -Customer --}}
            
                <li class="menu-item {{ request()->routeIs('customer*') ? 'active' : '' }}">
                    <a class="menu-link" href="{{ route('customer') }}">
                       <i class="icon material-icons md-person"></i>
                       <span class="text">Customer</span>
                    </a>
                </li>

            {{-- Products --}}
            <li class="menu-item  {{ request()->routeIs('product.*') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('product.table') }}">
                    <i class="icon material-icons md-shopping_bag"></i>
                    <span class="text">Products</span>
                </a>
                <!-- <div class="submenu">
                    <a class="{{ request()->routeIs('product.table') ? 'active' : '' }}" 
                       href="{{ route('product.table') }}">
                       Product List
                    </a>
                </div> -->
            </li>

            {{-- Categories --}}
            <li class="menu-item has-submenu 
                {{ request()->routeIs('maincategory.*','subcategory.*','childcategory.*') ? 'active' : '' }}">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-category"></i>
                    <span class="text">Categories</span>
                </a>
                <div class="submenu">
                    <a class="{{ request()->routeIs('maincategory.*') ? 'active' : '' }}" 
                       href="{{ route('maincategory.index') }}">Main Category</a>

                    <a class="{{ request()->routeIs('subcategory.*') ? 'active' : '' }}" 
                       href="{{ route('subcategory.index') }}">Sub Category</a>

                    <a class="{{ request()->routeIs('childcategory.*') ? 'active' : '' }}" 
                       href="{{ route('childcategory.index') }}">Child Category</a>
                </div>
            </li>

              </li>
            {{-- Brands --}}
            <li class="menu-item">
                <a class="menu-link" href="{{ route('inventory.table') }}">
                    <i class="icon material-icons md-stars"></i>
                    <span class="text">Inventory </span>
                </a>
            </li>
            {{-- coupon & discount--}}
            <li class="menu-item  {{ request()->routeIs('coupon.*') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('coupon.table') }}">
                 <i class="icon material-icons md-confirmation_number"></i>


                 <!-- <i class="icon material-icons md-local_offer"></i> -->

                    <span class="text">Coupon & Discounts</span>
                </a>
                <!-- <div class="submenu">
                    <a class="{{ request()->routeIs('coupon.table') ? 'active' : '' }}" 
                       href="{{ route('coupon.table') }}">
                       Coupon List
                    </a>
                </div> -->
            </li>
             {{-- Add to Cart--}}
            <li class="menu-item  {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('cart.table') }}">
                    <i class="icon material-icons md-add_shopping_cart"></i>

                    <span class="text">Add to cart</span>
                </a>
                <!-- <div class="submenu">
                    <a class="{{ request()->routeIs('cart.table') ? 'active' : '' }}" 
                       href="{{ route('cart.table') }}">
                       Cart List
                    </a>
                </div> -->
            </li>

             {{-- offer--}}
            <li class="menu-item  {{ request()->routeIs('offer.*') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('offer.table') }}">
                    <i class="icon material-icons md-local_offer"></i>

                    <span class="text">Offers</span>
                </a>
                <!-- <div class="submenu">
                    <a class="{{ request()->routeIs('offer.table') ? 'active' : '' }}" 
                       href="{{ route('offer.table') }}">
                       Offer List
                    </a>
                </div> -->
            </li>

            {{-- Address Book--}}
            <li class="menu-item  {{ request()->routeIs('addressbook.*') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('addressbook.table') }}">
                  <i class="icon material-icons md-contacts"></i>

                    <span class="text">Address Book</span>
                </a>
                <!-- <div class="submenu">
                    <a class="{{ request()->routeIs('addressbook.table') ? 'active' : '' }}" 
                       href="{{ route('addressbook.table') }}">
                       Address Book List
                    </a>
                </div> -->
            </li>

             {{-- Gst & Hsn--}}
            <li class="menu-item has-submenu {{ request()->routeIs('gsthsn.*','hsncode.*') ? 'active' : '' }}">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-receipt_long"></i>

                    <span class="text">Gst & Hsn </span>
                </a>
                <div class="submenu">
                    <a class="{{ request()->routeIs('gsthsn.table') ? 'active' : '' }}" 
                       href="{{ route('gsthsn.table') }}">
                       Gst List
                    </a>
                    <a class="{{ request()->routeIs('hsncode.table') ? 'active' : '' }}" 
                       href="{{ route('hsncode.table') }}">
                       HSN List
                    </a>
                </div>
            </li>
            {{-- Notifications --}}
            <li class="menu-item {{ request()->routeIs('notifications.table') ? 'active' : '' }}">
                <a class="menu-link" href="{{ route('notifications.table') }}">
                    <i class="icon material-icons md-notifications"></i>
                    <span class="text">Notifications</span>
                </a>
            </li>

            {{-- Orders --}}
            <li class="menu-item has-submenu">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-shopping_cart"></i>
                    <span class="text">Orders</span>
                </a>
                <div class="submenu">
                    <a href="page-orders-1.html">Order list 1</a>
                    <a href="page-orders-2.html">Order list 2</a>
                    <a href="page-orders-detail.html">Order detail</a>
                </div>
            </li>

            {{-- Sellers --}}
            <!-- <li class="menu-item has-submenu">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-store"></i>
                    <span class="text">Sellers</span>
                </a>
                <div class="submenu">
                    <a href="page-sellers-cards.html">Sellers cards</a>
                    <a href="page-sellers-list.html">Sellers list</a>
                    <a href="page-seller-detail.html">Seller profile</a>
                </div>
            </li> -->

            {{-- Add Product --}}
            <!-- <li class="menu-item has-submenu">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-add_box"></i>
                    <span class="text">Add product</span>
                </a>
                <div class="submenu">
                    <a href="page-form-product-1.html">Add product 1</a>
                    <a href="page-form-product-2.html">Add product 2</a>
                    <a href="page-form-product-3.html">Add product 3</a>
                    <a href="page-form-product-4.html">Add product 4</a>
                </div>
            </li> -->

            {{-- Transactions --}}
            <!-- <li class="menu-item has-submenu">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-monetization_on"></i>
                    <span class="text">Transactions</span>
                </a>
                <div class="submenu">
                    <a href="page-transactions-1.html">Transaction 1</a>
                    <a href="page-transactions-2.html">Transaction 2</a>
                </div>
            </li> -->

            {{-- Account --}}
            <!-- <li class="menu-item has-submenu">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-person"></i>
                    <span class="text">Account</span>
                </a>
                <div class="submenu">
                    <a href="page-account-login.html">User login</a>
                    <a href="page-account-register.html">User registration</a>
                    <a href="page-error-404.html">Error 404</a>
                </div>
            </li> -->

            {{-- Reviews --}}
            <!-- <li class="menu-item">
                <a class="menu-link" href="page-reviews.html">
                    <i class="icon material-icons md-comment"></i>
                    <span class="text">Reviews</span>
                </a>
            </li> -->

            {{-- Brands --}}
            <!-- <li class="menu-item">
                <a class="menu-link" href="page-brands.html">
                    <i class="icon material-icons md-stars"></i>
                    <span class="text">Brands</span>
                </a>
          
        </ul>

        <hr /> -->

        <!-- <ul class="menu-aside"> -->

            {{-- Settings --}}
            <!-- <li class="menu-item has-submenu">
                <a class="menu-link" href="#">
                    <i class="icon material-icons md-settings"></i>
                    <span class="text">Settings</span>
                </a>
                <div class="submenu">
                    <a href="page-settings-1.html">Setting sample 1</a>
                    <a href="page-settings-2.html">Setting sample 2</a>
                </div>
            </li> -->

            {{-- Starter Page --}}
            <!-- <li class="menu-item">
                <a class="menu-link" href="page-blank.html">
                    <i class="icon material-icons md-local_offer"></i>
                    <span class="text"> Starter page </span>
                </a>
            </li> -->
        <!-- </ul> -->

        <br /><br />
    </nav>
</aside>

            <header class="main-header navbar" style="margin-left:300px;">
                <div class="col-search">
                    <form class="searchform">
                        <div class="input-group">
                            <input list="search_terms" type="text" class="form-control" placeholder="Search term" />
                            <button class="btn btn-light bg" type="button"><i class="material-icons md-search"></i></button>
                        </div>
                        <datalist id="search_terms">
                            <option value="Products"></option>
                            <option value="New orders"></option>
                            <option value="Apple iphone"></option>
                            <option value="Ahmed Hassan"></option>
                        </datalist>
                    </form>
                </div>
                <div class="col-nav">
                    <button class="btn btn-icon btn-mobile me-auto" data-trigger="#offcanvas_aside"><i class="material-icons md-apps"></i></button>
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link btn-icon" href="#">
                                <i class="material-icons md-notifications animation-shake"></i>
                                <span class="badge rounded-pill">3</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn-icon darkmode" href="#"> <i class="material-icons md-nights_stay"></i> </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="requestfullscreen nav-link btn-icon"><i class="material-icons md-cast"></i></a>
                        </li>
                        <li class="dropdown nav-item">
                            <a class="dropdown-toggle" data-bs-toggle="dropdown" href="#" id="dropdownLanguage" aria-expanded="false"><i class="material-icons md-public"></i></a>
                            <div class="dropdown-menu dropdown-menu-start" aria-labelledby="dropdownLanguage">
                                <a class="dropdown-item text-brand" href="#"><img src="{{ asset('assets/imgs/theme/flag-us.png') }}" alt="English" />English</a>
                                <a class="dropdown-item" href="#"><img src="{{ asset('assets/imgs/theme/flag-fr.png') }}" alt="Français" />Français</a>
                                <a class="dropdown-item" href="#"><img src="{{ asset('assets/imgs/theme/flag-jp.png') }}" alt="Français" />日本語</a>
                                <a class="dropdown-item" href="#"><img src="{{ asset('assets/imgs/theme/flag-cn.png') }}" alt="Français" />中国人</a>
                            </div>
                        </li>
                        <li class="dropdown nav-item">
                            <a class="dropdown-toggle" data-bs-toggle="dropdown" href="#" id="dropdownAccount" aria-expanded="false"> <img class="img-xs rounded-circle" src="{{ asset('assets/imgs/people/avatar-2.png') }}" alt="User" /></a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownAccount">
                                <a class="dropdown-item" href="{{ route('edit-profile') }}"><i class="material-icons md-perm_identity"></i>Edit Profile</a>
                                <a class="dropdown-item" href="#"><i class="material-icons md-settings"></i>Account Settings</a>
                                <a class="dropdown-item" href="#"><i class="material-icons md-account_balance_wallet"></i>Wallet</a>
                                <a class="dropdown-item" href="#"><i class="material-icons md-receipt"></i>Billing</a>
                                <a class="dropdown-item" href="#"><i class="material-icons md-help_outline"></i>Help center</a>
                              <div class="dropdown-divider"></div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                           @csrf
                        </form>

                     <a class="dropdown-item text-danger" href="#" 
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
             <i class="material-icons md-exit_to_app"></i> Logout
                     </a>

                        </li>
                    </ul>
                </div>
            </header> 
