<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::with('user')->latest()->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function approve(Testimonial $testimoni)
    {
        $testimoni->update(['is_approved' => true]);
        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil disetujui untuk tampil di publik.');
    }

    public function destroy(Testimonial $testimoni)
    {
        $testimoni->delete();
        return redirect()->route('admin.testimoni.index')->with('success', 'Testimoni berhasil dihapus.');
    }
}
