@extends('layouts.app')

@section('content')
<div class="orders-page-wrapper">
    <div class="orders-page-container container">
        <div class="section-header">
            <div class="header-content">
                <h2>Riwayat Pesanan Saya</h2>
                <p class="header-subtitle">Kelola dan lacak semua pesanan Anda</p>
            </div>
            <div class="header-decoration">
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
            </div>
        </div>

        {{-- Menampilkan pesan sukses atau error --}}
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif


        @if($orders->isEmpty())
            <div class="empty-orders">
                <div class="empty-icon">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 7H16V6C16 3.79 14.21 2 12 2S8 3.79 8 6V7H5C3.9 7 3 7.9 3 9V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V9C21 7.9 20.1 7 19 7ZM10 6C10 4.9 10.9 4 12 4S14 4.9 14 6V7H10V6ZM19 19H5V9H19V19Z" fill="#e0e6ed"/>
                        <circle cx="12" cy="14" r="2" fill="#e0e6ed"/>
                    </svg>
                </div>
                <h3>Belum Ada Pesanan</h3>
                <p>Anda belum memiliki riwayat pesanan. Mulai berbelanja sekarang dan temukan produk favorit Anda!</p>
                <a href="{{ route('shop') }}" class="btn btn-primary btn-shop">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 7H16V6C16 3.79 14.21 2 12 2S8 3.79 8 6V7H5C3.9 7 3 7.9 3 9V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V9C21 7.9 20.1 7 19 7Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="orders-stats">
                <div class="stat-card">
                    <h4>{{ $orders->count() }}</h4>
                    <p>Total Pesanan</p>
                </div>
                <div class="stat-card">
                    <h4>{{ $orders->where('status', 'selesai')->count() }}</h4>
                    <p>Selesai</p>
                </div>
                <div class="stat-card">
                    <h4>{{ $orders->whereIn('status', ['pending', 'diproses', 'dikirim', 'menunggu_verifikasi'])->count() }}</h4>
                    <p>Sedang Proses</p>
                </div>
            </div>

            <div class="orders-list">
                @foreach ($orders as $order)
                    <article class="order-card">
                        <header class="order-card-header">
                            <div class="header-left">
                                <div class="order-number">
                                    <h3>Pesanan #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h3>
                                    <div class="order-date">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2"/><line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2"/><line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2"/><line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2"/></svg>
                                        {{ $order->created_at->format('d F Y') }}
                                    </div>
                                </div>
                            </div>
                            <div class="header-right">
                                <span class="status-badge status-{{ str_replace('_', '-', $order->status) }}">
                                    <span class="status-dot"></span>
                                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                                </span>
                                <div class="order-total">
                                    <span class="total-label">Total</span>
                                    <strong>Rp{{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </header>
                        
                        <div class="order-card-body">
                            <div class="order-summary">
                                <h4>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 11V7C16 4.79 14.21 3 12 3S8 4.79 8 7V11C6.9 11 6 11.9 6 13V19C6 20.1 6.9 21 8 21H16C17.1 21 18 20.1 18 19V13C18 11.9 17.1 11 16 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    Detail Produk ({{ $order->items->count() }} item)
                                </h4>
                                <div class="products-container">
                                    @foreach ($order->items as $item)
                                        <div class="product-item">
                                            <div class="product-image-wrapper">
                                                <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="product-image">
                                                <div class="quantity-badge">{{ $item->quantity }}</div>
                                            </div>
                                            <div class="product-details">
                                                <h5 class="product-name">{{ $item->product->name }}</h5>
                                                <div class="product-variants">
                                                    <span class="variant-tag">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 16V8C21 7.45 20.55 7 20 7H4C3.45 7 3 7.45 3 8V16C3 16.55 3.45 17 4 17H20C20.55 17 21 16.55 21 16Z" stroke="currentColor" stroke-width="2"/></svg>
                                                        {{ $item->size }}
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span class="unit-price">Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                                    <span class="price-multiply">×</span>
                                                    <span class="quantity">{{ $item->quantity }}</span>
                                                </div>
                                            </div>
                                            <div class="product-subtotal">
                                                <strong>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        
                        <footer class="order-card-footer">
                            <div class="footer-actions">
                                <a href="{{ route('order.success', $order->id) }}" class="btn btn-outline">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 12S5 4 12 4S23 12 23 12S19 20 12 20S1 12 1 12Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                                    Lihat Detail
                                </a>
                                
                                {{-- ▼▼▼ KODE YANG DIUBAH MULAI DARI SINI ▼▼▼ --}}
                                @if(in_array($order->status, ['pending', 'menunggu_verifikasi']))
                                    <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Anda yakin ingin membatalkan pesanan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" 
                                                {{ $order->status == 'menunggu_verifikasi' ? 'disabled' : '' }}
                                                title="{{ $order->status == 'menunggu_verifikasi' ? 'Tidak dapat dibatalkan setelah bukti bayar diunggah' : 'Batalkan pesanan' }}">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 6H5H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M19 6V20C19 21 18 22 17 22H7C6 22 5 21 5 20V6M8 6V4C8 3 9 2 10 2H14C15 2 16 3 16 4V6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                                {{-- ▲▲▲ KODE YANG DIUBAH SELESAI DI SINI ▲▲▲ --}}
                            </div>
                        </footer>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
    /* Style untuk Notifikasi */
    .alert {
        padding: 1rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: 0.5rem;
        text-align: center;
        font-size: 1rem;
    }
    .alert-success {
        color: #0f5132;
        background-color: #d1e7dd;
        border-color: #badbcc;
    }
    .alert-danger {
        color: #842029;
        background-color: #f8d7da;
        border-color: #f5c2c7;
    }

    .orders-page-wrapper {
        background: #f8f9fa;
        min-height: 100vh;
        padding-top: 80px;
        position: relative;
        z-index: 1;
    }

    .orders-page-container {
        padding: 40px 20px 80px;
        position: relative;
        z-index: 2;
    }

    .section-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .header-content h2 {
        font-size: clamp(28px, 5vw, 36px);
        font-weight: 800;
        color: #333;
        margin-bottom: 10px;
        text-shadow: none;
    }

    .header-subtitle {
        font-size: 16px;
        color: #6c757d;
        margin: 0;
        font-weight: 400;
    }

    .header-decoration {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 20px;
    }

    .decoration-circle {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #667eea;
        animation: pulse 2s ease-in-out infinite;
    }

    .decoration-circle:nth-child(2) {
        animation-delay: 0.3s;
    }

    .decoration-circle:nth-child(3) {
        animation-delay: 0.6s;
    }

    @keyframes pulse {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    .orders-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .stat-card h4 {
        font-size: 32px;
        font-weight: 800;
        color: #667eea;
        margin: 0 0 8px 0;
    }

    .stat-card p {
        margin: 0;
        color: #6c757d;
        font-weight: 500;
        font-size: 14px;
    }

    .empty-orders {
        text-align: center;
        padding: 60px 40px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        max-width: 500px;
        margin: 0 auto;
    }

    .empty-icon {
        margin-bottom: 24px;
        opacity: 0.6;
    }

    .empty-orders h3 {
        font-size: 24px;
        font-weight: 700;
        color: #333;
        margin-bottom: 12px;
    }

    .empty-orders p {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 32px;
        line-height: 1.6;
    }

    .btn-shop {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 14px 28px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 16px;
        box-shadow: 0 4px 16px rgba(102, 126, 234, 0.4);
        transition: all 0.3s ease;
    }

    .btn-shop:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(102, 126, 234, 0.5);
        color: white;
        text-decoration: none;
    }

    .order-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 20px;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .order-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    }

    .order-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 24px 28px;
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        border-bottom: 1px solid rgba(102, 126, 234, 0.1);
        gap: 20px;
    }

    .header-left .order-number h3 {
        margin: 0 0 8px 0;
        font-size: 20px;
        font-weight: 700;
        color: #333;
    }

    .order-date {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #6c757d;
        font-size: 14px;
    }

    .header-right {
        text-align: right;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: currentColor;
        animation: statusPulse 2s ease-in-out infinite;
    }

    @keyframes statusPulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .status-pending { background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%); color: #333; }
    .status-menunggu-verifikasi { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); color: white; }
    .status-diproses { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; }
    .status-dikirim { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color: white; }
    .status-selesai { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color: white; }
    .status-dibatalkan { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; }

    .order-total {
        text-align: right;
    }

    .total-label {
        display: block;
        font-size: 12px;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .order-total strong {
        font-size: 20px;
        font-weight: 800;
        color: #333;
    }

    .order-card-body {
        padding: 28px;
    }

    .order-summary h4 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 20px 0;
        font-size: 16px;
        font-weight: 700;
        color: #333;
    }

    .products-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: #f8f9ff;
        border-radius: 12px;
        border: 1px solid rgba(102, 126, 234, 0.1);
        transition: all 0.3s ease;
    }

    .product-item:hover {
        background: #f0f2ff;
        border-color: rgba(102, 126, 234, 0.2);
    }

    .product-image-wrapper {
        position: relative;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid white;
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }

    .quantity-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }

    .product-details {
        flex: 1;
        min-width: 0;
    }

    .product-name {
        font-weight: 700;
        font-size: 16px;
        margin: 0 0 8px 0;
        color: #333;
    }

    .product-variants {
        display: flex;
        gap: 8px;
        margin-bottom: 8px;
    }

    .variant-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .color-tag .color-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 0 0 1px rgba(0,0,0,0.1);
    }

    .product-price {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #6c757d;
    }

    .price-multiply {
        color: #999;
        font-weight: 300;
    }

    .product-subtotal {
        font-weight: 700;
        font-size: 18px;
        color: #333;
        text-align: right;
    }

    .order-card-footer {
        padding: 20px 28px;
        background: #f8f9ff;
        border-top: 1px solid rgba(102, 126, 234, 0.1);
    }

    .footer-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        flex-wrap: wrap;
        align-items: center; /* Menjaga tombol tetap sejajar */
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-outline {
        background: transparent;
        border: 2px solid #667eea;
        color: #667eea;
    }

    .btn-outline:hover {
        background: #667eea;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        color: white;
    }

    .btn-secondary:hover:not(:disabled) {
        background: linear-gradient(135deg, #5a6268 0%, #4e555b 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(108, 117, 125, 0.3);
    }
    
    .btn:disabled,
    .btn[disabled] {
        background: linear-gradient(135deg, #adb5bd 0%, #9a9fa3 100%);
        color: white;
        cursor: not-allowed;
        box-shadow: none;
        transform: none;
        opacity: 0.65;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .orders-page-wrapper {
            padding-top: 60px;
        }

        .orders-page-container {
            padding: 20px 15px 60px;
        }

        .order-card-header {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .header-right {
            text-align: left;
        }

        .product-item {
            gap: 12px;
        }

        .product-image {
            width: 60px;
            height: 60px;
        }

        .footer-actions {
            justify-content: center;
        }

        .orders-stats {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    @media (max-width: 480px) {
        .product-item {
            flex-direction: column;
            text-align: center;
            gap: 12px;
        }

        .product-details {
            order: -1;
        }

        .product-subtotal {
            text-align: center;
        }
    }
</style>
@endsection