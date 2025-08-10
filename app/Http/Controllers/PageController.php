<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class PageController extends Controller
{
    public function contact()
    {
        return view('users.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'message' => 'required|min:10'
        ]);
        ContactMessage::create($request->all());
        return redirect()->route('contact.index')->with('success', 'Pesan Anda telah berhasil dikirim!');
    }

    public function about()
    {
        return view('users.about');
    }

    public function customDesign()
    {
        return view('custom-design');
    }
}