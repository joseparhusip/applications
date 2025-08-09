<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request; // <-- TAMBAHKAN Request
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class GoogleController extends Controller
{
    /**
     * Arahkan pengguna ke halaman otentikasi Google.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Dapatkan informasi pengguna dari Google.
     */
    // TAMBAHKAN Request $request DI SINI
    public function callback(Request $request)
    {
        try {
            /** @var SocialiteUser $googleUser */
            $googleUser = Socialite::driver('google')->user();

            $user = User::updateOrCreate(
                [
                    'google_id' => $googleUser->getId(),
                ],
                [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'nomor_handphone' => '0000',
                    'email_verified_at' => now(),
                    'password' => Hash::make(now())
                ]
            );

            Auth::login($user);

            // TAMBAHKAN BARIS INI UNTUK ME-REGENERASI SESI
            $request->session()->regenerate();

            return redirect()->route('home');

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login with Google failed!');
        }
    }
}