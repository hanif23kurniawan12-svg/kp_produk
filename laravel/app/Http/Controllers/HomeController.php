<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama (beranda).
     */
    public function index()
    {
        $featuredProducts = Product::active()
            ->latest()
            ->take(6)
            ->get();

        $testimonials = Testimonial::approved()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $latestArticles = Article::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home', compact('featuredProducts', 'testimonials', 'latestArticles'));
    }
}
