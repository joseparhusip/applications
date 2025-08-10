<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UtilityController extends Controller
{
    public function switchLang($locale)
    {
        if (! in_array($locale, ['en', 'id'])) {
            abort(400);
        }
    
        session()->put('locale', $locale);
    
        return redirect()->back();
    }

    public function checkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $exists = User::where('email', $request->email)->exists();
        return response()->json(['isRegistered' => $exists]);
    }
}