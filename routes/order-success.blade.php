@extends('layouts.checkout')

@section('content')
<div class="success-page-container">
    <div class="success-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#28a745" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    </div>
    <h1>Pesanan Berhasil!</h1>
    <p>Terima kasih, {{ $order->nama_penerima }}. Pesanan Anda dengan ID #{{ $order->id }} sedang kami proses.</p>
    <div class="success-summary">
        <h3>Ringkasan Pesanan</h3>
        <div class="summary-row">
            <span>Subtotal Produk</span>
            <span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Ongkos Kirim</span>
            <span>Rp{{ number_format($order->ongkir, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row total-row">
            <span>Total Pembayaran</span>
            <span>Rp{{ number_format($order->total_harga, 0, ',', '.') }}</span>
        </div>
    </div>
    <a href="{{ route('shop') }}" class="btn-primary">Lanjut Belanja</a>
</div>

<style>
    .success-page-container { max-width: 600px; margin: 80px auto; padding: 40px; text-align: center; border: 1px solid #ddd; border-radius: 10px; }
    .success-page-container h1 { font-size: 28px; margin-bottom: 15px; }
    .success-page-container p { font-size: 16px; color: #555; margin-bottom: 30px; }
    .success-icon { margin-bottom: 20px; }
    .success-summary { text-align: left; margin-bottom: 30px; padding: 20px; background-color: #f8f9fa; border-radius: 8px; }
    .success-summary h3 { margin-bottom: 15px; font-size: 18px; }
</style>
@endsection