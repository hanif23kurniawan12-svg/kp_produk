<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    /**
     * Halaman Profil Pengguna.
     */
    public function profile()
    {
        $user = auth()->user();
        $activeTab = 'profile';

        $totalChats = ChatSession::where('user_id', $user->id)->count();
        $totalConsultations = Consultation::where('user_id', $user->id)->count();

        return view('account.profile', compact('user', 'activeTab', 'totalChats', 'totalConsultations'));
    }

    /**
     * Update data profil dan avatar pengguna.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'  => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'avatar.image' => 'File avatar harus berupa gambar.',
            'avatar.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, WEBP, GIF.',
            'avatar.max' => 'Ukuran file gambar maksimal 2MB.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada di storage
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan avatar baru
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->save();

        return redirect()->route('account.profile')->with('success', 'Profil dan foto avatar berhasil diperbarui.');
    }

    /**
     * Hapus avatar kustom dan kembali ke default UI avatar.
     */
    public function deleteAvatar()
    {
        $user = auth()->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = null;
        $user->save();

        return redirect()->route('account.profile')->with('success', 'Foto profil berhasil dihapus dan dikembalikan ke avatar default.');
    }

    /**
     * Update kata sandi pengguna.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('account.profile')->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }

    /**
     * Halaman Riwayat Chat Pengguna.
     */
    public function chatHistory(Request $request)
    {
        $user = auth()->user();
        $activeTab = 'chat';

        $sessions = ChatSession::where('user_id', $user->id)
            ->with(['messages', 'lastMessage'])
            ->latest()
            ->paginate(10);

        $totalChats = ChatSession::where('user_id', $user->id)->count();
        $totalConsultations = Consultation::where('user_id', $user->id)->count();

        return view('account.chat-history', compact('user', 'sessions', 'activeTab', 'totalChats', 'totalConsultations'));
    }

    /**
     * Mengambil detail transcript percakapan tertentu (JSON atau view).
     */
    public function chatDetail(Request $request, $token)
    {
        $user = auth()->user();
        $session = ChatSession::where('token', $token)
            ->where('user_id', $user->id)
            ->with('messages')
            ->firstOrFail();

        if ($request->wantsJson()) {
            return response()->json([
                'session' => $session,
                'messages' => $session->messages,
            ]);
        }

        return view('account.chat-detail', compact('session', 'user'));
    }

    /**
     * Halaman Daftar Konsultasi (Dialihkan ke Riwayat Chat).
     */
    public function consultations()
    {
        return redirect()->route('account.chat-history');
    }

    /**
     * Simpan pengajuan konsultasi / resep dokter baru.
     */
    public function storeConsultation(Request $request)
    {
        $validated = $request->validate([
            'prescription_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'schedule'           => ['nullable', 'date', 'after:now'],
            'notes'              => ['nullable', 'string', 'max:1000'],
        ], [
            'prescription_image.image' => 'File resep harus berupa gambar.',
            'prescription_image.mimes' => 'Format gambar yang diperbolehkan: JPG, PNG, WEBP.',
            'prescription_image.max'   => 'Ukuran file resep maksimal 4MB.',
            'schedule.after'           => 'Jadwal konsultasi harus waktu yang akan datang.',
        ]);

        $imagePath = null;
        if ($request->hasFile('prescription_image')) {
            $imagePath = $request->file('prescription_image')->store('consultations', 'public');
        }

        Consultation::create([
            'user_id'            => auth()->id(),
            'prescription_image' => $imagePath,
            'schedule'           => $validated['schedule'] ?? null,
            'notes'              => $validated['notes'] ?? null,
            'status'             => 'menunggu',
        ]);

        return redirect()->route('account.consultations')->with('success', 'Permintaan konsultasi Anda berhasil dikirim. Apoteker kami akan segera meninjaunya.');
    }

    /**
     * Batalkan konsultasi (hanya jika status masih menunggu).
     */
    public function cancelConsultation($id)
    {
        $consultation = Consultation::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'menunggu')
            ->firstOrFail();

        if ($consultation->prescription_image && Storage::disk('public')->exists($consultation->prescription_image)) {
            Storage::disk('public')->delete($consultation->prescription_image);
        }

        $consultation->delete();

        return redirect()->route('account.consultations')->with('success', 'Pengajuan konsultasi berhasil dibatalkan.');
    }
}
