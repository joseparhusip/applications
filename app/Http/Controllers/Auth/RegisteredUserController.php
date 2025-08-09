<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. TAMBAHKAN VALIDASI UNTUK NOMOR HANDPHONE
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'nomor_handphone' => ['required', 'string', 'max:15'], // <-- TAMBAHAN
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. TAMBAHKAN 'nomor_handphone' SAAT MEMBUAT USER BARU
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nomor_handphone' => $request->nomor_handphone, // <-- TAMBAHAN
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('home', absolute: false));
    }
}