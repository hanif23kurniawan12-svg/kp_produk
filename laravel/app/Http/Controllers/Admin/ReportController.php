<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\ChatSession;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Statistik Pengguna
        $userStats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'banned' => User::where('is_active', false)->count(),
        ];

        // 2. Statistik Interaksi Chat (Konsultasi)
        $chatStats = [
            'total' => ChatSession::count(),
            'open' => ChatSession::where('status', 'open')->count(),
            'closed' => ChatSession::where('status', 'closed')->count(),
            'avg_rating' => ChatSession::whereNotNull('rating')->avg('rating') ?? 0,
            'by_topic' => ChatSession::select('topic', DB::raw('count(*) as total'))
                            ->groupBy('topic')
                            ->get(),
        ];

        // 3. Laporan Produk & Kategori
        $productStats = [
            'total' => Product::count(),
            'out_of_stock' => Product::where('stock', '<=', 0)->count(),
            'low_stock' => Product::where('stock', '>', 0)->where('stock', '<=', 10)->count(),
        ];
        
        $categoriesReport = Category::withCount('products')->get();

        // 4. Laporan Konten (Artikel & Testimoni)
        $contentStats = [
            'articles_published' => Article::where('status', 'published')->count(),
            'articles_draft' => Article::where('status', 'draft')->count(),
            'testimonials_approved' => Testimonial::where('is_approved', true)->count(),
            'testimonials_pending' => Testimonial::where('is_approved', false)->count(),
            'avg_testimonial_rating' => Testimonial::where('is_approved', true)->avg('rating') ?? 0,
        ];

        return view('admin.reports.index', compact(
            'userStats', 
            'chatStats', 
            'productStats', 
            'categoriesReport', 
            'contentStats'
        ));
    }
}
