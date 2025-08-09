<x-guest-layout>
    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        @if (Route::has('password.request'))
            <a class="forgot-password" href="{{ route('password.manual.form') }}">
                Forgot Password?
            </a>
        @endif

        <button type="submit" class="btn-auth">LOGIN</button>

        {{-- PEMISAH "ATAU" --}}
        <div class="auth-divider">
            <span>OR</span>
        </div>

        {{-- TOMBOL LOGIN GOOGLE BARU --}}
        <a href="{{ route('auth.google.redirect') }}" class="btn-google">
            <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo">
            <span>Login with Google</span>
        </a>

        <p class="auth-switch">
            Don't have an account? <a href="{{ route('register') }}">Sign Up</a>
        </p>
    </form>
</x-guest-layout>