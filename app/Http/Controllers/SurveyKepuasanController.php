<?php

namespace App\Http\Controllers;

use App\Models\SurveyKepuasan;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class SurveyKepuasanController extends Controller
{
    public function submit(Request $request)
    {
        // Cegah kiriman ganda: satu email hanya sekali per jam, supaya satu
        // orang tidak bisa mengisi berulang kali dan membiaskan statistik.
        $baruSaja = SurveyKepuasan::where('email', $request->input('email'))
            ->where('created_at', '>', now()->subHour())
            ->exists();

        if ($baruSaja) {
            return response()->json([
                'success' => false,
                'message' => 'Survey dari email ini sudah kami terima. Terima kasih atas masukan Anda.',
            ], 429);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'instansi' => 'nullable|string|max:255',
            'jenis_layanan' => 'required|string|max:255',
            'akses_informasi' => 'required|integer|between:1,5',
            'kecepatan_pelayanan' => 'required|integer|between:1,5',
            'kejelasan_informasi' => 'required|integer|between:1,5',
            'sikap_petugas' => 'required|integer|between:1,5',
            'prosedur_pelayanan' => 'required|integer|between:1,5',
            'sarana_prasarana' => 'required|integer|between:1,5',
            'saran' => 'nullable|string|max:2000',
            'kritik' => 'nullable|string|max:2000',
            'recaptcha_token' => Recaptcha::aktif() ? ['required', new Recaptcha('survey_kepuasan')] : [],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $survey = SurveyKepuasan::create($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Survey berhasil dikirim. Terima kasih atas partisipasi Anda!',
                'data' => $survey
            ], 201);
        } catch (\Exception $e) {
            // Pesan exception mentah bisa membocorkan detail database, jadi
            // dicatat di log saja dan tidak ikut dikirim ke browser.
            Log::error('Gagal menyimpan survey kepuasan', ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data'
            ], 500);
        }
    }
}
