<?php

use Illuminate\Support\Facades\Route;

// Default route - redirect to Indonesian
Route::get('/', function () {
    return redirect('/id');
});

// API routes (outside locale group to avoid conflicts)
// Dibatasi 20 permintaan per menit per IP agar nomor registrasi tidak bisa
// disisir satu per satu.
Route::get('/api/permintaan/{nomorRegistrasi}', [App\Http\Controllers\PermintaanInformasiController::class, 'getByNomor'])
    ->middleware('throttle:20,1')
    ->name('api.permintaan.getByNomor');

// Peta situs untuk mesin pencari. Di luar grup locale karena isinya mencakup
// seluruh bahasa sekaligus.
Route::get('/sitemap.xml', App\Http\Controllers\SitemapController::class)->name('sitemap');

// Locale-based routes
Route::prefix('{locale}')->where(['locale' => 'id|en|zh|ar'])->group(function () {
    
    Route::get('/', function () {
        $news = \App\Models\News::published()
            ->latest('published_at')
            ->take(6)
            ->get();
        
        return view('home', [
            'title' => 'Beranda PPID',
            'news' => $news
        ]);
    });

    Route::get('/profil/tugas', function () {
        return view('profil.tugas');
    });

    Route::get('/profil/profilppid', function () {
        return view('profil.profilppid');
    });

    Route::get('/profil/strukturorganisasi', function () {
        return view('profil.strukturorganisasi');
    });

    Route::get('/profil/visimisi', function () {
        return view('profil.visimisi');
    });

    Route::get('/profil/kontak', function () {
        return view('profil.kontak');
    });

    // Publikasi routes
    Route::get('/publikasi/berita', [App\Http\Controllers\NewsController::class, 'index'])->name('berita.index');
    Route::get('/publikasi/berita/{id}', [App\Http\Controllers\NewsController::class, 'show'])->name('berita.show');
    
    Route::get('/publikasi/direktori', function () {
        return view('publikasi.direktori');
    });

    Route::get('/publikasi/surveykepuasan', function () {
        return view('publikasi.surveykepuasan');
    });

    // Ketiga formulir di bawah dibatasi 5 kiriman per menit per IP: tiap
    // kiriman menulis ke database dan memicu email ke petugas PPID.
    Route::post('/publikasi/surveykepuasan/submit', [App\Http\Controllers\SurveyKepuasanController::class, 'submit'])
        ->middleware('throttle:5,1')
        ->name('survey.submit');

    Route::get('/formulir/permintaaninformasi', function () {
        return view('formulir.permintaaninformasi');
    });

    Route::post('/formulir/permintaaninformasi', [App\Http\Controllers\PermintaanInformasiController::class, 'submit'])
        ->middleware('throttle:5,1')
        ->name('permintaan.submit');

    Route::get('/formulir/keberataninformasi', function () {
        return view('formulir.keberataninformasi');
    });

    Route::post('/formulir/keberataninformasi', [App\Http\Controllers\KeberatanInformasiController::class, 'submit'])
        ->middleware('throttle:5,1')
        ->name('keberatan.submit');

    Route::get('/informasi/informasiberkala', function () {
        return view('informasi.informasiberkala.informasiberkala');
    });

    Route::get('/informasi/informasiberkala/lhkpn', function () {
        return view('informasi.informasiberkala.lhkpn');
    });

    Route::get('/informasi/informasisertamerta', function () {
        return view('informasi.informasisertamerta');
    });

    Route::get('/informasi/informasisetiapsaat', function () {
        return view('informasi.informasisetiapsaat.informasisetiapsaat');
    });

    Route::get('/informasi/informasisetiapsaat/pedoman', function () {
        return view('informasi.informasisetiapsaat.pedoman');
    });

    Route::get('/informasi/informasisetiapsaat/datastatistik', function () {
        return view('informasi.informasisetiapsaat.datastatistik');
    });

    Route::get('/informasi/informasisetiapsaat/layananinformasipublik', function () {
        return view('informasi.informasisetiapsaat.layananinformasipublik');
    });

    Route::get('/informasi/informasisetiapsaat/jadwalpelayanan', function () {
        return view('informasi.informasisetiapsaat.jadwalpelayanan');
    });

    Route::get('/informasi/informasidikecualikan', function () {
        return view('informasi.informasidikecualikan');
    });

    Route::get('/informasi/regulasi', function () {
        return view('informasi.regulasi');
    });

    Route::get('/informasi/daftarinformasipublik', function () {
        return view('informasi.daftarinformasipublik');
    });

    // Layanan routes
    Route::get('/layanan/prosedurkeberatan', function () {
        return view('layanan.prosedurkeberatan');
    });

    Route::get('/layanan/maklumat', function () {
        return view('layanan.maklumat');
    });

    Route::get('/layanan/standarpelayanan', function () {
        return view('layanan.standarpelayanan');
    });

    // Tracking routes. Batas per menit di sini menahan banjir kiriman; batas
    // 5 percobaan per jam di TrackingController yang menahan penebakan nomor
    // registrasi milik orang lain.
    Route::get('/tracking', [App\Http\Controllers\TrackingController::class, 'index'])->name('tracking.index');
    Route::post('/tracking/check', [App\Http\Controllers\TrackingController::class, 'track'])
        ->middleware('throttle:15,1')
        ->name('tracking.check');
    
});