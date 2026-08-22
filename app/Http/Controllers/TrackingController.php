<?php

namespace App\Http\Controllers;

use App\Models\PermintaanInformasi;
use App\Models\KeberatanInformasi;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function track(Request $request)
    {
        $request->validate([
            'nomor_registrasi' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'recaptcha_token' => Recaptcha::aktif() ? ['required', new Recaptcha('tracking')] : [],
        ]);

        $nomorRegistrasi = $request->input('nomor_registrasi');
        $email = $request->input('email');
        $ipAddress = $request->ip();

        // Rate limiting: max 5 attempts per hour per IP
        $key = 'track-attempt:' . $ipAddress;
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'error' => 'Terlalu banyak percobaan. Silakan coba lagi dalam ' . ceil($seconds / 60) . ' menit.'
            ])->withInput();
        }

        RateLimiter::hit($key, 3600); // 1 hour

        // Determine type based on prefix
        $type = null;
        $record = null;

        if (str_starts_with($nomorRegistrasi, 'REQ-')) {
            $record = PermintaanInformasi::where('nomor_registrasi', $nomorRegistrasi)
                ->where('email', $email)
                ->first();
            $type = 'permintaan';
        } elseif (str_starts_with($nomorRegistrasi, 'OBJ-')) {
            $record = KeberatanInformasi::where('nomor_registrasi', $nomorRegistrasi)
                ->where('email', $email)
                ->first();
            $type = 'keberatan';
        }

        if (!$record) {
            return back()->withErrors([
                'error' => 'Data tidak ditemukan atau email tidak cocok.'
            ])->withInput();
        }

        // Clear rate limit on successful attempt
        RateLimiter::clear($key);

        return view('tracking.detail', [
            'record' => $record,
            'type' => $type
        ]);
    }
}
