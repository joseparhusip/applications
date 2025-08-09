<header>
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <span>GOOD CLOTHES MADE FROM GOOD HAND</span>
                <div class="top-bar-links">
                    <a href="#">Help & FAQs</a>
                    @auth
                        {{-- Tampilkan nama user di sini jika perlu, atau link ke profile --}}
                        <a href="#">My Account</a>
                    @endauth
                    <a href="#">EN</a>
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
                        {{-- Menggunakan route name agar lebih dinamis --}}
                        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">Shop</a></li>
                        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                        <li><a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.index') ? 'active' : '' }}">Contact</a></li>
                    </ul>
                </div>

                <div class="nav-icons" id="nav-icons">
                    @auth
                        {{-- Tampilan JIKA PENGGUNA SUDAH LOGIN --}}
                        <span class="navbar-username">Hi, {{ Auth::user()->name }}</span>

                        {{-- Profile Icon --}}
                        <a href="{{ route('profile.edit') }}" title="Profile">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                               this.closest('form').submit();"
                                       class="logout-icon" title="Logout">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                            </a>
                        </form>

                        {{-- Cart Icon dengan jumlah item --}}
                        <a href="{{ route('cart.index') }}" title="Cart" class="cart-icon-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            @if(isset($cartItemCount) && $cartItemCount > 0)
                                <span class="cart-item-count">{{ $cartItemCount }}</span>
                            @endif
                        </a>
                    @else
                        {{-- Tampilan JIKA PENGGUNA BELUM LOGIN (GUEST) --}}
                        <a href="{{ route('login') }}" title="Login/Register">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </a>
                        {{-- Cart Icon dengan jumlah item untuk guest (jika diimplementasikan) --}}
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
    /* Tambahan CSS untuk badge jumlah item di keranjang */
    .cart-icon-container {
        position: relative;
        display: inline-block;
    }

    .cart-item-count {
        position: absolute;
        top: -8px; /* Sesuaikan posisi vertikal */
        right: -8px; /* Sesuaikan posisi horizontal */
        background-color: #ff4d4f; /* Warna merah untuk badge */
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 10px;
        font-weight: bold;
        line-height: 1;
        min-width: 18px; /* Pastikan badge cukup lebar untuk 2 digit */
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
</style>
