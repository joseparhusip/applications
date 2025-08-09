<x-guest-layout>
    <form id="reset-form" method="POST" action="{{ route('password.manual.update') }}" class="auth-form">
        @csrf

        <h2 style="text-align: center; font-weight: 600; font-size: 24px; margin-bottom: 25px;">
            Reset Password Anda
        </h2>

        <div>
            <label for="email">Email</label>
            <div style="display: flex; gap: 10px;">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email Anda" style="flex-grow: 1;"/>
                {{-- Tombol ini tidak akan submit form karena type="button" --}}
                <button type="button" id="check-email-btn" class="btn-auth" style="padding: 12px 15px; width: auto;">Check</button>
            </div>
            {{-- Area untuk menampilkan pesan status email --}}
            <div id="email-status" style="font-size: 13px; margin-top: 8px; font-weight: 500;"></div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Wrapper untuk field password yang akan kita sembunyikan/tampilkan --}}
        <div id="password-fields" style="display: none;">
            <div class="mt-4">
                <label for="password">Password Baru</label>
                <input id="password" type="password" name="password" autocomplete="new-password" placeholder="Masukkan password baru Anda" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-4">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Konfirmasi password baru Anda" />
            </div>
        </div>

        <div class="mt-4">
            {{-- Tombol Reset utama, awalnya di-disable --}}
            <button type="submit" id="reset-submit-btn" class="btn-auth" disabled>
                RESET PASSWORD
            </button>
        </div>

        <p class="auth-switch">
            Ingat password Anda? <a href="{{ route('login') }}">Login di sini</a>
        </p>
    </form>

    {{-- KODE JAVASCRIPT --}}
    <script>
        // Tunggu sampai semua elemen halaman siap
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil semua elemen yang kita butuhkan
            const checkBtn = document.getElementById('check-email-btn');
            const emailInput = document.getElementById('email');
            const emailStatus = document.getElementById('email-status');
            const passwordFields = document.getElementById('password-fields');
            const submitBtn = document.getElementById('reset-submit-btn');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Tambahkan event listener ke tombol "Check"
            checkBtn.addEventListener('click', function () {
                const email = emailInput.value;
                if (!email) {
                    emailStatus.textContent = 'Harap isi alamat email terlebih dahulu.';
                    emailStatus.style.color = 'red';
                    return;
                }

                // Tampilkan status loading
                emailStatus.textContent = 'Mengecek...';
                emailStatus.style.color = 'gray';

                // Kirim request ke server (AJAX)
                fetch('{{ route("email.check") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken, // Penting untuk keamanan Laravel
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.isRegistered) {
                        // Jika email terdaftar
                        emailStatus.textContent = '✅ Email terdaftar! Silakan isi password baru Anda.';
                        emailStatus.style.color = 'green';
                        passwordFields.style.display = 'block'; // Tampilkan field password
                        submitBtn.disabled = false; // Aktifkan tombol reset
                        emailInput.readOnly = true; // Kunci input email agar tidak diubah
                        checkBtn.disabled = true;   // Matikan tombol check
                    } else {
                        // Jika email tidak terdaftar
                        emailStatus.textContent = '❌ Email ini tidak terdaftar di sistem kami.';
                        emailStatus.style.color = 'red';
                        passwordFields.style.display = 'none'; // Sembunyikan field password
                        submitBtn.disabled = true; // Pastikan tombol reset tetap mati
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    emailStatus.textContent = 'Terjadi kesalahan saat pengecekan.';
                    emailStatus.style.color = 'red';
                });
            });

             // Jika pengguna mengubah email lagi, reset state-nya
             emailInput.addEventListener('input', function() {
                if (emailInput.readOnly) {
                    emailInput.readOnly = false;
                    checkBtn.disabled = false;
                    passwordFields.style.display = 'none';
                    submitBtn.disabled = true;
                    emailStatus.textContent = '';
                }
            });
        });
    </script>
</x-guest-layout>