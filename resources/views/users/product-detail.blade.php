@extends('layouts.app')

@section('content')

{{-- NOTIFIKASI MODAL (dipicu oleh session 'success') --}}
@if (session('success'))
    <div id="notification-modal" class="modal-overlay" style="display: flex;">
        <div class="modal-content">
            <button id="close-modal-btn" class="modal-close">&times;</button>
            <div class="modal-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    <path d="M16 11.5l-3 3-1.5-1.5"></path>
                </svg>
            </div>
            <p>{{ session('success') }}</p>
        </div>
    </div>
@endif

<section class="product-detail-page container">
    {{-- ==================== PERBAIKAN DI SINI ==================== --}}
    <form method="POST" action="{{ route('cart.add', $product) }}" class="product-detail-layout">
        @csrf
        {{-- Menggunakan $product sebagai OBJECT, bukan array --}}
        <div class="product-image-container">
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
        </div>

        <div class="product-info-container">
            <div class="product-title-header">
                <h1>T-shirt From 1811</h1>
                <a href="{{ route('cart.index') }}" class="cart-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </a>
            </div>

            <p class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="product-description">{{ $product->description }}</p>

            {{-- Input tersembunyi untuk menyimpan pilihan --}}
            <input type="hidden" name="size" id="selected-size" value="M">
            <input type="hidden" name="color" id="selected-color" value="BLACK">

            <div class="product-options">
                <label>Size</label>
                <div class="option-buttons" data-target="selected-size">
                    <button type="button" class="option-btn">S</button>
                    <button type="button" class="option-btn active">M</button>
                    <button type="button" class="option-btn">L</button>
                    <button type="button" class="option-btn">XL</button>
                </div>
            </div>

            <div class="product-options">
                <label>Color</label>
                <div class="option-buttons" data-target="selected-color">
                    <button type="button" class="option-btn active">BLACK</button>
                    <button type="button" class="option-btn">WHITE</button>
                </div>
            </div>

            <button type="submit" class="btn btn-add-to-cart">ADD TO CART</button>
        </div>
    </form>
</section>

<script>
    // --- Fungsionalitas Tombol Pilihan (Size/Color) ---
    const optionGroups = document.querySelectorAll('.product-options');
    optionGroups.forEach(group => {
        const buttons = group.querySelectorAll('.option-btn');
        const targetInputId = group.querySelector('.option-buttons').dataset.target;
        const targetInput = document.getElementById(targetInputId);

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                buttons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                // Update nilai input tersembunyi saat tombol diklik
                targetInput.value = button.textContent.trim();
            });
        });
    });

    // --- Fungsionalitas Notifikasi ---
    const notificationModal = document.getElementById('notification-modal');
    if (notificationModal) {
        const closeModalBtn = document.getElementById('close-modal-btn');
        closeModalBtn.addEventListener('click', () => {
            notificationModal.style.display = 'none';
        });
        window.addEventListener('click', (event) => {
            if (event.target == notificationModal) {
                notificationModal.style.display = 'none';
            }
        });
    }
</script>
@endsection