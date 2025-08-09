@extends('layouts.app')

@section('content')
<section class="contact-page container">
    <div class="contact-header">
        <img src="{{ asset('asset/img/contact-utama.png') }}" alt="Contact Us Header" class="contact-header-image">
    </div>
    
    <div class="contact-content-wrapper">
        <div class="contact-form">
            <h2>Send Us A Message</h2>

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Mengubah action form ke route 'contact.send' --}}
            <form action="{{ route('contact.send') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">
                        Your Email Address
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    {{-- Menampilkan error validasi email --}}
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="message">How Can We Help?</label>
                    <textarea id="message" name="message" rows="8" required>{{ old('message') }}</textarea>
                    {{-- Menampilkan error validasi pesan --}}
                    @error('message')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="btn btn-dark">SUBMIT</button>
            </form>
        </div>

        <div class="contact-info">
            <div class="contact-info-item">
                <div class="contact-info-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <div class="contact-info-text">
                    <h3>Address</h3>
                    <p>Jl. Sariasih No.54, Sarijadi, Kec. Sukasari, Kota Bandung, Jawa Barat 40151</p>
                </div>
            </div>
            <div class="contact-info-item">
                <div class="contact-info-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </div>
                <div class="contact-info-text">
                    <h3>Lets Talk</h3>
                    <p>+6282213859516</p>
                </div>
            </div>
            <div class="contact-info-item">
                <div class="contact-info-icon">
                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <div class="contact-info-text">
                    <h3>Sale Support</h3>
                    <p>1811studioproduction@gmail.com</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection