<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('public.contact');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'subject' => 'required|string|min:3',
            'message' => 'required|string|min:10',
        ]);

        return back()->with('success', 'Terima kasih! Pesan Anda telah terkirim kepada tim layanan RimbaRent.');
    }
}
