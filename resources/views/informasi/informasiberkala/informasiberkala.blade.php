@extends('layouts.app')

@section('title', __('messages.info_berkala.title') . ' - PPID Polines')

@section('content')

<section class="features">
    <div class="features-container">

        <h1 class="section-title" style="text-align:center;">{{ strtoupper(__('messages.info_berkala.title')) }}</h1>

        <div class="content-section">
            <div class="table-responsive">
                <table class="info-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">{{ __('messages.info_berkala.no') }}</th>
                            <th>{{ __('messages.info_berkala.information_type') }}</th>
                            <th style="width: 110px;">{{ __('messages.info_berkala.link') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="table-main-title">Informasi Profil Politeknik Negeri Semarang</div>
                                <ul class="info-sublist">
                                    <li><span>Profil Singkat Polines</span></li>
                                    <li><span>Alamat Polines</span></li>
                                    <li><span>Visi dan Misi Polines</span></li>
                                    <li><span>Tugas dan Fungsi Polines</span></li>
                                    <li><span>Struktur Organisasi Polines</span></li>
                                    <li><span>Profil Pimpinan dan Pegawai Polines</span></li>
                                    <li><span>Laporan Harta Kekayaan Penyelenggara Negara (LHKPN)</span></li>
                                </ul>
                            </td>
                            <td>
                                <div class="link-buttons">
                                    <div class="button-spacer"></div>
                                    <a class="download-link" href="https://web.polines.ac.id/id/tentang-polines/">{{ __('messages.info_berkala.view') }}</a>
                                    <a class="download-link" href="https://web.polines.ac.id/id/peta-kampus/">{{ __('messages.info_berkala.view') }}</a>
                                    <a class="download-link" href="{{ url(app()->getLocale() . '/profil/visimisi') }}">{{ __('messages.info_berkala.view') }}</a>
                                    <a class="download-link" href="{{ url(app()->getLocale() . '/profil/tugas') }}">{{ __('messages.info_berkala.view') }}</a>
                                    <a class="download-link" href="{{ url(app()->getLocale() . '/profil/strukturorganisasi') }}">{{ __('messages.info_berkala.view') }}</a>
                                    <a class="download-link" href="https://web.polines.ac.id/id/sdm/">{{ __('messages.info_berkala.view') }}</a>
                                    <a class="download-link" href="{{ url(app()->getLocale() . '/informasi/informasiberkala/lhkpn') }}">{{ __('messages.info_berkala.view') }}</a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>
                                <div class="table-main-title">Ringkasan Informasi tentang program dan/atau kegiatan Polines</div>
                                <ul class="info-sublist">
                                    <li><span>Informasi program/kegiatan meliputi program kegiatan, penanggungjawab, jadwal pelaksanaan serta target dan capaian</span></li>
                                    <li><span>Agenda penting pelaksanaan tugas</span></li>
                                    <li><span>Informasi khusus lainnya yang berkaitan langsung dengan hak-hak masyarakat</span></li>
                                </ul>
                            </td>
                            <td>
                                <div class="link-buttons">
                                    <div class="button-spacer"></div>
                                    <a class="download-link" href="#">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://web.polines.ac.id/id/akademik-kemahasiswaan/#kaldik">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://web.polines.ac.id/id/category/pengumuman/">{{ __("messages.info_berkala.view") }}</a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Ringkasan Informasi tentang program dan/atau kegiatan Polines</td>
                            <td><a class="download-link" href="https://web.polines.ac.id/id/laporan-kinerja/">{{ __("messages.info_berkala.view") }}</a></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>
                                <div class="table-main-title">Laporan Keuangan Polines</div>
                                <ul class="info-sublist">
                                    <li><span>Ringkasan laporan keuangan Tahun 2023</span></li>
                                    <li><span>Rencana Kerja Anggaran (RKA) Polines Tahun 2024</span></li>
                                    <li><span>DIPA Polines Tahun 2024</span></li>
                                    <li><span>Informasi Keuangan Polines Lainnya</span></li>
                                </ul>
                            </td>
                            <td>
                                <div class="link-buttons">
                                    <div class="button-spacer"></div>
                                    <a class="download-link" href="https://drive.google.com/drive/u/0/folders/1UKvz-h5_WrrO0f-9B3ZpD4UNCHnG2fvA">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/RKAKL%20Polines.pdf">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/Dokumen%20DIPA%202024%20POLINES%20PPID.pdf">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="#">{{ __("messages.info_berkala.view") }}</a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Ringkasan laporan akses layanan informasi publik</td>
                            <td><a class="download-link" href="#">{{ __("messages.info_berkala.view") }}</a></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>
                                <div class="table-main-title">Informasi Peraturan Perundang-undangan dan/atau kebijakan</div>
                                <ul class="info-sublist">
                                    <li><span>Daftar usulan dan/atau rancangan serta tahap pembentukan Peraturan Perundang-undangan dan/atau kebijakan yang sedang dalam proses pembuatan</span></li>
                                    <li><span>Daftar Peraturan Perundang-undangan dan/atau kebijakan yang telah disahkan atau ditetapkan</span></li>
                                </ul>
                            </td>
                            <td>
                                <div class="link-buttons">
                                    <div class="button-spacer"></div>
                                    <a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/WHATSA~1.PDF">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://peraturan.polines.ac.id/dok">{{ __("messages.info_berkala.view") }}</a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td>
                                <div class="table-main-title">Informasi tentang prosedur memperoleh Informasi Publik</div>
                                <ul class="info-sublist">
                                    <li><span>Tata cara memperoleh Informasi Publik</span></li>
                                    <li><span>Tata cara pengajuan keberatan atas permohonan Informasi Publik</span></li>
                                    <li><span>Tata cara penyelesaian sengketa Informasi Publik berikut pihak-pihak yang bertanggung jawab yang dapat dihubungi</span></li>
                                </ul>
                            </td>
                            <td>
                                <div class="link-buttons">
                                    <div class="button-spacer"></div>
                                    <a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/WEB%20ALUR%20PERMOHONA%20INFORMASI%20PPID%20.pdf">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/WEBALU~1_0.PDF">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/WEB%20ALUR%20Penyelesaian%20Sengketa%20Informasi%20Publik%20%281%29.pdf">{{ __("messages.info_berkala.view") }}</a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td>Tata cara pengaduan penyalahgunaan wewenang atau pelanggaran oleh pejabat maupun pihak yang mendapatkan izin atau perjanjian kerja dari Satuan Kerja</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/TATACA~1_0.PDF">{{ __("messages.info_berkala.view") }}</a></td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td>Informasi Sumber Daya Manusia</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/node/24#overlay-context=informasi-berkala">{{ __("messages.info_berkala.view") }}</a></td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <td>Standar Pelayanan Publik di Lingkungan Politeknik Negeri Semarang</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/SPP%20Polines%202021%20%281%29.pdf">{{ __("messages.info_berkala.view") }}</a></td>
                        </tr>
                        <tr>
                            <td>11</td>
                            <td>Daftar Informasi Publik di Lingkungan Politeknik Negeri Semarang</td>
                            <td><a class="download-link" href="https://ppid.polines.ac.id/sites/default/files/SK%20No%200382F%20Daftar%20Informasi%20Publik%20yg%20Bersifat%20Terbuka%20Stempel.pdf" target="_blank">{{ __("messages.info_berkala.view") }}</a></td>
                        </tr>
                        <tr>
                            <td>12</td>
                            <td>Pengaduan Penyalahgunaan Wewenang atau Pelanggaran/ Whistle Blowing System (WBS)</td>
                            <td><a class="download-link" href="https://web.polines.ac.id/id/whistleblowing-systems-wbs/">{{ __("messages.info_berkala.view") }}</a></td>
                        </tr>
                        <tr>
                            <td>13</td>
                            <td>
                                <div class="table-main-title">Pengadaan Barang Dan Jasa</div>
                                <ul class="info-sublist">
                                    <li><span>Rencana Umum Pengadaan Barang/Jasa</span></li>
                                    <li><span>Pengumuman Pengadaan Barang/Jasa</span></li>
                                </ul>
                            </td>
                            <td>
                                <div class="link-buttons">
                                    <div class="button-spacer"></div>
                                    <a class="download-link" href="https://sirup.lkpp.go.id/sirup/home/penyediaSatker?idSatker=163312">{{ __("messages.info_berkala.view") }}</a>
                                    <a class="download-link" href="https://lpse.kemdikbud.go.id/eproc4/lelang?kategoriId=&tahun=&instansiId=K23&rekanan=&kontrak_status=&kontrak_tipe=">{{ __("messages.info_berkala.view") }}</a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection


