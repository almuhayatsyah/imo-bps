<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ImoPrototypeController extends Controller
{
    /**
     * 1. Landing Page Publik (/)
     */
    public function landing(): View
    {
        $keunggulan = [
            [
                'icon' => 'bi-pie-chart-fill',
                'title' => 'Transparansi Pagu Tim',
                'desc' => 'Setiap tim kerja dapat memantau alokasi pagu aktif, sisa anggaran, dan pos terblokir (*) secara terbuka dan real-time.',
            ],
            [
                'icon' => 'bi-cart-check-fill',
                'title' => 'Pengajuan Mudah Tanpa Kode Rumit',
                'desc' => 'Pegawai teknis cukup memilih kebutuhan kegiatan layaknya keranjang belanja tanpa perlu menghafal kode MAK atau akun belanja.',
            ],
            [
                'icon' => 'bi-shield-lock-fill',
                'title' => 'Kontrol Realisasi Otomatis',
                'desc' => 'Validasi pagu berjalan otomatis sebelum pencairan sehingga mencegah kelebihan anggaran serta memblokir pos yang terkunci.',
            ],
            [
                'icon' => 'bi-file-earmark-check-fill',
                'title' => 'Pelacakan SPJ Terpadu',
                'desc' => 'Seluruh tahapan mulai dari pengajuan, pencairan dana, hingga unggah kuitansi dan verifikasi SPJ terdokumentasi rapi.',
            ],
        ];

        $timKeuangan = [
            [
                'nama' => 'Dr. Nuri Rosmika, SST., M.Si',
                'jabatan' => 'Kepala Kantor',
                'peran' => 'Kuasa Pengguna Anggaran',
                'nip' => '198306302006022001',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
                'foto' => 'assets/images/profil/nuri.webp',
            ],
            [
                'nama' => 'Ghifari Azka Wali, S.Tr.Stat',
                'jabatan' => 'Statistisi Ahli Pertama',
                'peran' => 'Pejabat Pembuat Komitmen',
                'nip' => '199803222019121003',
                'deskripsi' => 'bertanggung jawab dalam mengelola dan mengendalikan pelaksanaan anggaran kegiatan statistik.',
                'foto' => 'assets/images/profil/ghifari.png',
            ],
             [
                'nama' => 'Fitra Rustam, S.E',
                'jabatan' => 'Kasubbag Umum',
                'peran' => 'Pejabat Penandatanganan Surat Perintah Membayar',
                'nip' => '198805182008011001',
                'deskripsi' => 'Bertanggung jawab memeriksa dokumen permintaan pembayaran dari PPK sebelum menerbitkan dan menandatangani SPM.',
                'foto' => 'assets/images/profil/fitra.png',
            ],
             [
                'nama' => 'Mia Maysura Syahmara, A,Md ',
                'jabatan' => 'Statistisi Terampil',
                'peran' => 'Bendahara Pengeluaran',
                'nip' => '199605312022032010',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco.',
                'foto' => 'assets/images/profil/miya.webp',
            ],
             [
                'nama' => 'Syahputra Raiza, A.Md',
                'jabatan' => 'Statistisi Terampil',
                'peran' => 'Staf Pengelola Keuangan (PPABP)',
                'nip' => '198811242022031002',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco.',
                'foto' => 'assets/images/profil/rayza.webp',
            ],
             [
                'nama' => 'Reza Aulya, A.Md.Kom',
                'jabatan' => 'Pranata Komputer Terampil',
                'peran' => 'Staf Pengelola Keuangan',
                'nip' => '199712242024211004',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco.',
                'foto' => 'assets/images/profil/reza.webp',
            ],
            
        ];

        $timDeveloper = [

             [
                'urutan' => '01',
                'nama' => 'Hafidh Nasution, S.Tr.Stat ',
                'peran' => 'Project Manager',
                'divisi' => 'Pranata Komputer Ahli Pertama',
                'icon' => 'bi-code-slash',
                'deskripsi' => 'Mengkoordinasikan seluruh tahapan pengembangan, mulai dari perencanaan, alokasi tugas developer, monitoring progres, hingga memastikan kualitas kode dan dokumentasi.',
                'keahlian' => ['Laravel 12', 'PHP', 'Bootstrap 5', 'java script', 'css', 'System Architecture'],
                'foto' => 'assets/images/profil/hafid.webp',
            ],

            [
                'urutan' => '02',
                'nama' => 'Almuhayatsyah, S.Kom',
                'peran' => 'Fullstack Developer',
                'divisi' => 'Pranata Komputer — MagangHub BPS Nagan Raya',
                'icon' => 'bi-code-slash',
                'deskripsi' => 'Merancang arsitektur aplikasi end-to-end, mengintegrasikan alur bisnis pengelolaan POK, verifikasi pencairan, hingga pelaporan SPJ.',
                'keahlian' => ['Laravel 12', 'PHP', 'Bootstrap 5', 'java script', 'css', 'System Architecture'],
                'foto' => 'assets/images/profil/ayat.jpeg',
            ],
            [
                'urutan' => '03',
                'nama' => 'Nadia Pramesti, S.Kom',
                'peran' => 'Database Developer',
                'divisi' => 'Pranata Komputer — MagangHub BPS Nagan Raya',
                'icon' => 'bi-database-fill-gear',
                'deskripsi' => 'Menyusun pemodelan basis data anggaran DIPA/POK, struktur relasi kode MAK, pemetaan tim kerja, serta integritas data realisasi.',
                'keahlian' => ['MySQL', 'Database Design', 'Query Optimization'],
                'foto' => 'assets/images/profil/neneng.jpeg',
            ],
            [
                'urutan' => '04',
                'nama' => 'Andini, S.Kom',
                'peran' => 'Frontend Developer',
                'divisi' => 'Pranata Komputer — MagangHub BPS Nagan Raya',
                'icon' => 'bi-window-sidebar',
                'deskripsi' => 'Mengembangkan antarmuka pengguna yang modern, responsif, dan intuitif — termasuk keranjang pengajuan dana dan pelacak status interaktif.',
                'keahlian' => ['Bootstrap 5', 'css', 'java script',],
                'foto' => 'assets/images/profil/dini.jpeg',
            ],

            
        ];

        // Tahap antrian: 1 Cek Staf Keuangan, 2 Persetujuan PPK, 3 Penerbitan SPM (PPSPM), 4 Pencairan Bendahara
        // Nomor antrian bersifat global berdasarkan waktu masuk. Berkas hasil perbaikan (-R1) lanjut dari tahap terakhir.
        $antrianAktif = [
            [
                'no' => 1, 'revisi' => 0, 'kode' => 'NP-041', 'tim' => 'Tim Neraca Produksi',
                'kegiatan' => 'Pelatihan Petugas SKTNP Triwulan IV', 'nominal' => 2692000,
                'tahap' => 4, 'tahap_label' => 'Pencairan Bendahara', 'tgl_masuk' => '24 Nov 2026',
                'keterangan' => 'Berkas sudah lolos seluruh verifikasi dan sedang diproses pencairannya oleh Bendahara Pengeluaran.',
            ],
            [
                'no' => 2, 'revisi' => 1, 'kode' => 'SOS-040', 'tim' => 'Tim Statistik Sosial',
                'kegiatan' => 'Pengawasan Lapangan Susenas Kor & Modul', 'nominal' => 6450000,
                'tahap' => 3, 'tahap_label' => 'Penerbitan SPM (PPSPM)', 'tgl_masuk' => '24 Nov 2026',
                'keterangan' => 'Berkas hasil perbaikan (-R1) kembali ke tahap terakhirnya dan sedang diterbitkan SPM oleh PPSPM.',
            ],
            [
                'no' => 3, 'revisi' => 0, 'kode' => 'DIS-043', 'tim' => 'Tim Statistik Distribusi',
                'kegiatan' => 'Pencacahan Survei Harga Produsen Perdesaan', 'nominal' => 2850000,
                'tahap' => 2, 'tahap_label' => 'Persetujuan PPK', 'tgl_masuk' => '25 Nov 2026',
                'keterangan' => 'Berkas sedang diperiksa dan menunggu persetujuan Pejabat Pembuat Komitmen.',
            ],
            [
                'no' => 4, 'revisi' => 0, 'kode' => 'UM-044', 'tim' => 'Subbag Umum',
                'kegiatan' => 'Rapat Koordinasi Evaluasi Kinerja Satker', 'nominal' => 4200000,
                'tahap' => 1, 'tahap_label' => 'Cek Staf Keuangan', 'tgl_masuk' => '26 Nov 2026',
                'keterangan' => 'Berkas baru masuk dan sedang dicek kelengkapan awal oleh Staf Pengelola Keuangan.',
            ],
            [
                'no' => 5, 'revisi' => 0, 'kode' => 'PRO-045', 'tim' => 'Tim Statistik Produksi',
                'kegiatan' => 'Supervisi Lapangan Survei Ubinan Padi', 'nominal' => 3600000,
                'tahap' => 1, 'tahap_label' => 'Cek Staf Keuangan', 'tgl_masuk' => '27 Nov 2026',
                'keterangan' => 'Berkas baru masuk dan menunggu giliran dicek Staf Pengelola Keuangan.',
            ],
        ];

        // Berkas yang keluar sementara dari antrian. pemilik_aksi: 'tim' = menunggu perbaikan tim, 'admin' = menunggu konfirmasi admin
        $antrianPending = [
            [
                'no_asal' => 3, 'kode' => 'IPDS-039', 'tim' => 'Tim IPDS',
                'kegiatan' => 'Pengolahan Data & Pemutakhiran Peta Digital', 'nominal' => 1850000,
                'tahap' => 2, 'tahap_label' => 'Persetujuan PPK', 'tgl_ditahan' => '25 Nov 2026',
                'alasan' => 'Volume ATK tidak sesuai dengan RAB kegiatan. Mohon sesuaikan dan unggah ulang.',
                'pemilik_aksi' => 'tim',
                'keterangan' => 'Tim perlu memperbaiki pengajuan. Setelah dikonfirmasi admin, berkas kembali ke tahap Persetujuan PPK dengan tanda -R1.',
            ],
            [
                'no_asal' => 2, 'kode' => 'NP-042', 'tim' => 'Tim Neraca Produksi',
                'kegiatan' => 'Rapat Rekonsiliasi Data PDRB Triwulan III', 'nominal' => 1268000,
                'tahap' => 1, 'tahap_label' => 'Cek Staf Keuangan', 'tgl_ditahan' => '26 Nov 2026',
                'alasan' => 'Perbaikan sudah dikirim tim (daftar hadir dilengkapi). Menunggu pengecekan ulang admin.',
                'pemilik_aksi' => 'admin',
                'keterangan' => 'Tim sudah memperbaiki berkas. Admin sedang meninjau, lalu berkas kembali ke tahap Cek Staf Keuangan dengan tanda -R1.',
            ],
        ];

        $antrianSelesai = [
            [
                'kode' => 'UM-037', 'tim' => 'Subbag Umum', 'kegiatan' => 'Rapat Koordinasi Internal Triwulan III',
                'nominal' => 3100000, 'tgl_cair' => '11 Nov 2026', 'status' => 'Dana Dicairkan',
                'keterangan' => 'Dana telah ditransfer. Silakan unggah bukti SPJ setelah kegiatan melalui portal tim.',
            ],
            [
                'kode' => 'NP-035', 'tim' => 'Tim Neraca Produksi', 'kegiatan' => 'Pelatihan Petugas SKTNP Gelombang I',
                'nominal' => 2692000, 'tgl_cair' => '05 Nov 2026', 'status' => 'Dana Dicairkan',
                'keterangan' => 'Dana telah dicairkan dan berkas SPJ sedang diverifikasi akhir oleh Bendahara.',
            ],
            [
                'kode' => 'SOS-034', 'tim' => 'Tim Statistik Sosial', 'kegiatan' => 'Briefing Petugas Pendataan Potensi Desa (Podes)',
                'nominal' => 5400000, 'tgl_cair' => '02 Nov 2026', 'status' => 'Selesai (SPJ Lengkap)',
                'keterangan' => 'Pencairan dan pertanggungjawaban SPJ telah terverifikasi lengkap.',
            ],
        ];

        $timFilterPublik = collect($antrianAktif)->merge($antrianPending)->merge($antrianSelesai)
            ->pluck('tim')->unique()->values()->all();

        return view('landing', compact('keunggulan', 'timKeuangan', 'timDeveloper', 'antrianAktif', 'antrianPending', 'antrianSelesai', 'timFilterPublik'));
    }

    /**
     * Halaman Login (/login)
     */
    public function login(): View
    {
        return view('auth.login');
    }

    /**
     * Dashboard Admin (/dashboard)
     */
    public function dashboard(): View
    {
        return view('dashboard');
    }

    /**
     * 2. Sisi Admin: Master Data POK & Lihat Anggaran (/anggaran)
     */
    public function anggaran(): View
    {
        $ringkasan = [
            'total_pagu' => 7686700000,
            'total_kegiatan' => 18,
            'total_item' => 589,
            'pagu_aktif' => 7421001000,
            'item_aktif' => 542,
            'pagu_blokir' => 265697000,
            'item_blokir' => 47,
        ];

        $daftarKegiatan = [
            '2899 - Neraca Produksi',
            '2905 - Statistik Distribusi',
            '2907 - Statistik Sosial',
            '2901 - Statistik Produksi',
            '2886 - Dukungan Manajemen',
        ];

        $daftarTim = [
            'Tim Neraca Produksi',
            'Tim Statistik Sosial',
            'Tim Statistik Distribusi',
            'Tim Statistik Produksi',
            'Tim IPDS',
            'Subbag Umum',
        ];

        $itemsPok = [
            [
                'id' => 1,
                'kode_mak' => '2899.BMA.006.051.A.521211',
                'kegiatan' => '2899 - Neraca Produksi',
                'akun' => '521211 Belanja Bahan',
                'uraian' => 'Konsumsi fullday pelatihan petugas SKTNP',
                'tim_pic' => 'Tim Neraca Produksi',
                'volume' => '10 OK',
                'harga_satuan' => 63400,
                'pagu_awal' => 634000,
                'terpakai' => 317000,
                'sisa' => 317000,
                'status' => 'Aktif',
            ],
            [
                'id' => 2,
                'kode_mak' => '2899.BMA.006.051.B.522151',
                'kegiatan' => '2899 - Neraca Produksi',
                'akun' => '522151 Belanja Jasa Profesi',
                'uraian' => 'Honor pengajar petugas pelatihan SKTNP',
                'tim_pic' => 'Tim Neraca Produksi',
                'volume' => '18 OJP',
                'harga_satuan' => 111000,
                'pagu_awal' => 1998000,
                'terpakai' => 1110000,
                'sisa' => 888000,
                'status' => 'Aktif',
            ],
            [
                'id' => 3,
                'kode_mak' => '2899.BMA.006.051.A.521211',
                'kegiatan' => '2899 - Neraca Produksi',
                'akun' => '521211 Belanja Bahan',
                'uraian' => 'Perlengkapan pelatihan petugas (ATK & kit)',
                'tim_pic' => 'Tim Neraca Produksi',
                'volume' => '4 Set',
                'harga_satuan' => 15000,
                'pagu_awal' => 60000,
                'terpakai' => 0,
                'sisa' => 60000,
                'status' => 'Aktif',
            ],
            [
                'id' => 4,
                'kode_mak' => '2899.BMA.006.052.C.524111',
                'kegiatan' => '2899 - Neraca Produksi',
                'akun' => '524111 Belanja Perjalanan Dinas Biasa',
                'uraian' => 'Perjalanan konsultasi rekonsiliasi PDRB ke Provinsi',
                'tim_pic' => 'Tim Neraca Produksi',
                'volume' => '1 OP',
                'harga_satuan' => 4098000,
                'pagu_awal' => 4098000,
                'terpakai' => 0,
                'sisa' => 4098000,
                'status' => 'Blokir (*)',
            ],
            [
                'id' => 5,
                'kode_mak' => '2907.BMA.004.051.A.521213',
                'kegiatan' => '2907 - Statistik Sosial',
                'akun' => '521213 Honor Output Kegiatan',
                'uraian' => 'Honor petugas pencacahan lapangan Susenas Maret',
                'tim_pic' => 'Tim Statistik Sosial',
                'volume' => '45 OB',
                'harga_satuan' => 1250000,
                'pagu_awal' => 56250000,
                'terpakai' => 42500000,
                'sisa' => 13750000,
                'status' => 'Aktif',
            ],
            [
                'id' => 6,
                'kode_mak' => '2905.BMA.009.051.A.524113',
                'kegiatan' => '2905 - Statistik Distribusi',
                'akun' => '524113 Belanja Perjalanan Dinas Dalam Kota',
                'uraian' => 'Transpor lokal pencacahan Survei Harga Produsen (SHP)',
                'tim_pic' => null,
                'volume' => '32 OK',
                'harga_satuan' => 150000,
                'pagu_awal' => 4800000,
                'terpakai' => 0,
                'sisa' => 4800000,
                'status' => 'Aktif',
            ],
            [
                'id' => 7,
                'kode_mak' => '2901.BMA.002.051.A.521211',
                'kegiatan' => '2901 - Statistik Produksi',
                'akun' => '521211 Belanja Bahan',
                'uraian' => 'Penggandaan kuesioner & peta blok sensus Ubinan Padi',
                'tim_pic' => null,
                'volume' => '120 Eks',
                'harga_satuan' => 25000,
                'pagu_awal' => 3000000,
                'terpakai' => 750000,
                'sisa' => 2250000,
                'status' => 'Aktif',
            ],
            [
                'id' => 8,
                'kode_mak' => '2886.EBA.994.002.A.523121',
                'kegiatan' => '2886 - Dukungan Manajemen',
                'akun' => '523121 Belanja Pemeliharaan Peralatan & Mesin',
                'uraian' => 'Pemeliharaan server & jaringan intranet kantor BPS',
                'tim_pic' => 'Tim IPDS',
                'volume' => '1 Paket',
                'harga_satuan' => 18500000,
                'pagu_awal' => 18500000,
                'terpakai' => 0,
                'sisa' => 18500000,
                'status' => 'Blokir (*)',
            ],
        ];

        return view('admin.anggaran.index', compact('ringkasan', 'daftarKegiatan', 'daftarTim', 'itemsPok'));
    }

    /**
     * 3A. Sisi Admin: Verifikasi & Pencairan Realisasi Anggaran (/realisasi)
     */
    public function realisasi(): View
    {
        $antreanPengajuan = [
            [
                'id' => 'PGJ-2026-041',
                'tanggal' => '21 Nov 2026',
                'tim' => 'Tim Neraca Produksi',
                'pengaju' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Pelatihan Petugas SKTNP Triwulan IV',
                'jumlah_item' => 3,
                'total_nominal' => 2692000,
                'status' => 'Menunggu Verifikasi',
                'catatan' => '',
                'rincian_mak' => [
                    [
                        'kode_mak' => '2899.BMA.006.051.A.521211',
                        'akun' => '521211 Belanja Bahan',
                        'uraian' => 'Konsumsi fullday pelatihan petugas SKTNP',
                        'volume' => '10 OK',
                        'harga' => 63400,
                        'subtotal' => 634000,
                    ],
                    [
                        'kode_mak' => '2899.BMA.006.051.B.522151',
                        'akun' => '522151 Belanja Jasa Profesi',
                        'uraian' => 'Honor pengajar petugas pelatihan',
                        'volume' => '18 OJP',
                        'harga' => 111000,
                        'subtotal' => 1998000,
                    ],
                    [
                        'kode_mak' => '2899.BMA.006.051.A.521211',
                        'akun' => '521211 Belanja Bahan',
                        'uraian' => 'Perlengkapan pelatihan petugas',
                        'volume' => '4 Set',
                        'harga' => 15000,
                        'subtotal' => 60000,
                    ],
                ],
            ],
            [
                'id' => 'PGJ-2026-040',
                'tanggal' => '19 Nov 2026',
                'tim' => 'Tim Statistik Sosial',
                'pengaju' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Pengawasan Lapangan Susenas Kor & Modul',
                'jumlah_item' => 2,
                'total_nominal' => 6450000,
                'status' => 'Disetujui',
                'catatan' => 'Disetujui PPK, siap dicairkan Bendahara.',
                'rincian_mak' => [
                    [
                        'kode_mak' => '2907.BMA.004.051.A.524113',
                        'akun' => '524113 Perjalanan Dinas Dalam Kota',
                        'uraian' => 'Transpor pengawasan lapangan Susenas 10 kecamatan',
                        'volume' => '30 OK',
                        'harga' => 150000,
                        'subtotal' => 4500000,
                    ],
                    [
                        'kode_mak' => '2907.BMA.004.051.B.521211',
                        'akun' => '521211 Belanja Bahan',
                        'uraian' => 'Konsumsi rapat evaluasi petugas lapangan',
                        'volume' => '30 OK',
                        'harga' => 65000,
                        'subtotal' => 1950000,
                    ],
                ],
            ],
            [
                'id' => 'PGJ-2026-039',
                'tanggal' => '17 Nov 2026',
                'tim' => 'Tim Statistik Distribusi',
                'pengaju' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Pendataan Survei Harga Konsumen & Produsen',
                'jumlah_item' => 2,
                'total_nominal' => 3150000,
                'status' => 'Menunggu Verifikasi',
                'catatan' => '',
                'rincian_mak' => [
                    [
                        'kode_mak' => '2905.BMA.009.051.A.524113',
                        'akun' => '524113 Perjalanan Dinas Dalam Kota',
                        'uraian' => 'Transpor lokal pencacahan SHK & SHP',
                        'volume' => '18 OK',
                        'harga' => 150000,
                        'subtotal' => 2700000,
                    ],
                    [
                        'kode_mak' => '2905.BMA.009.051.A.521211',
                        'akun' => '521211 Belanja Bahan',
                        'uraian' => 'Penggandaan daftar harga pasar',
                        'volume' => '15 Paket',
                        'harga' => 30000,
                        'subtotal' => 450000,
                    ],
                ],
            ],
            [
                'id' => 'PGJ-2026-038',
                'tanggal' => '14 Nov 2026',
                'tim' => 'Tim IPDS',
                'pengaju' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Pengolahan Data & Pemutakhiran Peta Digital',
                'jumlah_item' => 1,
                'total_nominal' => 1850000,
                'status' => 'Revisi',
                'catatan' => 'Mohon sesuaikan jumlah volume ATK dengan RAB kegiatan.',
                'rincian_mak' => [
                    [
                        'kode_mak' => '2897.BMA.001.051.A.521211',
                        'akun' => '521211 Belanja Bahan',
                        'uraian' => 'Tinta plotter & kertas A1 cetak peta blok sensus',
                        'volume' => '1 Paket',
                        'harga' => 1850000,
                        'subtotal' => 1850000,
                    ],
                ],
            ],
            [
                'id' => 'PGJ-2026-037',
                'tanggal' => '10 Nov 2026',
                'tim' => 'Subbag Umum',
                'pengaju' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Rapat Koordinasi Evaluasi Kinerja Satker',
                'jumlah_item' => 2,
                'total_nominal' => 4200000,
                'status' => 'Dicairkan',
                'catatan' => 'Dana dicairkan via transfer UP Bendahara (11 Nov 2026).',
                'rincian_mak' => [
                    [
                        'kode_mak' => '2886.EBA.994.001.A.521211',
                        'akun' => '521211 Belanja Bahan',
                        'uraian' => 'Konsumsi rapat koordinasi internal',
                        'volume' => '40 OK',
                        'harga' => 75000,
                        'subtotal' => 3000000,
                    ],
                    [
                        'kode_mak' => '2886.EBA.994.001.A.521211',
                        'akun' => '521211 Belanja Bahan',
                        'uraian' => 'Spanduk & penggandaan materi rakor',
                        'volume' => '1 Paket',
                        'harga' => 1200000,
                        'subtotal' => 1200000,
                    ],
                ],
            ],
        ];

        return view('admin.realisasi.index', compact('antreanPengajuan'));
    }

    /**
     * 3B. Sisi Admin: Verifikasi SPJ (/spj)
     */
    public function spj(): View
    {
        $daftarSpj = [
            [
                'id' => 'SPJ-2026-028',
                'kode_pengajuan' => 'PGJ-2026-035',
                'tim' => 'Tim Neraca Produksi',
                'penanggung_jawab' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Pelatihan Petugas SKTNP Gelombang I',
                'tgl_cair' => '05 Nov 2026',
                'tgl_upload_spj' => '18 Nov 2026',
                'nominal_pengajuan' => 2692000,
                'realisasi_riil' => 2542000,
                'sisa_kembalian' => 150000,
                'status' => 'Menunggu Verifikasi',
                'lampiran' => [
                    ['nama' => 'Kuitansi_Konsumsi_SKTNP.pdf', 'jenis' => 'Kuitansi / Nota', 'ukuran' => '420 KB'],
                    ['nama' => 'Daftar_Hadir_Peserta_SKTNP.pdf', 'jenis' => 'Daftar Hadir', 'ukuran' => '680 KB'],
                    ['nama' => 'Dokumentasi_Pelatihan_SKTNP.jpg', 'jenis' => 'Foto Kegiatan', 'ukuran' => '1.2 MB'],
                    ['nama' => 'Bukti_Transfer_Sisa_150rb.jpg', 'jenis' => 'Bukti Transfer Sisa', 'ukuran' => '210 KB'],
                ],
            ],
            [
                'id' => 'SPJ-2026-027',
                'kode_pengajuan' => 'PGJ-2026-034',
                'tim' => 'Tim Statistik Sosial',
                'penanggung_jawab' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Briefing Petugas Pendataan Potensi Desa (Podes)',
                'tgl_cair' => '02 Nov 2026',
                'tgl_upload_spj' => '12 Nov 2026',
                'nominal_pengajuan' => 5400000,
                'realisasi_riil' => 5185000,
                'sisa_kembalian' => 215000,
                'status' => 'Menunggu Verifikasi',
                'lampiran' => [
                    ['nama' => 'Nota_Catering_Podes.pdf', 'jenis' => 'Kuitansi / Nota', 'ukuran' => '510 KB'],
                    ['nama' => 'Absensi_Petugas_Podes.pdf', 'jenis' => 'Daftar Hadir', 'ukuran' => '740 KB'],
                    ['nama' => 'Foto_Briefing_Podes.jpg', 'jenis' => 'Foto Kegiatan', 'ukuran' => '980 KB'],
                    ['nama' => 'Bukti_Setor_Sisa_215rb.jpg', 'jenis' => 'Bukti Transfer Sisa', 'ukuran' => '195 KB'],
                ],
            ],
            [
                'id' => 'SPJ-2026-026',
                'kode_pengajuan' => 'PGJ-2026-037',
                'tim' => 'Subbag Umum',
                'penanggung_jawab' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Rapat Koordinasi Evaluasi Kinerja Satker',
                'tgl_cair' => '11 Nov 2026',
                'tgl_upload_spj' => null,
                'nominal_pengajuan' => 4200000,
                'realisasi_riil' => 0,
                'sisa_kembalian' => 0,
                'status' => 'Belum Upload SPJ',
                'lampiran' => [],
            ],
            [
                'id' => 'SPJ-2026-025',
                'kode_pengajuan' => 'PGJ-2026-030',
                'tim' => 'Tim Statistik Produksi',
                'penanggung_jawab' => 'Lorem Ipsum',
                'avatar' => null,
                'kegiatan' => 'Supervisi Lapangan Survei Ubinan Padi',
                'tgl_cair' => '24 Okt 2026',
                'tgl_upload_spj' => '03 Nov 2026',
                'nominal_pengajuan' => 3600000,
                'realisasi_riil' => 3600000,
                'sisa_kembalian' => 0,
                'status' => 'Selesai',
                'lampiran' => [
                    ['nama' => 'SPD_Ubinan_Padi.pdf', 'jenis' => 'Kuitansi / Nota', 'ukuran' => '615 KB'],
                    ['nama' => 'Laporan_Perjadin.pdf', 'jenis' => 'Daftar Hadir', 'ukuran' => '480 KB'],
                    ['nama' => 'Foto_Ubinan_Lapangan.jpg', 'jenis' => 'Foto Kegiatan', 'ukuran' => '1.4 MB'],
                ],
            ],
        ];

        return view('admin.spj.index', compact('daftarSpj'));
    }

    /**
     * 4A. Sisi Pegawai: Dashboard Tim (/pegawai/dashboard)
     */
    public function pegawaiDashboard(): View
    {
        $tim = [
            'nama_tim' => 'Tim Neraca maganghub',
            'ketua' => 'Lorem Ipsum',
            'pagu_aktif' => 7073000,
            'pagu_blokir' => 4098000,
            'pengajuan_aktif_count' => 2,
            'pengajuan_aktif_nominal' => 2692000,
            'tagihan_spj_count' => 1,
        ];

        $pengajuanTim = [
            [
                'id' => 'PGJ-2026-041',
                'nama_kegiatan' => 'Pelatihan Petugas SKTNP Triwulan IV',
                'tanggal' => '21 Nov 2026',
                'nominal' => 2692000,
                'step_index' => 4, // 0=Draft, 1=Diajukan, 2=Disetujui Bendahara, 3=Dana Dicairkan, 4=Menunggu SPJ, 5=Selesai
                'status_label' => 'Menunggu SPJ',
                'jatuh_tempo_spj' => '26 Nov 2026 (H-3)',
                'catatan' => 'Dana telah ditransfer ke rekening penanggung jawab. Mohon unggah bukti SPJ paling lambat 5 hari kerja.',
            ],
            [
                'id' => 'PGJ-2026-043',
                'nama_kegiatan' => 'Rapat Rekonsiliasi Data PDRB Triwulan III',
                'tanggal' => '22 Nov 2026',
                'nominal' => 1268000,
                'step_index' => 2, // Disetujui Bendahara
                'status_label' => 'Disetujui Bendahara',
                'jatuh_tempo_spj' => '-',
                'catatan' => 'Pengajuan telah disetujui Bendahara dan sedang dijadwalkan untuk pencairan dana.',
            ],
            [
                'id' => 'PGJ-2026-031',
                'nama_kegiatan' => 'Pengumpulan Data Survei Khusus Perusahaan Swasta',
                'tanggal' => '28 Okt 2026',
                'nominal' => 3113000,
                'step_index' => 5, // Selesai
                'status_label' => 'Selesai',
                'jatuh_tempo_spj' => 'Terverifikasi',
                'catatan' => 'Seluruh berkas SPJ dan bukti pengembalian sisa Rp 0 telah diverifikasi selesai.',
            ],
        ];

        $steps = [
            ['label' => 'Draft', 'icon' => 'bi-file-earmark-text'],
            ['label' => 'Diajukan', 'icon' => 'bi-send'],
            ['label' => 'Disetujui Bendahara', 'icon' => 'bi-patch-check'],
            ['label' => 'Dana Dicairkan', 'icon' => 'bi-cash-stack'],
            ['label' => 'Menunggu SPJ', 'icon' => 'bi-cloud-upload'],
            ['label' => 'Selesai', 'icon' => 'bi-check-circle-fill'],
        ];

        return view('pegawai.dashboard', compact('tim', 'pengajuanTim', 'steps'));
    }

    /**
     * 4B. Sisi Pegawai: Form Pengajuan ala Keranjang E-Commerce (/pegawai/ajukan)
     */
    public function pegawaiAjukan(): View
    {
        $tim = [
            'nama_tim' => 'Tim Neraca Produksi',
            'pagu_aktif' => 7073000,
            'pagu_blokir' => 4098000,
        ];

        // Sengaja TANPA kode MAK / Akun teknis agar ramah pengguna pegawai teknis
        $daftarKebutuhan = [
            [
                'id' => 'item-1',
                'nama' => 'Konsumsi Fullday Pelatihan SKTNP',
                'kategori' => 'Konsumsi & Rapat',
                'deskripsi' => 'Paket makan siang dan snack 2x peserta pelatihan petugas lapangan SKTNP.',
                'satuan' => 'OK',
                'tersedia' => 10,
                'harga' => 63400,
                'icon' => 'bi-cup-hot',
                'diblokir' => false,
                'alasan_blokir' => null,
            ],
            [
                'id' => 'item-2',
                'nama' => 'Honor Pengajar Petugas Pelatihan',
                'kategori' => 'Jasa & Honorarium',
                'deskripsi' => 'Honorarium instruktur daerah (Inda) / pengajar kelas pelatihan petugas SKTNP.',
                'satuan' => 'OJP',
                'tersedia' => 18,
                'harga' => 111000,
                'icon' => 'bi-person-video3',
                'diblokir' => false,
                'alasan_blokir' => null,
            ],
            [
                'id' => 'item-3',
                'nama' => 'Perlengkapan Pelatihan Petugas',
                'kategori' => 'Perlengkapan & ATK',
                'deskripsi' => 'Kit pelatihan berupa map, buku catatan, pulpen, dan tanda pengenal peserta.',
                'satuan' => 'Set',
                'tersedia' => 4,
                'harga' => 15000,
                'icon' => 'bi-bag-check',
                'diblokir' => false,
                'alasan_blokir' => null,
            ],
            [
                'id' => 'item-4',
                'nama' => 'Perjalanan Konsultasi ke Provinsi',
                'kategori' => 'Perjalanan Dinas',
                'deskripsi' => 'Tiket, penginapan, dan uang harian konsultasi rekonsiliasi PDRB ke BPS Provinsi Aceh.',
                'satuan' => 'OP',
                'tersedia' => 1,
                'harga' => 4098000,
                'icon' => 'bi-lock-fill',
                'diblokir' => true,
                'alasan_blokir' => 'Anggaran diblokir (*), tidak dapat diajukan',
            ],
        ];

        $pengajuanMenungguSpj = [
            [
                'id' => 'PGJ-2026-041',
                'nama_kegiatan' => 'Pelatihan Petugas SKTNP Triwulan IV',
                'nominal' => 2692000,
            ],
        ];

        return view('pegawai.ajukan', compact('tim', 'daftarKebutuhan', 'pengajuanMenungguSpj'));
    }
}
