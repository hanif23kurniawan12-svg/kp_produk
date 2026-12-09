<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ChatSession;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index()
    {
        $stats = [
            'total_products'    => Product::count(),
            'total_articles'    => Article::count(),
            'open_chats'        => ChatSession::where('status', 'open')->count(),
            'pending_reviews'   => Testimonial::where('is_approved', false)->count(),
        ];

        $recentChats = ChatSession::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Pre-encode untuk diinjeksikan ke JavaScript secara aman
        $recentChatsJson = json_encode($recentChats->map(function ($s) {
            return [
                'id'               => $s->id,
                'sender_name'      => $s->senderName(),
                'topic'            => $s->topic,
                'status'           => $s->status,
                'created_at_human' => $s->created_at->diffForHumans(),
                'show_url'         => route('admin.chat.show', $s->id),
                'unread_count'     => $s->unreadCount(),
            ];
        })->values());

        $recentProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentChats', 'recentChatsJson', 'recentProducts'));
    }
}
