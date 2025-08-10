@extends('layouts.app')

@section('content')

<section class="shop-page container">
    {{-- HEADER UTAMA DENGAN LAYOUT TETAP --}}
    <div class="shop-header-fixed">
        {{-- BARIS PERTAMA: SEARCH DAN DESIGN BUTTON --}}
        <div class="header-row-1">
            <div class="search-section">
                <form method="GET" action="{{ route('shop') }}" class="search-form">
                    @if($currentCategorySlug)
                        <input type="hidden" name="category" value="{{ $currentCategorySlug }}">
                    @endif
                    
                    <div class="search-input-wrapper">
                        <input type="text" 
                               name="search" 
                               value="{{ $searchQuery ?? '' }}" 
                               placeholder="Cari produk..." 
                               class="search-input">
                        <button type="submit" class="search-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="design-button">
                <a href="{{ route('design.custom') }}" class="btn btn-gradient">Design Your T-Shirt</a>
            </div>
        </div>

        {{-- BARIS KEDUA: KATEGORI FILTER --}}
        <div class="header-row-2">
            <div class="product-filters">
                <a href="{{ route('shop', $searchQuery ? ['search' => $searchQuery] : []) }}" 
                   class="{{ !$currentCategorySlug ? 'active' : '' }}">All Products</a>
                @foreach ($categories as $category)
                    <a href="{{ route('shop', array_filter(['category' => $category->slug, 'search' => $searchQuery])) }}" 
                       class="{{ $currentCategorySlug == $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- BARIS KETIGA: SEARCH RESULT INFO (JIKA ADA) --}}
        @if($searchQuery)
            <div class="header-row-3">
                <div class="search-result-info">
                    <div class="search-result-badge">
                        <span class="search-icon">🔍</span>
                        <span class="search-text">Hasil pencarian: <strong>"{{ $searchQuery }}"</strong></span>
                        <span class="result-count">({{ $products->count() }} produk)</span>
                        <a href="{{ route('shop', $currentCategorySlug ? ['category' => $currentCategorySlug] : []) }}" class="clear-search-btn">
                            ✕ Hapus
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- DIVIDER --}}
    <div class="header-divider"></div>

    {{-- PRODUCT GRID DENGAN POSISI TETAP --}}
    <div class="product-grid-container">
        <div class="product-grid-fixed">
            @forelse ($products as $product)
                <div class="product-card-wrapper-fixed"> 
                    {{-- ==================== PERBAIKAN 1 DI SINI ==================== --}}
                    <a href="{{ route('product.detail', $product) }}" class="product-card-link">
                        <div class="product-card-fixed">
                            <div class="product-image-container">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            </div>
                            <div class="product-info-fixed">
                                <div class="product-details-fixed">
                                    <h3>{{ $product->name }}</h3>
                                    <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <small class="product-category">{{ $product->category->name }}</small>
                                </div>
                            </div>
                        </div>
                    </a>
                    {{-- ==================== PERBAIKAN 2 DI SINI ==================== --}}
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="add-to-cart-form-fixed-shop">
                        @csrf
                        <input type="hidden" name="size" value="M"> 
                        <input type="hidden" name="color" value="Black"> 
                        <button type="submit" class="add-to-cart-btn-fixed-shop" title="Tambah ke Keranjang">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            @empty
                <div class="no-products">
                    @if($searchQuery)
                        <p>Tidak ada produk yang ditemukan untuk pencarian "<strong>{{ $searchQuery }}</strong>"</p>
                        <a href="{{ route('shop') }}" class="btn btn-secondary">Lihat Semua Produk</a>
                    @elseif($currentCategorySlug)
                        <p>Tidak ada produk yang ditemukan untuk kategori ini.</p>
                    @else
                        <p>Belum ada produk tersedia.</p>
                    @endif
                </div>
            @endforelse
        </div>
    </div>

    <div class="load-more">
        <a href="#" class="btn btn-secondary">LOAD MORE</a>
    </div>
</section>

{{-- CSS STYLING YANG DIPERBAIKI --}}
<style>
/* ===== MAIN SHOP PAGE SPACING ===== */
.shop-page {
    margin-top: 80px; /* Jarak dari navbar */
    margin-bottom: 60px; /* Jarak ke footer */
}

/* ===== CONTAINER UTAMA DENGAN LAYOUT TETAP ===== */
.shop-header-fixed {
    width: 100%;
    margin-bottom: 0;
    position: relative;
}

/* ===== BARIS 1: SEARCH & DESIGN BUTTON ===== */
.header-row-1 {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
    margin-bottom: 1.5rem;
    min-height: 50px;
}

.search-section {
    flex: 1 1 400px;
    max-width: 500px;
}

.search-form {
    width: 100%;
}

.search-input-wrapper {
    display: flex;
    border: 2px solid #e1e1e1;
    border-radius: 25px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 45px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.search-input-wrapper:focus-within {
    border-color: #007bff;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.15);
}

.search-input {
    flex: 1;
    padding: 12px 20px;
    border: none;
    outline: none;
    font-size: 15px;
    background: transparent;
    font-family: 'Poppins', sans-serif;
}

.search-input::placeholder {
    color: #999;
    font-weight: 400;
}

.search-btn {
    padding: 12px 18px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 50px;
}

.search-btn:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: scale(1.05);
}

.design-button {
    flex: 0 0 auto;
}

.btn-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 24px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    white-space: nowrap;
}

.btn-gradient:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    text-decoration: none;
    color: white;
}

/* ===== BARIS 2: KATEGORI FILTER ===== */
.header-row-2 {
    margin-bottom: 2rem; /* Jarak ke divider atau product grid */
    min-height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-filters {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    flex-wrap: wrap;
    align-items: center;
}

.product-filters a {
    text-decoration: none;
    color: #666;
    font-weight: 500;
    padding: 12px 20px;
    border-radius: 25px;
    transition: all 0.3s ease;
    white-space: nowrap;
    font-size: 14px;
}

.product-filters a:hover,
.product-filters a.active {
    color: #007bff;
    background: rgba(0, 123, 255, 0.1);
    transform: translateY(-1px);
}

/* ===== BARIS 3: SEARCH RESULT INFO ===== */
.header-row-3 {
    margin-bottom: 2rem; /* Jarak ke divider */
    min-height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.search-result-info {
    width: 100%;
    display: flex;
    justify-content: center;
}

.search-result-badge {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
    border: 1px solid #e3f2fd;
    border-left: 4px solid #007bff;
    border-radius: 30px;
    padding: 10px 20px;
    font-size: 14px;
    color: #555;
    box-shadow: 0 4px 20px rgba(0, 123, 255, 0.12);
    max-width: 100%;
    flex-wrap: wrap;
    justify-content: center;
}

.search-icon {
    font-size: 16px;
}

.search-text {
    font-weight: 500;
}

.search-text strong {
    color: #007bff;
    font-weight: 700;
}

.result-count {
    color: #666;
    font-weight: 400;
    font-size: 13px;
}

.clear-search-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #dc3545;
    text-decoration: none;
    font-weight: 600;
    font-size: 12px;
    padding: 4px 10px;
    background: rgba(220, 53, 69, 0.1);
    border-radius: 15px;
    transition: all 0.3s ease;
}

.clear-search-btn:hover {
    background: rgba(220, 53, 69, 0.2);
    transform: scale(1.05);
    text-decoration: none;
    color: #c82333;
}

/* ===== DIVIDER ===== */
.header-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, #e1e5e9 50%, transparent 100%);
    margin: 2rem 0; /* Jarak atas dan bawah divider */
    opacity: 0.5;
}

/* ===== PRODUCT GRID CONTAINER DENGAN POSISI TETAP ===== */
.product-grid-container {
    width: 100%;
    position: relative;
    min-height: 400px;
    margin-bottom: 3rem; /* Jarak ke load more button */
}

.product-grid-fixed {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-bottom: 2rem;
    width: 100%;
    position: relative;
}

/* ===== PRODUCT CARD STYLING ===== */
.product-card-wrapper-fixed {
    position: relative;
    display: flex;
    flex-direction: column;
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.4s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    border: 1px solid #f0f0f0;
}

.product-card-wrapper-fixed:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    border-color: #e0e0e0;
}

.product-card-fixed {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.product-image-container {
    width: 100%;
    height: 280px;
    overflow: hidden;
    background-color: #f8f9fa;
    position: relative;
}

.product-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.product-card-wrapper-fixed:hover .product-image-container img {
    transform: scale(1.08);
}

.product-info-fixed {
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-grow: 1;
}

.product-details-fixed h3 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
    line-height: 1.4;
}

.product-price {
    font-size: 15px;
    font-weight: 700;
    color: #8A63D2;
    margin-bottom: 6px;
}

.product-category {
    color: #888;
    font-size: 12px;
    font-style: italic;
    display: block;
}

.add-to-cart-form-fixed-shop {
    position: absolute;
    bottom: 15px;
    right: 15px;
    z-index: 10;
}

.add-to-cart-btn-fixed-shop {
    flex-shrink: 0;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 50%;
    transition: all 0.3s ease;
    cursor: pointer;
    border: 2px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #555;
}

.add-to-cart-btn-fixed-shop:hover {
    background: #8A63D2;
    color: white;
    transform: scale(1.1);
    border-color: #8A63D2;
}

.add-to-cart-btn-fixed-shop svg {
    display: block;
}

/* ===== NO PRODUCTS ===== */
.no-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    color: #666;
}

.no-products p {
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
}

/* ===== LINK STYLING ===== */
.product-card-link {
    display: block;
    text-decoration: none;
    color: inherit;
    height: 100%;
    flex-grow: 1;
}

.product-card-link:hover {
    text-decoration: none;
    color: inherit;
}

/* ===== LOAD MORE BUTTON ===== */
.load-more {
    text-align: center;
    margin: 3rem 0 4rem 0; /* Jarak atas dan bawah untuk load more */
}

.btn-secondary {
    background: #6c757d;
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-block;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    text-decoration: none;
    color: white;
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 1024px) {
    .shop-page {
        margin-top: 60px;
        margin-bottom: 50px;
    }
    
    .header-row-1 {
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    
    .search-section {
        min-width: 300px;
        flex: 1 1 350px;
    }
    
    .product-filters {
        gap: 1.2rem;
    }
    
    .product-grid-fixed {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 25px;
    }
    
    .product-grid-container {
        margin-bottom: 2.5rem;
    }
    
    .load-more {
        margin: 2.5rem 0 3rem 0;
    }
}

@media (max-width: 768px) {
    .shop-page {
        margin-top: 50px;
        margin-bottom: 40px;
    }
    
    .header-row-1 {
        flex-direction: column;
        align-items: stretch;
        gap: 1rem;
        min-height: auto;
        margin-bottom: 1.2rem;
    }
    
    .search-section {
        order: 1;
        min-width: auto;
    }
    
    .design-button {
        order: 2;
        text-align: center;
    }
    
    .header-row-2 {
        min-height: auto;
        margin-bottom: 1.5rem;
    }
    
    .product-filters {
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .product-filters a {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .header-row-3 {
        min-height: auto;
        margin-bottom: 1.5rem;
    }
    
    .search-result-badge {
        flex-direction: column;
        gap: 8px;
        padding: 16px;
        text-align: center;
    }
    
    .header-divider {
        margin: 1.5rem 0;
    }
    
    .product-grid-container {
        margin-bottom: 2rem;
    }
    
    .product-grid-fixed {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .product-image-container {
        height: 200px;
    }
    
    .product-info-fixed {
        padding: 15px;
    }
    
    .product-details-fixed h3 {
        font-size: 14px;
    }
    
    .product-price {
        font-size: 13px;
    }
    .add-to-cart-form-fixed-shop {
        bottom: 10px;
        right: 10px;
    }
    .add-to-cart-btn-fixed-shop {
        padding: 8px;
    }
    .add-to-cart-btn-fixed-shop svg {
        width: 16px;
        height: 16px;
    }
    
    .load-more {
        margin: 2rem 0 3rem 0;
    }
}

@media (max-width: 480px) {
    .shop-page {
        margin-top: 40px;
        margin-bottom: 30px;
    }
    
    .search-input-wrapper {
        height: 40px;
    }
    
    .header-row-2 {
        margin-bottom: 1.2rem;
    }
    
    .header-row-3 {
        margin-bottom: 1.2rem;
    }
    
    .header-divider {
        margin: 1.2rem 0;
    }
    
    .product-grid-container {
        margin-bottom: 1.5rem;
    }
    
    .product-grid-fixed {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .product-image-container {
        height: 250px;
    }
    
    .load-more {
        margin: 1.5rem 0 2rem 0;
    }
}
</style>

@endsection