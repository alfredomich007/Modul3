<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuTamuController extends Controller
{
    public function guestbook()
    {
        return view('guestbook');
    }

    public function guestbookCreate()
    {
        return view('guestbookCreate');
    }

    public function guestbookStore(Request $request)
    {
        $data = [
            'nama' => $request->input('nama'),
            'email' => $request->input('email'),
            'komentar' => $request->input('komentar'),
            'waktu' => now()->toDateTimeString()
        ];

    }
}