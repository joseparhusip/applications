@extends('layouts.app')

@section('content')

    <section class="hero">
        <div class="hero-image">
            <img src="{{ asset('asset/img/baju-hitam.png') }}" alt="Model wearing black t-shirt">
        </div>
        <div class="hero-text">
            <p>Men Collection from 1811</p>
            <h1>NEW ARRIVALS</h1>
            <div class="hero-buttons">
                <a href="{{ route('shop') }}" class="btn btn-primary">SHOP NOW</a>
                <a href="{{ route('design.custom') }}" class="btn btn-gradient">Design Your T-Shirt</a> {{-- Perubahan di sini --}}
            </div>
        </div>
    </section>

    <section class="categories container">
        <div class="category-card">
            <img src="{{ asset('asset/img/women-style.png') }}" alt="Women Style">
        </div>
        <div class="category-card">
            <img src="{{ asset('asset/img/men-style.png') }}" alt="Men Style">
        </div>
    </section>

    <section class="product-overview container">
        <div class="section-header">
            <h2>PRODUCT OVERVIEW</h2>
            <a href="{{ route('design.custom') }}" class="btn btn-gradient">Design Your T-Shirt</a> {{-- Perubahan di sini --}}
        </div>
        
        <div class="product-filters">
            <a href="{{ route('home') }}" class="{{ !$currentCategorySlug ? 'active' : '' }}">All Products</a>
            @foreach ($categories as $category)
                <a href="{{ route('home', ['category' => $category->slug]) }}" class="{{ $currentCategorySlug == $category->slug ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <div class="product-grid">
            @forelse ($products as $product)
                <div class="product-card-wrapper">
                    <a href="{{ route('product.detail', ['id' => $product->id]) }}" class="product-card-link">
                        <div class="product-card">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            <div class="product-info">
                                <div class="product-details">
                                    <h3>{{ $product->name }}</h3>
                                    <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                    <form action="{{ route('cart.add', ['id' => $product->id]) }}" method="POST" class="add-to-cart-form-home">
                        @csrf
                        <input type="hidden" name="size" value="M"> 
                        <input type="hidden" name="color" value="Black"> 
                        <button type="submit" class="add-to-cart-btn-home" title="Tambah ke Keranjang">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        </button>
                    </form>
                </div>
            @empty
                <p>Tidak ada produk yang ditemukan untuk kategori ini.</p>
            @endforelse
        </div>

        <div class="load-more">
            <a href="#" class="btn btn-secondary">LOAD MORE</a>
        </div>
    </section>

    <style>
        /* Spacing untuk Men dan Women Style terhadap navbar */
        .categories {
            margin-top: 80px; /* Jarak dari navbar */
            margin-bottom: 60px; /* Jarak ke section berikutnya */
        }

        /* Spacing untuk section Product Overview */
        .product-overview {
            margin-top: 60px; /* Jarak dari categories */
            margin-bottom: 40px; /* Jarak ke footer */
        }

        /* Spacing untuk kategori filter ke product grid */
        .product-filters {
            margin-bottom: 40px; /* Jarak ke product grid */
        }

        /* Spacing untuk load more */
        .load-more {
            margin-top: 50px; /* Jarak dari product grid */
            margin-bottom: 60px; /* Jarak ke footer */
        }

        /* CSS Tambahan untuk home.blade.php */
        .product-card-wrapper {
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

        .product-card-wrapper:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            border-color: #e0e0e0;
        }

        .product-card-link {
            display: block;
            text-decoration: none;
            color: inherit;
            flex-grow: 1;
        }

        .product-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card-wrapper:hover .product-card img {
            transform: scale(1.08);
        }

        .product-info {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-grow: 1;
        }

        .product-details h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            line-height: 1.4;
        }

        .product-info p {
            font-size: 15px;
            font-weight: 700;
            color: #8A63D2;
            margin-bottom: 0;
        }

        .add-to-cart-form-home {
            position: absolute;
            bottom: 15px;
            right: 15px;
            z-index: 10;
        }

        .add-to-cart-btn-home {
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

        .add-to-cart-btn-home:hover {
            background: #8A63D2;
            color: white;
            transform: scale(1.1);
            border-color: #8A63D2;
        }

        .add-to-cart-btn-home svg {
            display: block;
        }

        /* Responsive adjustments for spacing */
        @media (max-width: 768px) {
            .categories {
                margin-top: 60px;
                margin-bottom: 40px;
            }
            
            .product-overview {
                margin-top: 40px;
                margin-bottom: 30px;
            }
            
            .product-filters {
                margin-bottom: 30px;
            }
            
            .load-more {
                margin-top: 40px;
                margin-bottom: 40px;
            }

            /* Existing responsive styles */
            .product-card img {
                height: 200px;
            }
            .product-info {
                padding: 15px;
            }
            .product-details h3 {
                font-size: 14px;
            }
            .product-info p {
                font-size: 13px;
            }
            .add-to-cart-form-home {
                bottom: 10px;
                right: 10px;
            }
            .add-to-cart-btn-home {
                padding: 8px;
            }
            .add-to-cart-btn-home svg {
                width: 20px;
                height: 20px;
            }
        }

        @media (max-width: 480px) {
            .categories {
                margin-top: 50px;
                margin-bottom: 30px;
            }
            
            .product-overview {
                margin-top: 30px;
                margin-bottom: 20px;
            }
            
            .product-filters {
                margin-bottom: 25px;
            }
            
            .load-more {
                margin-top: 30px;
                margin-bottom: 30px;
            }

            /* Existing responsive styles */
            .product-card img {
                height: 250px;
            }
        }
    </style>
@endsection