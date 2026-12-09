<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Tampilkan halaman tentang kami.
     */
    public function index()
    {
        return view('about');
    }
}
