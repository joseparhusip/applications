@extends('layouts.app')

@section('content')
<section class="cart-page container">
    <h1 class="page-title">Shopping Cart</h1>

    <div class="cart-layout">
        <div class="cart-items-list">
            {{-- DIUBAH: Gunakan metode isNotEmpty() untuk koleksi dan variabel $cartItems --}}
            @if($cartItems->isNotEmpty())
                <div class="cart-item-header">
                    <h4>PRODUCT</h4>
                    <h4>SIZE</h4>
                    <h4>QUANTITY</h4>
                    <h4>TOTAL</h4>
                </div>
            @endif

            @php $total = 0; @endphp

            {{-- DIUBAH: Loop melalui $cartItems as $item --}}
            @forelse ($cartItems as $item)
                {{-- Kalkulasi total berdasarkan data dari database dan relasi product --}}
                @php $total += $item->product->price * $item->quantity; @endphp
                <div class="cart-item">
                    <div class="cart-item-product">
                        {{-- Ambil data dari relasi: $item->product->property --}}
                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}">
                        <div>
                            <p class="item-name">T-shirt from 1811</p>
                        </div>
                    </div>
                    <div class="cart-item-size">
                        {{-- Ambil data langsung dari item --}}
                        <p>{{ $item->size }}</p>
                    </div>
                    <div class="cart-item-quantity">
                        {{-- DIUBAH: Form action menunjuk ke route dengan ID item keranjang ($item->id) --}}
                        <form method="POST" action="{{ route('cart.update', $item->id) }}" class="quantity-selector">
                            @csrf
                            <button type="submit" name="action" value="decrease" class="quantity-btn">-</button>
                            <input type="text" value="{{ $item->quantity }}" readonly>
                            <button type="submit" name="action" value="increase" class="quantity-btn">+</button>
                        </form>
                    </div>
                    <div class="cart-item-total">
                        <p>Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                    </div>
                    <div class="cart-item-remove">
                        {{-- DIUBAH: Form action menunjuk ke route dengan ID item keranjang ($item->id) --}}
                        <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                            @csrf
                            <button type="submit">&times;</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="cart-empty">
                    <p>Keranjang belanja Anda kosong.</p>
                    <a href="{{ url('/shop') }}" class="btn btn-primary">Lanjut Belanja</a>
                </div>
            @endforelse
        </div>

        {{-- DIUBAH: Gunakan $cartItems->isNotEmpty() untuk memeriksa ringkasan --}}
        @if($cartItems->isNotEmpty())
        <div class="cart-summary">
            <h2>CART TOTAL</h2>
            <div class="summary-row">
                <span>Subtotal</span>
                <span class="price">Rp{{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row total-row">
                <span>Total</span>
                <span class="price">Rp{{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('checkout.index') }}" class="btn btn-checkout">CHECKOUT</a>
        </div>
        @endif
    </div>
</section>

<style>
/* ===== MAIN CART PAGE SPACING ===== */
.cart-page {
    margin-top: 80px; /* Jarak dari navbar */
    margin-bottom: 60px; /* Jarak ke footer */
    min-height: 70vh;
}

/* ===== PAGE TITLE ===== */
.page-title {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 3rem; /* Jarak ke cart layout */
    text-transform: uppercase;
    letter-spacing: 2px;
}

/* ===== CART LAYOUT ===== */
.cart-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem; /* Jarak antara cart items dan summary */
    align-items: flex-start;
    margin-bottom: 2rem;
}

/* ===== CART ITEMS LIST ===== */
.cart-items-list {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    border: 1px solid #f0f0f0;
}

/* ===== CART ITEM HEADER ===== */
.cart-item-header {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 1rem;
    padding: 1.5rem 2rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 2px solid #dee2e6;
    margin-bottom: 0;
}

.cart-item-header h4 {
    font-size: 0.9rem;
    font-weight: 600;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
    text-align: center;
}

.cart-item-header h4:first-child {
    text-align: left;
}

/* ===== CART ITEMS ===== */
.cart-item {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr auto;
    gap: 1rem;
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #f0f0f0;
    align-items: center;
    transition: all 0.3s ease;
    margin-bottom: 0;
}

.cart-item:hover {
    background: #f8f9fa;
    transform: translateX(5px);
}

.cart-item:last-child {
    border-bottom: none;
}

/* ===== CART ITEM PRODUCT ===== */
.cart-item-product {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.cart-item-product img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.item-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin: 0;
    line-height: 1.4;
}

/* ===== CART ITEM SIZE ===== */
.cart-item-size {
    text-align: center;
}

.cart-item-size p {
    font-size: 1rem;
    font-weight: 500;
    color: #666;
    margin: 0;
    background: #f8f9fa;
    padding: 8px 12px;
    border-radius: 20px;
    display: inline-block;
    min-width: 40px;
}

/* ===== QUANTITY SELECTOR ===== */
.cart-item-quantity {
    display: flex;
    justify-content: center;
}

.quantity-selector {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9ecef;
}

.quantity-btn {
    width: 35px;
    height: 35px;
    border: none;
    background: #fff;
    color: #007bff;
    font-size: 1.2rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.quantity-btn:hover {
    background: #007bff;
    color: white;
    transform: scale(1.1);
}

.quantity-selector input {
    width: 50px;
    height: 35px;
    text-align: center;
    border: none;
    background: transparent;
    font-weight: 600;
    color: #333;
    font-size: 1rem;
}

/* ===== CART ITEM TOTAL ===== */
.cart-item-total {
    text-align: center;
}

.cart-item-total p {
    font-size: 1.1rem;
    font-weight: 700;
    color: #8A63D2;
    margin: 0;
}

/* ===== CART ITEM REMOVE ===== */
.cart-item-remove {
    margin-left: 1rem;
}

.cart-item-remove button {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: none;
    background: #fff;
    color: #dc3545;
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 10px rgba(220, 53, 69, 0.1);
    border: 1px solid #f8d7da;
}

.cart-item-remove button:hover {
    background: #dc3545;
    color: white;
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
}

/* ===== CART EMPTY ===== */
.cart-empty {
    text-align: center;
    padding: 4rem 2rem;
    color: #666;
}

.cart-empty p {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    color: #999;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
    text-decoration: none;
    color: white;
}

/* ===== CART SUMMARY ===== */
.cart-summary {
    background: #fff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid #f0f0f0;
    position: sticky;
    top: 100px;
    height: fit-content;
}

.cart-summary h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 2rem; /* Jarak ke summary rows */
    text-transform: uppercase;
    letter-spacing: 1px;
    text-align: center;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 1rem;
}

/* ===== SUMMARY ROWS ===== */
.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem; /* Jarak antar summary row */
    padding: 0.5rem 0;
    font-size: 1.1rem;
}

.summary-row span:first-child {
    color: #666;
    font-weight: 500;
}

.summary-row .price {
    font-weight: 700;
    color: #333;
}

.total-row {
    border-top: 2px solid #f0f0f0;
    padding-top: 1.5rem;
    margin-bottom: 2rem; /* Jarak ke checkout button */
    margin-top: 1rem;
    font-size: 1.3rem;
    font-weight: 700;
}

.total-row span:first-child {
    color: #333;
    font-weight: 700;
    text-transform: uppercase;
}

.total-row .price {
    color: #8A63D2;
    font-size: 1.4rem;
}

/* ===== CHECKOUT BUTTON ===== */
.btn-checkout {
    width: 100%;
    background: linear-gradient(135deg, #8A63D2 0%, #6B46C1 100%);
    color: white;
    padding: 15px 30px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.1rem;
    text-align: center;
    transition: all 0.3s ease;
    display: block;
    box-shadow: 0 4px 15px rgba(138, 99, 210, 0.3);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 1rem;
}

.btn-checkout:hover {
    background: linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%);
    transform: translateY(-3px);
    box-shadow: 0 6px 25px rgba(138, 99, 210, 0.4);
    text-decoration: none;
    color: white;
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 1024px) {
    .cart-page {
        margin-top: 60px;
        margin-bottom: 50px;
    }
    
    .page-title {
        font-size: 2.2rem;
        margin-bottom: 2.5rem;
    }
    
    .cart-layout {
        gap: 2.5rem;
    }
    
    .cart-summary {
        top: 80px;
    }
}

@media (max-width: 768px) {
    .cart-page {
        margin-top: 50px;
        margin-bottom: 40px;
    }
    
    .page-title {
        font-size: 2rem;
        margin-bottom: 2rem;
    }
    
    .cart-layout {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .cart-item-header {
        display: none; /* Hide header on mobile */
    }
    
    .cart-item {
        grid-template-columns: 1fr;
        gap: 1rem;
        padding: 1.5rem;
        text-align: center;
        border-radius: 15px;
        margin-bottom: 1rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .cart-item:hover {
        transform: none;
    }
    
    .cart-item-product {
        justify-content: center;
        flex-direction: column;
        text-align: center;
    }
    
    .cart-item-product img {
        width: 100px;
        height: 100px;
    }
    
    .cart-summary {
        position: static;
        margin-top: 2rem;
    }
    
    .cart-summary h2 {
        margin-bottom: 1.5rem;
    }
    
    .summary-row {
        margin-bottom: 1.2rem;
    }
    
    .total-row {
        margin-bottom: 1.5rem;
    }
}

@media (max-width: 480px) {
    .cart-page {
        margin-top: 40px;
        margin-bottom: 30px;
    }
    
    .page-title {
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
    }
    
    .cart-layout {
        gap: 1.5rem;
    }
    
    .cart-item {
        padding: 1rem;
        margin-bottom: 0.8rem;
    }
    
    .cart-item-product img {
        width: 80px;
        height: 80px;
    }
    
    .item-name {
        font-size: 1rem;
    }
    
    .cart-summary {
        padding: 1.5rem;
    }
    
    .cart-summary h2 {
        font-size: 1.3rem;
        margin-bottom: 1.2rem;
    }
    
    .summary-row {
        font-size: 1rem;
        margin-bottom: 1rem;
    }
    
    .total-row {
        font-size: 1.2rem;
        margin-bottom: 1.2rem;
    }
    
    .btn-checkout {
        padding: 12px 25px;
        font-size: 1rem;
    }
}
</style>
@endsection