@extends('layouts.checkout')

@section('content')
<div class="checkout-page-container">
    <div class="checkout-header">
        <a href="{{ route('cart.index') }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
    </div>

    <h1 class="checkout-title">DETAIL PESANAN</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="checkout-layout">
        {{-- Kolom Kiri: Form Pengiriman --}}
        <div class="checkout-form">
            {{-- Form utama untuk melakukan pesanan --}}
            <form action="{{ route('checkout.placeOrder') }}" method="POST">
                @csrf
                <h3>Alamat Pengiriman</h3>
                <div class="form-group-checkout">
                    <input type="text" name="nama_penerima" placeholder="Nama Lengkap" value="{{ old('nama_penerima', Auth::user()->name) }}" required>
                    @error('nama_penerima')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                 <div class="form-group-checkout">
                    <input type="text" name="email_telepon" placeholder="Email / Nomor Telepon" value="{{ old('email_telepon', Auth::user()->email) }}" required>
                    @error('email_telepon')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                <div class="form-group-checkout">
                    <textarea name="alamat_lengkap" placeholder="Alamat Lengkap" rows="4" required>{{ old('alamat_lengkap') }}</textarea>
                    @error('alamat_lengkap')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                 <div class="form-group-checkout">
                    <input type="text" name="provinsi" placeholder="Provinsi" value="{{ old('provinsi') }}" required>
                    @error('provinsi')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                <div class="form-group-checkout">
                    <input type="text" name="kota" placeholder="Kota" value="{{ old('kota') }}" required>
                    @error('kota')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                <div class="form-group-checkout">
                    <input type="text" name="kecamatan" placeholder="Kecamatan" value="{{ old('kecamatan') }}" required>
                    @error('kecamatan')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                <div class="form-group-checkout">
                    <input type="text" name="kode_pos" placeholder="Kode Pos" value="{{ old('kode_pos') }}" required>
                    @error('kode_pos')<span class="error-message">{{ $message }}</span>@enderror
                </div>
                <div class="form-group-checkout">
                    <textarea name="catatan" placeholder="Catatan (opsional)" rows="3">{{ old('catatan') }}</textarea>
                </div>
                
                {{-- Bagian Pilihan Metode Pembayaran --}}
                <h3 style="margin-top: 2rem;">Metode Pembayaran</h3>
                <div class="payment-method-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="bca" required>
                        <span class="payment-option-text">Virtual Account BCA</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="bni" required>
                        <span class="payment-option-text">Virtual Account BNI</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="bri" required>
                        <span class="payment-option-text">Virtual Account BRI</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="mandiri" required>
                        <span class="payment-option-text">Virtual Account Mandiri</span>
                    </label>
                    @error('payment_method')<span class="error-message">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn-belanja-kuy">BUAT PESANAN</button>
            </form>
        </div>

        {{-- Kolom Kanan: Ringkasan Pesanan --}}
        <div class="checkout-summary">
            <h2>Ringkasan Pesanan</h2>
            <div class="summary-items-header">
                <span>PRODUCT</span>
                <span>SIZE</span>
                <span>QUANTITY</span>
            </div>
            @php 
                $subtotal = 0;
                $ongkir = 25000;
                $biaya_lain = 10000;
            @endphp
            @foreach ($cartItems as $item)
                @php $subtotal += $item->product->price * $item->quantity; @endphp
                <div class="summary-item">
                    <div class="summary-item-product">
                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}">
                        <p>T-shirt from 1811</p>
                    </div>
                    <div class="summary-item-size"><p>{{ $item->size }}</p></div>
                    <div class="summary-item-quantity">
                        <p>x {{ $item->quantity }}</p>
                    </div>
                </div>
            @endforeach

            <div class="summary-breakdown">
                <div class="breakdown-row">
                    <span>Subtotal Produk</span>
                    <span class="price">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="breakdown-row">
                    <span>Ongkos kirim</span>
                    <span class="price">Rp{{ number_format($ongkir, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span class="price">Rp{{ number_format($subtotal + $ongkir, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<style>
/* CSS Tambahan untuk Checkout Page */
.payment-method-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 1rem;
}

.payment-option {
    display: flex;
    align-items: center;
    padding: 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    background-color: #f9f9f9;
}

.payment-option:hover {
    border-color: #667eea;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
}

.payment-option input[type="radio"] {
    margin-right: 15px;
    transform: scale(1.2);
}

.payment-option-text {
    font-weight: 500;
    color: #4a5568;
}

.payment-option:has(input[type="radio"]:checked) {
    border-color: #667eea;
    background-color: #eef2ff;
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.15);
}

.payment-option:has(input[type="radio"]:checked) .payment-option-text {
    color: #333;
    font-weight: 600;
}
</style>
@endsection