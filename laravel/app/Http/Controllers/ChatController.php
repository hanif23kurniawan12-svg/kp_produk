<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Memulai sesi chat baru (Tamu atau User).
     */
    public function startSession(Request $request)
    {
        $request->validate([
            'topic'       => 'required|in:konsultasi,pemesanan,komplain,lainnya',
            'guest_name'  => 'nullable|string|max:255',
            'guest_phone' => 'nullable|string|max:20',
        ]);

        if (auth()->check()) {
            $existingSession = ChatSession::where('user_id', auth()->id())
                ->where('status', 'open')
                ->first();

            if ($existingSession) {
                return response()->json([
                    'success' => true,
                    'session' => $existingSession,
                ]);
            }
        }

        $sessionData = [
            'topic'  => $request->topic,
            'status' => 'open',
            'token'  => Str::uuid()->toString(),
        ];

        if (auth()->check()) {
            $sessionData['user_id'] = auth()->id();
        } else {
            $sessionData['guest_name']  = $request->guest_name;
            $sessionData['guest_phone'] = $request->guest_phone;
        }

        $session = ChatSession::create($sessionData);

        Log::info('[Chat] Sesi baru dibuat', [
            'session_id' => $session->id,
            'token'      => $session->token,
            'guest'      => $session->guest_name ?? ('user_id:' . ($session->user_id ?? 'null')),
            'topic'      => $session->topic,
        ]);

        return response()->json([
            'success' => true,
            'session' => $session,
        ]);
    }

    /**
     * Mengambil daftar pesan dari suatu sesi.
     */
    public function getMessages(Request $request, $token)
    {
        $session = ChatSession::where('token', $token)->firstOrFail();

        // Jika yang merequest adalah admin, tandai semua pesan pengunjung (user/guest) sebagai dibaca
        if (auth()->check() && auth()->user()->hasRole('admin')) {
            $session->messages()
                    ->where('sender_type', '!=', 'admin')
                    ->where('is_read', false)
                    ->update(['is_read' => true]);
        } else {
            // Jika yang merequest adalah pengunjung, tandai semua pesan admin sebagai dibaca
            $session->messages()
                    ->where('sender_type', 'admin')
                    ->where('is_read', false)
                    ->update(['is_read' => true]);
        }

        $messages = $session->messages()->orderBy('created_at', 'asc')->get();

        return response()->json([
            'success'        => true,
            'session_status' => $session->status,   // 'open' atau 'closed'
            'messages'       => $messages->map(function ($m) {
                return array_merge($m->toArray(), [
                    'attachment_url' => $m->attachmentUrl(),
                ]);
            }),
        ]);
    }

    /**
     * Mengirim pesan baru ke sesi chat (mendukung gambar + teks/caption).
     */
    public function sendMessage(Request $request, $token)
    {
        $session = ChatSession::where('token', $token)->where('status', 'open')->firstOrFail();

        $session->messages()
                ->where('sender_type', 'admin')
                ->where('is_read', false)
                ->update(['is_read' => true]);

        $senderType     = auth()->check() ? 'user' : 'guest';
        $attachmentPath = null;
        $messageText    = '';

        if ($request->hasFile('image')) {
            $request->validate([
                'image'   => 'required|image|max:5120',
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

        $message = ChatMessage::create([
            'session_id'      => $session->id,
            'sender_type'     => $senderType,
            'message'         => $messageText,
            'attachment_path' => $attachmentPath,
        ]);

        Log::info('[Chat] Pesan dikirim', [
            'session_id'  => $session->id,
            'sender_type' => $senderType,
            'message_len' => strlen($messageText),
        ]);

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    /**
     * Mengakhiri sesi chat.
     */
    public function closeSession(Request $request, $token)
    {
        $session = ChatSession::where('token', $token)->firstOrFail();
        
        $session->update([
            'status' => 'closed',
            'rating' => $request->rating ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sesi chat telah ditutup.',
        ]);
    }
}
