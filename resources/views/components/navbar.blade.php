<header>
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <span>GOOD CLOTHES MADE FROM GOOD HAND</span>
                <div class="top-bar-links">
                    <a href="#">Help & FAQs</a>
                    @auth
                        <a href="#">My Account</a>
                    @endauth
                    <div class="language-switcher">
                        <a href="#" class="current-lang">{{ strtoupper(app()->getLocale()) }}</a>
                        <div class="lang-dropdown">
                            <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                            <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() == 'id' ? 'active' : '' }}">ID</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav class="main-nav">
        <div class="container">
            <div class="main-nav-content">
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="1811 Store Logo">
                    <span><b>1811</b> STORE</span>
                </a>

                <button class="navbar-toggler" id="navbar-toggler">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>

                <div class="nav-links-wrapper" id="nav-links-wrapper">
                    <ul class="nav-links">
                        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">Shop</a></li>
                        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                        <li><a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.index') ? 'active' : '' }}">Contact</a></li>
                    </ul>
                </div>

                <div class="nav-icons" id="nav-icons">
                    @auth
                        <span class="navbar-username">Hi, {{ Auth::user()->name }}</span>
                        <a href="{{ route('orders.index') }}" title="My Orders">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        </a>
                        <a href="{{ route('profile.edit') }}" title="Profile">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); this.closest('form').submit();"
                                   class="logout-icon" title="Logout">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                            </a>
                        </form>
                        <a href="{{ route('cart.index') }}" title="Cart" class="cart-icon-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            @if(isset($cartItemCount) && $cartItemCount > 0)
                                <span class="cart-item-count">{{ $cartItemCount }}</span>
                            @endif
                        </a>
                    @else
                        <a href="{{ route('login') }}" title="Login/Register">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </a>
                        <a href="{{ route('cart.index') }}" title="Cart" class="cart-icon-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                             @if(isset($cartItemCount) && $cartItemCount > 0)
                                <span class="cart-item-count">{{ $cartItemCount }}</span>
                            @endif
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<style>
    /* ================================== */
    /* NAVBAR STICKY STYLING */
    /* ================================== */
    header {
        position: sticky;
        top: 0;
        z-index: 1000;
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        width: 100%;
    }

    body {
        margin: 0;
        padding: 0;
    }

    /* ================================== */
    /* CART ICON STYLING */
    /* ================================== */
    .cart-icon-container {
        position: relative;
        display: inline-block;
    }

    .cart-item-count {
        position: absolute;
        top: -8px;
        right: -8px;
        background-color: #ff4d4f;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 10px;
        font-weight: bold;
        line-height: 1;
        min-width: 18px;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    /* ================================== */
    /* ADDITIONAL NAVBAR STYLING */
    /* ================================== */
    .top-bar {
        background-color: #000000; /* UBAH: Latar belakang menjadi hitam */
        padding: 8px 0;
        font-size: 12px;
        border-bottom: 1px solid #333; /* UBAH: Garis bawah lebih gelap */
    }

    .top-bar-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .top-bar-content span {
        color: #ffffff; /* UBAH: Warna teks menjadi putih */
    }

    .top-bar-links {
        display: flex;
        align-items: center;
    }

    .top-bar-links a {
        margin-left: 15px;
        color: #ffffff; /* UBAH: Warna teks link menjadi putih */
        text-decoration: none;
    }

    .main-nav {
        background-color: #ffffff;
        padding: 15px 0;
    }

    /* ================================== */
    /* LANGUAGE SWITCHER STYLING (BARU) */
    /* ================================== */
    .language-switcher {
        position: relative;
        display: inline-block;
    }

    .language-switcher .current-lang {
        cursor: pointer;
    }

    .language-switcher .lang-dropdown {
        display: none;
        position: absolute;
        background-color: #222;
        min-width: 50px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        right: 0;
        border-radius: 4px;
        padding: 5px 0;
    }

    .language-switcher:hover .lang-dropdown {
        display: block;
    }

    .lang-dropdown a {
        color: white;
        padding: 8px 12px;
        text-decoration: none;
        display: block;
        text-align: left;
        margin: 0;
    }

    .lang-dropdown a:hover, .lang-dropdown a.active {
        background-color: #444;
    }

    .main-nav-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #333;
    }

    .logo img {
        height: 40px;
        margin-right: 10px;
    }

    .nav-links {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 30px;
    }

    .nav-links a {
        text-decoration: none;
        color: #333;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: #007bff;
    }

    .nav-icons {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .nav-icons a {
        color: #333;
        transition: color 0.3s ease;
    }

    .nav-icons a:hover {
        color: #007bff;
    }

    .navbar-username {
        font-size: 14px;
        color: #666;
        margin-right: 10px;
    }

    .navbar-toggler {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ================================== */
    /* RESPONSIVE DESIGN */
    /* ================================== */
    @media (max-width: 768px) {
        .navbar-toggler {
            display: block;
        }

        .nav-links-wrapper {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
        }

        .nav-links-wrapper.show {
            display: block;
        }

        .nav-links {
            flex-direction: column;
            gap: 15px;
        }

        .navbar-username {
            display: none;
        }

        .top-bar-content {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }

        .top-bar-links {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
    }
</style>