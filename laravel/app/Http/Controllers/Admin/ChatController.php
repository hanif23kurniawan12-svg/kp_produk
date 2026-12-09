<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = ChatSession::with('user');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $sessions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.chats.index', compact('sessions', 'status'));
    }

    /**
     * Mengembalikan sesi chat terbaru sebagai JSON (untuk polling dashboard).
     */
    public function recentSessions()
    {
        $sessions = ChatSession::with('user')->latest()->take(5)->get();

        return response()->json([
            'success'  => true,
            'sessions' => $sessions->map(function ($s) {
                return [
                    'id'               => $s->id,
                    'sender_name'      => $s->senderName(),
                    'topic'            => $s->topic,
                    'status'           => $s->status,
                    'created_at_human' => $s->created_at->diffForHumans(),
                    'show_url'         => route('admin.chat.show', $s->id),
                    'unread_count'     => $s->unreadCount(),
                ];
            }),
            'open_count' => ChatSession::where('status', 'open')->count(),
        ]);
    }

    /**
     * Mengembalikan daftar sesi sebagai JSON (untuk polling live chat index).
     */
    public function listSessions(Request $request)
    {
        $status = $request->query('status', 'all');
        $query  = ChatSession::with('user');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $sessions = $query->latest()->get();

        return response()->json([
            'success'     => true,
            'total'       => $sessions->count(),
            'open_count'  => ChatSession::where('status', 'open')->count(),
            'sessions'    => $sessions->map(function ($s) {
                return [
                    'id'               => $s->id,
                    'sender_name'      => $s->senderName(),
                    'guest_phone'      => $s->guest_phone,
                    'user_id'          => $s->user_id,
                    'topic'            => $s->topic,
                    'status'           => $s->status,
                    'created_at'       => $s->created_at->format('d M Y'),
                    'created_at_time'  => $s->created_at->format('H:i'),
                    'unread_count'     => $s->unreadCount(),
                    'show_url'         => route('admin.chat.show', $s->id),
                    'destroy_url'      => route('admin.chat.destroy', $s->id),
                    'close_url'        => route('admin.chat.close', $s->id),
                ];
            }),
        ]);
    }

    public function show(ChatSession $chat)
    {
        $chat->messages()
             ->where('sender_type', '!=', 'admin')
             ->where('is_read', false)
             ->update(['is_read' => true]);

        $chat->load('messages', 'user');
        return view('admin.chats.show', compact('chat'));
    }

    public function reply(Request $request, ChatSession $chat)
    {
        if ($chat->status !== 'open') {
            if ($request->wantsJson() || $request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Tidak bisa membalas pada sesi yang telah selesai.'], 422);
            }
            return back()->with('error', 'Tidak bisa membalas pada sesi yang telah selesai.');
        }

        // Deteksi apakah request mengandung gambar (multipart) atau teks (JSON)
        $attachmentPath = null;
        $messageText    = '';

        if ($request->hasFile('image')) {
            $request->validate([
                'image'   => 'required|image|max:5120', // Max 5 MB
                'caption' => 'nullable|string|max:1000',
                'message' => 'nullable|string|max:1000',
            ]);
            $attachmentPath = $request->file('image')->store('chat-images', 'public');
            $messageText    = $request->input('caption') ?? $request->input('message') ?? '';
        } else {
            $request->validate([
                'message' => 'required|string',
            ]);
            $messageText = $request->input('message', '');
        }

        $message = $chat->messages()->create([
            'sender_type'     => 'admin',
            'message'         => $messageText,
            'attachment_path' => $attachmentPath,
        ]);

        \Illuminate\Support\Facades\Log::info('[AdminChat] Balasan admin berhasil dikirim', [
            'session_id'     => $chat->id,
            'sender_type'    => 'admin',
            'message_len'    => strlen($messageText),
            'has_attachment' => !empty($attachmentPath),
        ]);

        return response()->json([
            'success' => true,
            'message' => array_merge($message->toArray(), [
                'attachment_url' => $message->attachmentUrl(),
            ]),
        ]);
    }

    public function destroy(Request $request, ChatSession $chat)
    {
        $chat->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Sesi chat berhasil dihapus.']);
        }

        return redirect()->route('admin.chat.index')->with('success', 'Sesi chat dan riwayat pesannya berhasil dihapus.');
    }

    /**
     * Admin menutup sesi chat (mengubah status menjadi 'closed').
     */
    public function closeSession(Request $request, ChatSession $chat)
    {
        if ($chat->status === 'closed') {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Sesi sudah ditutup.'], 422);
            }
            return back()->with('info', 'Sesi sudah ditutup.');
        }

        $chat->update(['status' => 'closed']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Sesi chat berhasil ditutup.',
            ]);
        }

        return redirect()->route('admin.chat.index')->with('success', 'Sesi chat telah ditutup.');
    }
}
