<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Halaman statis yang tersedia di setiap bahasa. Daftar ini mengikuti
     * route publik di routes/web.php; tambahkan di sini ketika ada halaman
     * baru agar ikut terindeks.
     */
    private const HALAMAN = [
        '' => '1.0',
        '/profil/profilppid' => '0.8',
        '/profil/tugas' => '0.8',
        '/profil/strukturorganisasi' => '0.8',
        '/profil/visimisi' => '0.8',
        '/profil/kontak' => '0.8',
        '/formulir/permintaaninformasi' => '0.9',
        '/formulir/keberataninformasi' => '0.9',
        '/tracking' => '0.9',
        '/informasi/informasiberkala' => '0.8',
        '/informasi/informasiberkala/lhkpn' => '0.6',
        '/informasi/informasisertamerta' => '0.8',
        '/informasi/informasisetiapsaat' => '0.8',
        '/informasi/informasisetiapsaat/pedoman' => '0.6',
        '/informasi/informasisetiapsaat/datastatistik' => '0.6',
        '/informasi/informasisetiapsaat/layananinformasipublik' => '0.6',
        '/informasi/informasisetiapsaat/jadwalpelayanan' => '0.6',
        '/informasi/informasidikecualikan' => '0.8',
        '/informasi/regulasi' => '0.7',
        '/informasi/daftarinformasipublik' => '0.8',
        '/layanan/prosedurkeberatan' => '0.7',
        '/layanan/maklumat' => '0.7',
        '/layanan/standarpelayanan' => '0.7',
        '/publikasi/berita' => '0.8',
        '/publikasi/direktori' => '0.6',
        '/publikasi/surveykepuasan' => '0.6',
    ];

    private const BAHASA = ['id', 'en', 'zh', 'ar'];

    public function __invoke(): Response
    {
        $entri = [];

        foreach (self::BAHASA as $locale) {
            foreach (self::HALAMAN as $path => $prioritas) {
                $entri[] = [
                    'loc' => url($locale.$path),
                    'priority' => $prioritas,
                    'lastmod' => null,
                ];
            }
        }

        // Berita hanya didaftarkan dalam bahasa Indonesia karena isinya memang
        // tidak diterjemahkan.
        News::published()
            ->latest('published_at')
            ->get(['id', 'published_at', 'updated_at'])
            ->each(function (News $berita) use (&$entri) {
                $entri[] = [
                    'loc' => url('id/publikasi/berita/'.$berita->id),
                    'priority' => '0.7',
                    'lastmod' => ($berita->updated_at ?? $berita->published_at)?->toAtomString(),
                ];
            });

        return response()
            ->view('sitemap', ['entri' => $entri])
            ->header('Content-Type', 'application/xml');
    }
}
