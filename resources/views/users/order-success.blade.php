@extends('layouts.checkout')

@section('content')
<div class="success-page-container">
    <div class="success-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#28a745" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    </div>
    <h1>Pesanan Berhasil!</h1>
    <p>Terima kasih, {{ $order->nama_penerima }}. Pesanan Anda dengan ID #{{ $order->id }} sedang kami proses.</p>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Bagian Pembayaran hanya tampil jika status masih 'pending' --}}
    @if ($order->status == 'pending')
        <div class="payment-info">
            <h3>Instruksi Pembayaran</h3>
            <p>Segera selesaikan pembayaran ke:</p>
            <div class="bank-details">
                @php
                    $bankLogo = '';
                    $bankName = '';
                    switch ($order->payment_method) {
                        case 'bca':
                            $bankLogo = 'asset/img/method-bca.png';
                            $bankName = 'Virtual Account BCA';
                            break;
                        case 'bni':
                            $bankLogo = 'asset/img/method-bni.png';
                            $bankName = 'Virtual Account BNI';
                            break;
                        case 'bri':
                            $bankLogo = 'asset/img/method-bri.png';
                            $bankName = 'Virtual Account BRI';
                            break;
                        case 'mandiri':
                            $bankLogo = 'asset/img/method-mandiri.png';
                            $bankName = 'Virtual Account Mandiri';
                            break;
                    }
                @endphp
                @if ($bankLogo)
                    <img src="{{ asset($bankLogo) }}" alt="{{ $bankName }}" class="bank-logo">
                    <div class="va-info">
                        <p class="bank-name">{{ $bankName }}</p>
                        <p class="va-number">7771234567890123</p>
                        <p class="va-note">Proses verifikasi kurang dari 10 menit setelah pembayaran berhasil.</p>
                    </div>
                @endif
            </div>
            
            {{-- BAGIAN BARU: Formulir Unggah Bukti Pembayaran --}}
            <div class="upload-form-container">
                <form action="{{ route('order.upload.payment', $order->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <h4>Unggah Bukti Pembayaran</h4>
                    <p class="upload-note">Pastikan Anda telah melakukan pembayaran sebelum mengunggah. Ukuran file maksimal 3MB (JPG, JPEG, PNG).</p>
                    <div class="form-group-upload">
                        <input type="file" name="payment_proof" id="payment_proof" required>
                        @error('payment_proof')<span class="error-message">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn-primary">Kirim Bukti Pembayaran</button>
                </form>
            </div>
            {{-- Akhir BAGIAN BARU --}}
        </div>
    @elseif ($order->status == 'menunggu_verifikasi')
        <div class="verification-info">
            <h3>Bukti Pembayaran Terkirim ✅</h3>
            <p>Bukti pembayaran Anda telah kami terima dan sedang dalam proses verifikasi. Kami akan memberitahu Anda setelah pesanan diproses.</p>
            <img src="{{ asset('storage/' . $order->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="payment-proof-image">
        </div>
    @endif
    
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
    .success-page-container {
        max-width: 600px;
        margin: 80px auto;
        padding: 40px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 10px;
        background-color: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .success-page-container h1 {
        font-size: 28px;
        margin-bottom: 15px;
        color: #333;
    }
    .success-page-container p {
        font-size: 16px;
        color: #555;
        margin-bottom: 30px;
    }
    .success-icon {
        margin-bottom: 20px;
    }
    .success-summary {
        text-align: left;
        margin-bottom: 30px;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }
    .success-summary h3 {
        margin-bottom: 15px;
        font-size: 18px;
        color: #333;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 16px;
        color: #555;
    }
    .total-row {
        border-top: 1px solid #ccc;
        padding-top: 10px;
        font-weight: bold;
        font-size: 18px;
        color: #333;
    }
    .btn-primary {
        display: inline-block;
        padding: 12px 24px;
        background-color: #007bff;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #0056b3;
    }

    /* CSS untuk bagian metode pembayaran yang baru */
    .payment-info {
        margin-top: 30px;
        margin-bottom: 30px;
        text-align: left;
    }
    .payment-info h3 {
        font-size: 20px;
        margin-bottom: 10px;
        color: #333;
    }
    .payment-info p {
        font-size: 16px;
        color: #555;
        margin-bottom: 10px;
    }
    .bank-details {
        display: flex;
        align-items: center;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #f9f9f9;
    }
    .bank-logo {
        width: 100px;
        height: auto;
        margin-right: 20px;
    }
    .va-info {
        flex-grow: 1;
    }
    .bank-name {
        font-weight: bold;
        font-size: 18px;
        margin: 0;
    }
    .va-number {
        font-weight: bold;
        font-size: 24px;
        color: #007bff;
        margin: 5px 0;
    }
    .va-note {
        font-size: 14px;
        color: #888;
        margin: 0;
    }

    /* CSS untuk bagian upload bukti pembayaran */
    .upload-form-container {
        margin-top: 30px;
        padding: 20px;
        border: 1px dashed #ccc;
        border-radius: 8px;
        background-color: #fcfcfc;
    }
    .upload-form-container h4 {
        margin-bottom: 10px;
        font-size: 18px;
        color: #333;
    }
    .upload-note {
        font-size: 14px;
        color: #777;
        margin-bottom: 15px;
    }
    .form-group-upload {
        margin-bottom: 20px;
    }
    .form-group-upload input[type="file"] {
        display: block;
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        background-color: #fff;
    }
    .verification-info {
        margin-top: 30px;
        padding: 20px;
        background-color: #e6f4ea;
        border: 1px solid #28a745;
        border-radius: 8px;
        text-align: center;
    }
    .verification-info h3 {
        color: #28a745;
    }
    .payment-proof-image {
        max-width: 100%;
        height: auto;
        margin-top: 15px;
        border-radius: 8px;
        border: 1px solid #ddd;
    }
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 16px;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }
</style>
@endsection
