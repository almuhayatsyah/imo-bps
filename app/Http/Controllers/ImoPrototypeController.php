<?php

namespace App\Http\Controllers;

use App\Models\Anggaran;
use App\Models\DetailAnggaran;
use App\Models\Pembayaran;
use App\Models\PengajuanHonor;
use App\Models\Spj;
use App\Models\TimKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ImoPrototypeController extends Controller
{
    /**
     * 1. Landing Page Publik (/) — Papan Antrian Publik terhubung ke DB `imobps`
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
                'deskripsi' => 'Penanggung jawab utama otorisasi kebijakan anggaran dan pelaksanaan DIPA satker BPS Kabupaten Nagan Raya.',
                'foto' => 'assets/images/profil/nuri.webp',
            ],
            [
                'nama' => 'Ghiffari Azka Wali, S.Tr.Stat',
                'jabatan' => 'Statistisi Ahli Pertama',
                'peran' => 'Pejabat Pembuat Komitmen',
                'nip' => '199803222019121003',
                'deskripsi' => 'Bertanggung jawab dalam mengelola dan mengendalikan pelaksanaan anggaran kegiatan statistik serta menerbitkan SPP.',
                'foto' => 'assets/images/profil/ghifari.png',
            ],
            [
                'nama' => 'Fitra Rustam, SE',
                'jabatan' => 'Kasubbag Umum',
                'peran' => 'Pejabat Penandatangan Surat Perintah Membayar',
                'nip' => '198805182008011001',
                'deskripsi' => 'Bertanggung jawab memeriksa dokumen permintaan pembayaran dari PPK sebelum menerbitkan dan menandatangani SPM.',
                'foto' => 'assets/images/profil/fitra.png',
            ],
            [
                'nama' => 'Mia Maysura Syahmara, A.Md',
                'jabatan' => 'Statistisi Terampil',
                'peran' => 'Bendahara Pengeluaran',
                'nip' => '199605312022032010',
                'deskripsi' => 'Mengelola pencairan dana UP/LS kepada tim teknis serta memverifikasi kelengkapan bukti SPJ.',
                'foto' => 'assets/images/profil/miya.webp',
            ],
            [
                'nama' => 'Syaputra Raiza, A.Md',
                'jabatan' => 'Statistisi Terampil',
                'peran' => 'Staf Pengelola Keuangan (PPABP)',
                'nip' => '198811242022031002',
                'deskripsi' => 'Membantu verifikasi awal dokumen pengajuan, perhitungan honorarium petugas, dan kepatuhan standar biaya.',
                'foto' => 'assets/images/profil/rayza.webp',
            ],
            [
                'nama' => 'Reza Aulya, A.Md.Kom',
                'jabatan' => 'Pranata Komputer Terampil',
                'peran' => 'Staf Pengelola Keuangan',
                'nip' => '199712242024211004',
                'deskripsi' => 'Mendukung pemeriksaan administrasi berkas pengajuan serta pengarsipan dokumen pertanggungjawaban keuangan.',
                'foto' => 'assets/images/profil/reza.webp',
            ],
        ];

        $timDeveloper = [
            [
                'urutan' => '01',
                'nama' => 'Hafidh Nasution, S.Tr.Stat ',
                'peran' => 'Project Manager',
                'divisi' => 'Pranata Komputer Ahli Pertama',
                'icon' => 'bi-diagram-3-fill',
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
                'peran' => 'Database Administrator',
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
                'keahlian' => ['Bootstrap 5', 'css', 'java script'],
                'foto' => 'assets/images/profil/dini.jpeg',
            ],
        ];

        $heroStats = [
            'total_pagu' => (float) Anggaran::sum('nominal_anggaran'),
            'total_kegiatan' => Anggaran::distinct('kode_kegiatan')->count('kode_kegiatan'),
            'total_item' => Anggaran::count(),
        ];

        $allPengajuan = PengajuanHonor::with(['tim', 'pembayaran', 'spj'])->get();

        $antrianAktif = $allPengajuan
            ->filter(fn ($p) => ! $p->is_pending && in_array($p->status, ['Menunggu Verifikasi', 'Disetujui']))
            ->sortBy('antrian')
            ->values()
            ->map(function ($p, $idx) {
                return [
                    'no' => $p->antrian ?? ($idx + 1),
                    'revisi' => (int) $p->revisi_ke,
                    'kode' => $p->kode_pengajuan ?: ('PGJ-' . $p->id),
                    'tim' => $p->tim?->nama_tim ?? 'Tim Kerja',
                    'kegiatan' => $p->nama_kegiatan,
                    'nominal' => (float) $p->nominal,
                    'tahap' => (int) $p->tahap,
                    'tahap_label' => $p->tahap_label,
                    'tgl_masuk' => $p->created_at?->format('d M Y') ?? date('d M Y'),
                    'keterangan' => $p->catatan_revisi ?: "Berkas berada pada tahap {$p->tahap}/4 ({$p->tahap_label}).",
                ];
            })
            ->values()
            ->all();

        $antrianPending = $allPengajuan
            ->filter(fn ($p) => $p->is_pending)
            ->sortByDesc('tgl_ditahan')
            ->values()
            ->map(function ($p) {
                return [
                    'no_asal' => (int) ($p->antrian ?? 1),
                    'kode' => $p->kode_pengajuan ?: ('PGJ-' . $p->id),
                    'tim' => $p->tim?->nama_tim ?? 'Tim Kerja',
                    'kegiatan' => $p->nama_kegiatan,
                    'nominal' => (float) $p->nominal,
                    'tahap' => (int) $p->tahap,
                    'tahap_label' => $p->tahap_label,
                    'tgl_ditahan' => $p->tgl_ditahan?->format('d M Y') ?? date('d M Y'),
                    'alasan' => $p->catatan_revisi ?: 'Perlu penyesuaian dokumen pengajuan.',
                    'pemilik_aksi' => $p->pemilik_aksi === 'admin' ? 'admin' : 'tim',
                    'keterangan' => $p->pemilik_aksi === 'admin'
                        ? "Tim sudah mengirim perbaikan. Admin meninjau, lalu berkas kembali ke tahap {$p->tahap_label} dengan tanda -R" . ($p->revisi_ke + 1) . '.'
                        : "Tim perlu memperbaiki pengajuan. Setelah dikonfirmasi admin, berkas kembali ke tahap {$p->tahap_label} dengan tanda -R" . ($p->revisi_ke + 1) . '.',
                ];
            })
            ->values()
            ->all();

        $antrianSelesai = $allPengajuan
            ->filter(fn ($p) => in_array($p->status, ['Dicairkan', 'Selesai']))
            ->sortByDesc('id')
            ->values()
            ->map(function ($p) {
                $statusLabel = $p->status === 'Selesai'
                    ? 'Selesai (SPJ Lengkap)'
                    : ($p->spj ? 'Dana Dicairkan (SPJ Masuk)' : 'Dana Dicairkan');
                return [
                    'kode' => $p->kode_pengajuan ?: ('PGJ-' . $p->id),
                    'tim' => $p->tim?->nama_tim ?? 'Tim Kerja',
                    'kegiatan' => $p->nama_kegiatan,
                    'nominal' => (float) $p->nominal,
                    'tgl_cair' => $p->pembayaran?->tgl_pembayaran?->format('d M Y') ?? ($p->created_at?->format('d M Y') ?? date('d M Y')),
                    'status' => $statusLabel,
                    'keterangan' => $p->status === 'Selesai'
                        ? 'Pencairan dan pertanggungjawaban SPJ telah terverifikasi lengkap.'
                        : 'Dana telah ditransfer Bendahara. Silakan unggah bukti SPJ melalui portal tim.',
                ];
            })
            ->values()
            ->all();

        $timFilterPublik = collect($antrianAktif)
            ->merge($antrianPending)
            ->merge($antrianSelesai)
            ->pluck('tim')
            ->unique()
            ->values()
            ->all();

        return view('landing', compact('keunggulan', 'timKeuangan', 'timDeveloper', 'heroStats', 'antrianAktif', 'antrianPending', 'antrianSelesai', 'timFilterPublik'));
    }

    /**
     * Halaman Login (/login) — Tetap mode demo cepat (menunggu integrasi SSO BPS)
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
        $ringkasan = [
            'total_pagu' => (float) Anggaran::sum('nominal_anggaran'),
            'total_kegiatan' => Anggaran::distinct('kode_kegiatan')->count('kode_kegiatan'),
            'total_item' => Anggaran::count(),
            'pagu_aktif' => (float) Anggaran::where('is_blocked', false)->sum('nominal_anggaran'),
            'item_aktif' => Anggaran::where('is_blocked', false)->count(),
            'pagu_blokir' => (float) Anggaran::where('is_blocked', true)->sum('nominal_anggaran'),
            'item_blokir' => Anggaran::where('is_blocked', true)->count(),
            'total_realisasi' => (float) Anggaran::sum('realisasi_anggaran'),
        ];

        $pengajuanTerbaru = PengajuanHonor::with(['tim', 'pegawai', 'spj'])
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $bulanIndo = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyLabels = [];
        $monthlyPengajuan = [];
        $monthlyRealisasi = [];

        for ($i = 7; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $monthlyLabels[] = $bulanIndo[(int) $monthDate->month] . ' ' . $monthDate->format('y');

            $monthlyPengajuan[] = (float) PengajuanHonor::whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->sum('nominal');

            $monthlyRealisasi[] = (float) \App\Models\Pembayaran::whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->sum('nominal_dicairkan');
        }

        $countSelesai = PengajuanHonor::where('status', 'Selesai')->count();
        $countRevisi = PengajuanHonor::where('status', 'Revisi')->count();
        $countTotal = PengajuanHonor::count();
        $countProses = max(0, $countTotal - $countSelesai - $countRevisi);

        $pctSelesai = $countTotal > 0 ? (int) round(($countSelesai / $countTotal) * 100) : 0;
        $pctRevisi = $countTotal > 0 ? (int) round(($countRevisi / $countTotal) * 100) : 0;
        $pctProses = $countTotal > 0 ? max(0, 100 - $pctSelesai - $pctRevisi) : 0;

        $sparkAktif = Anggaran::where('is_blocked', false)
            ->selectRaw('kode_kegiatan, SUM(nominal_anggaran) as total')
            ->groupBy('kode_kegiatan')
            ->orderBy('kode_kegiatan')
            ->limit(8)
            ->pluck('total')
            ->map(fn ($v) => round((float) $v / 1000000, 2))
            ->values()
            ->all();

        $sparkBlokir = Anggaran::where('is_blocked', true)
            ->selectRaw('kode_kegiatan, SUM(nominal_anggaran) as total')
            ->groupBy('kode_kegiatan')
            ->orderBy('kode_kegiatan')
            ->limit(8)
            ->pluck('total')
            ->map(fn ($v) => round((float) $v / 1000000, 2))
            ->values()
            ->all();

        if (count($sparkAktif) < 2) {
            $sparkAktif = array_pad($sparkAktif, 6, 0);
        }
        if (count($sparkBlokir) < 2) {
            $sparkBlokir = array_pad($sparkBlokir, 6, 0);
        }

        $chartData = [
            'monthly_labels' => $monthlyLabels,
            'monthly_pengajuan' => $monthlyPengajuan,
            'monthly_realisasi' => $monthlyRealisasi,
            'status_counts' => [$countSelesai, $countProses, $countRevisi],
            'status_percentages' => [
                'selesai' => $pctSelesai,
                'proses' => $pctProses,
                'revisi' => $pctRevisi,
            ],
            'status_total' => $countTotal,
            'spark_aktif' => $sparkAktif,
            'spark_blokir' => $sparkBlokir,
        ];

        return view('dashboard', compact('ringkasan', 'pengajuanTerbaru', 'chartData'));
    }

    /**
     * 2. Sisi Admin: Master Data POK & Lihat Anggaran (/anggaran)
     */
    public function anggaran(Request $request): View
    {
        $ringkasan = [
            'total_pagu' => (float) Anggaran::sum('nominal_anggaran'),
            'total_kegiatan' => Anggaran::distinct('kode_kegiatan')->count('kode_kegiatan'),
            'total_item' => Anggaran::count(),
            'pagu_aktif' => (float) Anggaran::where('is_blocked', false)->sum('nominal_anggaran'),
            'item_aktif' => Anggaran::where('is_blocked', false)->count(),
            'pagu_blokir' => (float) Anggaran::where('is_blocked', true)->sum('nominal_anggaran'),
            'item_blokir' => Anggaran::where('is_blocked', true)->count(),
        ];

        $daftarKegiatan = Anggaran::select('kode_kegiatan', DB::raw('MAX(kegiatan) as kegiatan'))
            ->groupBy('kode_kegiatan')
            ->orderBy('kode_kegiatan')
            ->get();

        $daftarTim = TimKerja::orderBy('id')->get();

        $query = Anggaran::with('tim');

        if ($request->filled('kegiatan')) {
            $query->where('kode_kegiatan', $request->string('kegiatan'));
        }
        if ($request->filled('tim')) {
            if ($request->string('tim')->toString() === 'unmapped') {
                $query->whereNull('tim_id');
            } else {
                $query->where('tim_id', $request->integer('tim'));
            }
        }
        if ($request->filled('status')) {
            if ($request->string('status')->toString() === 'aktif') {
                $query->where('is_blocked', false);
            } elseif ($request->string('status')->toString() === 'blokir') {
                $query->where('is_blocked', true);
            }
        }
        if ($request->filled('q')) {
            $q = '%' . trim($request->string('q')->toString()) . '%';
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_RO', 'like', $q)
                    ->orWhere('kode_kegiatan', 'like', $q)
                    ->orWhere('kode_belanja', 'like', $q)
                    ->orWhere('kegiatan', 'like', $q)
                    ->orWhere('belanja', 'like', $q)
                    ->orWhere('detail_belanja', 'like', $q);
            });
        }

        $itemsPok = $query->orderBy('id')->paginate(25)->withQueryString();

        return view('admin.anggaran.index', compact('ringkasan', 'daftarKegiatan', 'daftarTim', 'itemsPok'));
    }

    public function anggaranMapping(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'anggaran_ids' => ['required', 'array', 'min:1'],
            'anggaran_ids.*' => ['integer', 'exists:anggaran,id'],
            'tim_id' => ['required', 'integer', 'exists:tim_kerja,id'],
        ]);

        Anggaran::whereIn('id', $validated['anggaran_ids'])->update([
            'tim_id' => $validated['tim_id'],
        ]);

        $tim = TimKerja::find($validated['tim_id']);
        $count = count($validated['anggaran_ids']);

        return back()->with('success', "{$count} item POK berhasil di-mapping ke {$tim->nama_tim}.");
    }

    /**
     * 2B. Sisi Admin: Halaman Khusus Mapping Tim PIC Berbasis Grup Kegiatan & RO (/anggaran/mapping)
     */
    public function anggaranMappingPage(Request $request): View
    {
        $daftarTim = TimKerja::orderBy('id')->get();
        $allAnggaran = Anggaran::with('tim')
            ->orderBy('kode_kegiatan')
            ->orderBy('kode_RO')
            ->orderBy('id')
            ->get();

        $ringkasan = [
            'total_item' => $allAnggaran->count(),
            'total_pagu' => (float) $allAnggaran->sum('nominal_anggaran'),
            'mapped_item' => $allAnggaran->whereNotNull('tim_id')->count(),
            'mapped_pagu' => (float) $allAnggaran->whereNotNull('tim_id')->sum('nominal_anggaran'),
            'unmapped_item' => $allAnggaran->whereNull('tim_id')->count(),
            'unmapped_pagu' => (float) $allAnggaran->whereNull('tim_id')->sum('nominal_anggaran'),
        ];

        $timStats = $daftarTim->map(function ($tim) use ($allAnggaran) {
            $items = $allAnggaran->where('tim_id', $tim->id);
            return [
                'id' => $tim->id,
                'kode_tim' => $tim->kode_tim,
                'nama_tim' => $tim->nama_tim,
                'item_count' => $items->count(),
                'total_pagu' => (float) $items->sum('nominal_anggaran'),
                'pagu_aktif' => (float) $items->where('is_blocked', false)->sum('nominal_anggaran'),
                'item_blokir' => $items->where('is_blocked', true)->count(),
            ];
        })->values();

        $daftarKegiatan = $allAnggaran
            ->groupBy('kode_kegiatan')
            ->map(function ($items, $kodeKeg) {
                $first = $items->first();
                return [
                    'kode_kegiatan' => $kodeKeg,
                    'kegiatan' => $first->kegiatan,
                    'total_item' => $items->count(),
                    'unmapped_count' => $items->whereNull('tim_id')->count(),
                    'total_pagu' => (float) $items->sum('nominal_anggaran'),
                ];
            })
            ->values();

        $roGroups = $allAnggaran
            ->groupBy(fn ($item) => ($item->kode_kegiatan ?: '-') . '||' . ($item->kode_RO ?: '-'))
            ->map(function ($items) {
                $first = $items->first();
                $totalItem = $items->count();
                $unmappedCount = $items->whereNull('tim_id')->count();
                $mappedCount = $totalItem - $unmappedCount;

                $statusMapping = match (true) {
                    $mappedCount === 0 => 'unmapped',
                    $unmappedCount === 0 => 'complete',
                    default => 'partial',
                };

                $timBreakdown = $items->groupBy(fn ($i) => $i->tim_id ? (string) $i->tim_id : 'unmapped')
                    ->map(function ($sub, $key) {
                        return [
                            'tim_id' => $key === 'unmapped' ? null : (int) $key,
                            'nama_tim' => $key === 'unmapped' ? 'Belum Di-mapping' : ($sub->first()->tim->nama_tim ?? 'Tim'),
                            'kode_tim' => $key === 'unmapped' ? 'UNMAPPED' : ($sub->first()->tim->kode_tim ?? 'TIM'),
                            'count' => $sub->count(),
                            'pagu' => (float) $sub->sum('nominal_anggaran'),
                        ];
                    })
                    ->sortBy(fn ($b) => $b['tim_id'] === null ? 0 : 1)
                    ->values();

                return [
                    'group_key' => md5(($first->kode_kegiatan ?: '-') . '||' . ($first->kode_RO ?: '-')),
                    'kode_kegiatan' => $first->kode_kegiatan ?: '-',
                    'kegiatan' => $first->kegiatan ?: '-',
                    'kode_RO' => $first->kode_RO ?: '',
                    'ro' => $first->ro ?: ($first->komponen ?: $first->kegiatan),
                    'total_item' => $totalItem,
                    'mapped_count' => $mappedCount,
                    'unmapped_count' => $unmappedCount,
                    'total_pagu' => (float) $items->sum('nominal_anggaran'),
                    'status_mapping' => $statusMapping,
                    'tim_breakdown' => $timBreakdown,
                    'items' => $items->values(),
                ];
            })
            ->values();

        $filterStatus = $request->string('status_mapping')->toString();
        $filterKegiatan = $request->string('kegiatan')->toString();
        $filterTim = $request->string('tim')->toString();
        $filterQ = trim($request->string('q')->toString());

        $filteredGroups = $roGroups->filter(function ($group) use ($filterStatus, $filterKegiatan, $filterTim, $filterQ) {
            if ($filterStatus === 'unmapped' && $group['unmapped_count'] === 0) {
                return false;
            }
            if ($filterStatus === 'partial' && $group['status_mapping'] !== 'partial') {
                return false;
            }
            if ($filterStatus === 'complete' && $group['status_mapping'] !== 'complete') {
                return false;
            }
            if ($filterKegiatan !== '' && $group['kode_kegiatan'] !== $filterKegiatan) {
                return false;
            }
            if ($filterTim === 'unmapped' && $group['unmapped_count'] === 0) {
                return false;
            }
            if ($filterTim !== '' && $filterTim !== 'unmapped') {
                $hasTim = $group['items']->contains(fn ($i) => (string) $i->tim_id === $filterTim);
                if (! $hasTim) {
                    return false;
                }
            }
            if ($filterQ !== '') {
                $needle = mb_strtolower($filterQ);
                $haystack = mb_strtolower(
                    $group['kode_kegiatan'] . ' ' .
                    $group['kegiatan'] . ' ' .
                    $group['kode_RO'] . ' ' .
                    $group['ro'] . ' ' .
                    $group['items']->map(fn ($i) => $i->komponen . ' ' . $i->detail_belanja . ' ' . $i->belanja)->implode(' ')
                );
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        return view('admin.anggaran.mapping', compact(
            'ringkasan',
            'timStats',
            'daftarTim',
            'daftarKegiatan',
            'filteredGroups',
            'filterStatus',
            'filterKegiatan',
            'filterTim',
            'filterQ'
        ));
    }

    public function anggaranMappingGroup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'scope' => ['required', 'in:ro,kegiatan'],
            'kode_kegiatan' => ['required', 'string', 'max:50'],
            'kode_RO' => ['nullable', 'string', 'max:50'],
            'tim_id' => ['required', 'integer', 'exists:tim_kerja,id'],
            'mode' => ['required', 'in:unmapped_only,overwrite_all'],
        ]);

        $query = Anggaran::where('kode_kegiatan', $validated['kode_kegiatan']);

        if ($validated['scope'] === 'ro') {
            $kodeRo = trim((string) ($validated['kode_RO'] ?? ''));
            if ($kodeRo !== '') {
                $query->where('kode_RO', $kodeRo);
            } else {
                $query->where(function ($q) {
                    $q->whereNull('kode_RO')->orWhere('kode_RO', '');
                });
            }
        }

        if ($validated['mode'] === 'unmapped_only') {
            $query->whereNull('tim_id');
        }

        $updated = $query->update([
            'tim_id' => $validated['tim_id'],
        ]);

        $tim = TimKerja::findOrFail($validated['tim_id']);
        $targetLabel = $validated['scope'] === 'kegiatan'
            ? "Kegiatan {$validated['kode_kegiatan']}"
            : "RO " . ($validated['kode_RO'] ?: $validated['kode_kegiatan']);

        if ($updated === 0) {
            return back()->with('warning', "Tidak ada item yang diperbarui pada {$targetLabel} (semua item sudah memiliki Tim PIC atau gunakan mode Timpa Semua).");
        }

        return back()->with('success', "{$updated} item pada {$targetLabel} berhasil di-mapping ke {$tim->nama_tim}.");
    }

    public function anggaranToggleBlokir(Anggaran $anggaran): RedirectResponse
    {
        $anggaran->update(['is_blocked' => ! $anggaran->is_blocked]);
        $statusLabel = $anggaran->is_blocked ? 'Blokir (*)' : 'Aktif';

        return back()->with(
            $anggaran->is_blocked ? 'warning' : 'success',
            "Status item \"{$anggaran->detail_belanja}\" diperbarui menjadi {$statusLabel}."
        );
    }

    /**
     * 3A. Sisi Admin: Verifikasi & Pencairan Realisasi Anggaran (/realisasi)
     */
    public function realisasi(): View
    {
        $antreanPengajuan = PengajuanHonor::with(['tim', 'pegawai', 'details.anggaran', 'pembayaran'])
            ->orderByRaw("CASE WHEN is_pending = 0 AND status IN ('Menunggu Verifikasi','Disetujui') THEN 0 WHEN is_pending = 1 THEN 1 ELSE 2 END")
            ->orderBy('antrian')
            ->orderByDesc('id')
            ->get();

        $ringkasan = [
            'total_masuk' => $antreanPengajuan->sum('nominal'),
            'jumlah_masuk' => $antreanPengajuan->count(),
            'menunggu' => $antreanPengajuan->where('status', 'Menunggu Verifikasi')->where('is_pending', false)->count(),
            'disetujui' => $antreanPengajuan->where('status', 'Disetujui')->count(),
            'pending' => $antreanPengajuan->where('is_pending', true)->count(),
            'dicairkan' => $antreanPengajuan->whereIn('status', ['Dicairkan', 'Selesai'])->count(),
        ];

        return view('admin.realisasi.index', compact('antreanPengajuan', 'ringkasan'));
    }

    public function realisasiSetujui(PengajuanHonor $pengajuan): RedirectResponse
    {
        if ($pengajuan->tahap < 4) {
            $nextTahap = $pengajuan->tahap + 1;
            $pengajuan->update([
                'tahap' => $nextTahap,
                'status' => $nextTahap >= 4 ? 'Disetujui' : 'Menunggu Verifikasi',
                'is_pending' => false,
                'pemilik_aksi' => null,
            ]);
            $label = PengajuanHonor::TAHAP_LABELS[$nextTahap] ?? 'Tahap Berikutnya';

            return back()->with('success', "{$pengajuan->kode_pengajuan} naik ke Tahap {$nextTahap}/4 ({$label}).");
        }

        $pengajuan->update([
            'status' => 'Disetujui',
            'is_pending' => false,
            'pemilik_aksi' => null,
        ]);

        return back()->with('success', "{$pengajuan->kode_pengajuan} disetujui dan siap dicairkan Bendahara.");
    }

    public function realisasiRevisi(Request $request, PengajuanHonor $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_revisi' => ['required', 'string', 'max:500'],
        ]);

        $pengajuan->update([
            'status' => 'Revisi',
            'is_pending' => true,
            'pemilik_aksi' => 'tim',
            'catatan_revisi' => $validated['catatan_revisi'],
            'tgl_ditahan' => now(),
        ]);

        return back()->with('warning', "{$pengajuan->kode_pengajuan} dikeluarkan sementara dari antrian (Menunggu Perbaikan Tim).");
    }

    public function realisasiKembalikanAntrian(PengajuanHonor $pengajuan): RedirectResponse
    {
        $pengajuan->update([
            'status' => $pengajuan->tahap >= 4 ? 'Disetujui' : 'Menunggu Verifikasi',
            'is_pending' => false,
            'pemilik_aksi' => null,
            'revisi_ke' => $pengajuan->revisi_ke + 1,
            'tgl_ditahan' => null,
        ]);

        return back()->with('success', "{$pengajuan->kode_pengajuan} (-R{$pengajuan->revisi_ke}) dikembalikan ke antrian pada tahap {$pengajuan->tahap_label}.");
    }

    public function realisasiCairkan(Request $request, PengajuanHonor $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'metode' => ['required', 'string', 'max:80'],
            'no_referensi' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($pengajuan, $validated) {
            Pembayaran::updateOrCreate(
                ['pengajuan_id' => $pengajuan->id],
                [
                    'tgl_pembayaran' => now()->toDateString(),
                    'metode' => $validated['metode'],
                    'no_referensi' => $validated['no_referensi'],
                    'nominal_dicairkan' => $pengajuan->nominal,
                    'keterangan' => "Pencairan via {$validated['metode']} (Ref: {$validated['no_referensi']})",
                    'created_at' => now(),
                ]
            );

            foreach ($pengajuan->details as $detail) {
                if ($detail->anggaran) {
                    $detail->anggaran->increment('realisasi_anggaran', (float) $detail->subtotal);
                }
            }

            $pengajuan->update([
                'status' => 'Dicairkan',
                'tahap' => 4,
                'antrian' => null,
                'is_pending' => false,
                'pemilik_aksi' => null,
            ]);
        });

        return back()->with('success', "Dana {$pengajuan->kode_pengajuan} berhasil dicairkan! Status berpindah ke Menunggu SPJ.");
    }

    /**
     * 3B. Sisi Admin: Verifikasi SPJ (/spj)
     */
    public function spj(): View
    {
        $daftarSpj = PengajuanHonor::with(['tim', 'pegawai', 'pembayaran', 'spj'])
            ->whereIn('status', ['Dicairkan', 'Selesai'])
            ->orderByDesc('id')
            ->get();

        $ringkasan = [
            'total_dicairkan' => (float) $daftarSpj->sum('nominal'),
            'jumlah_kegiatan' => $daftarSpj->count(),
            'realisasi_riil' => (float) $daftarSpj->sum(fn ($p) => $p->spj?->realisasi_riil ?? 0),
            'sisa_kembalian' => (float) $daftarSpj->sum(fn ($p) => $p->spj?->sisa_kembalian ?? 0),
            'sudah_upload' => $daftarSpj->filter(fn ($p) => $p->spj !== null)->count(),
            'menunggu_verif' => $daftarSpj->filter(fn ($p) => $p->spj && $p->spj->status_spj !== 'Selesai')->count(),
            'belum_upload' => $daftarSpj->filter(fn ($p) => $p->spj === null)->count(),
        ];

        return view('admin.spj.index', compact('daftarSpj', 'ringkasan'));
    }

    public function spjVerifikasi(PengajuanHonor $pengajuan): RedirectResponse
    {
        if ($pengajuan->spj) {
            $pengajuan->spj->update([
                'status_spj' => 'Selesai',
                'verified_at' => now(),
            ]);
        }

        $pengajuan->update(['status' => 'Selesai']);

        return back()->with('success', "SPJ {$pengajuan->kode_pengajuan} telah diverifikasi dan dinyatakan Selesai!");
    }

    /**
     * 4A. Sisi Pegawai: Dashboard Tim (/pegawai/dashboard)
     */
    public function pegawaiDashboard(Request $request): View
    {
        $semuaTim = TimKerja::orderBy('id')->get();
        $activeTim = $semuaTim->firstWhere('id', $request->integer('tim_id'))
            ?? $semuaTim->firstWhere('kode_tim', 'NP')
            ?? $semuaTim->first();

        $anggaransTim = Anggaran::where('tim_id', $activeTim?->id)->get();
        $pengajuanTim = PengajuanHonor::with(['details', 'pembayaran', 'spj'])
            ->where('tim_id', $activeTim?->id)
            ->orderByDesc('id')
            ->get();

        $tagihanSpj = $pengajuanTim->filter(fn ($p) => $p->status === 'Dicairkan' && ! $p->spj);

        $tim = [
            'id' => $activeTim?->id,
            'nama_tim' => $activeTim?->nama_tim ?? 'Tim Kerja',
            'kode_tim' => $activeTim?->kode_tim ?? 'TIM',
            'pagu_aktif' => (float) $anggaransTim->where('is_blocked', false)->sum(fn ($a) => $a->sisa),
            'pagu_blokir' => (float) $anggaransTim->where('is_blocked', true)->sum('nominal_anggaran'),
            'pengajuan_aktif_count' => $pengajuanTim->whereNotIn('status', ['Selesai'])->count(),
            'pengajuan_aktif_nominal' => (float) $pengajuanTim->whereNotIn('status', ['Selesai'])->sum('nominal'),
            'tagihan_spj_count' => $tagihanSpj->count(),
        ];

        $steps = [
            ['label' => 'Draft', 'icon' => 'bi-file-earmark-text'],
            ['label' => 'Diajukan', 'icon' => 'bi-send'],
            ['label' => 'Disetujui Bendahara', 'icon' => 'bi-patch-check'],
            ['label' => 'Dana Dicairkan', 'icon' => 'bi-cash-stack'],
            ['label' => 'Menunggu SPJ', 'icon' => 'bi-cloud-upload'],
            ['label' => 'Selesai', 'icon' => 'bi-check-circle-fill'],
        ];

        $pengajuanMenungguSpj = $pengajuanTim->where('status', 'Dicairkan')->values();

        return view('pegawai.dashboard', compact('tim', 'semuaTim', 'pengajuanTim', 'tagihanSpj', 'steps', 'pengajuanMenungguSpj'));
    }

    public function pegawaiKirimPerbaikan(PengajuanHonor $pengajuan): RedirectResponse
    {
        $pengajuan->update([
            'pemilik_aksi' => 'admin',
            'catatan_revisi' => 'Perbaikan telah dikirim tim. Menunggu konfirmasi ulang Admin Keuangan.',
        ]);

        return back()->with('success', "Perbaikan {$pengajuan->kode_pengajuan} berhasil dikirim ke Admin Keuangan.");
    }

    /**
     * 4B. Sisi Pegawai: Form Pengajuan ala Keranjang E-Commerce (/pegawai/ajukan)
     * Tanpa kode MAK/akun teknis pada tampilan.
     */
    public function pegawaiAjukan(Request $request): View
    {
        $semuaTim = TimKerja::orderBy('id')->get();
        $activeTim = $semuaTim->firstWhere('id', $request->integer('tim_id'))
            ?? $semuaTim->firstWhere('kode_tim', 'NP')
            ?? $semuaTim->first();

        $daftarKebutuhan = Anggaran::where('tim_id', $activeTim?->id)
            ->orderBy('is_blocked')
            ->orderBy('id')
            ->get();

        $tim = [
            'id' => $activeTim?->id,
            'nama_tim' => $activeTim?->nama_tim ?? 'Tim Kerja',
            'kode_tim' => $activeTim?->kode_tim ?? 'TIM',
            'pagu_aktif' => (float) $daftarKebutuhan->where('is_blocked', false)->sum(fn ($a) => $a->sisa),
            'pagu_blokir' => (float) $daftarKebutuhan->where('is_blocked', true)->sum('nominal_anggaran'),
        ];

        $pengajuanMenungguSpj = PengajuanHonor::where('tim_id', $activeTim?->id)
            ->where('status', 'Dicairkan')
            ->orderByDesc('id')
            ->get();

        return view('pegawai.ajukan', compact('tim', 'semuaTim', 'daftarKebutuhan', 'pengajuanMenungguSpj'));
    }

    public function pegawaiStoreAjukan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tim_id' => ['required', 'integer', 'exists:tim_kerja,id'],
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'tgl_pelaksanaan' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'qty' => ['required', 'array'],
            'qty.*' => ['integer', 'min:0'],
        ]);

        $tim = TimKerja::findOrFail($validated['tim_id']);
        $selected = collect($validated['qty'])->filter(fn ($q) => (int) $q > 0);

        if ($selected->isEmpty()) {
            return back()->with('warning', 'Pilih minimal 1 item kebutuhan sebelum mengajukan.');
        }

        $pengajuan = DB::transaction(function () use ($validated, $tim, $selected) {
            $nextAntrian = ((int) PengajuanHonor::where('is_pending', false)
                ->whereIn('status', ['Menunggu Verifikasi', 'Disetujui'])
                ->max('antrian')) + 1;

            $ketuaNip = $tim->ketua_nip ?: 199809102021041001;
            $pengajuan = PengajuanHonor::create([
                'nip' => $ketuaNip,
                'tim_id' => $tim->id,
                'antrian' => $nextAntrian,
                'tahap' => 1,
                'nama_kegiatan' => $validated['nama_kegiatan'],
                'tgl_pelaksanaan' => $validated['tgl_pelaksanaan'],
                'nominal' => 0,
                'status' => 'Menunggu Verifikasi',
                'is_pending' => false,
                'revisi_ke' => 0,
                'catatan_revisi' => $validated['catatan'] ?? null,
            ]);

            $totalNominal = 0;
            $anggarans = Anggaran::whereIn('id', $selected->keys())->get()->keyBy('id');

            foreach ($selected as $angId => $qty) {
                $ang = $anggarans->get($angId);
                if (! $ang || $ang->is_blocked) {
                    continue;
                }
                $volUse = min((int) $qty, max(0, $ang->volume_tersedia));
                if ($volUse <= 0) {
                    continue;
                }
                $sub = $volUse * (float) $ang->harga_satuan;
                $totalNominal += $sub;

                DetailAnggaran::create([
                    'anggaran_id' => $ang->id,
                    'id_pengajuanhonor' => $pengajuan->id,
                    'volume_diajukan' => $volUse,
                    'harga_satuan' => (float) $ang->harga_satuan,
                    'subtotal' => $sub,
                ]);

                $ang->increment('terpakai', $sub);
            }

            $kode = $tim->kode_tim . '-' . str_pad((string) $pengajuan->id, 3, '0', STR_PAD_LEFT);
            $pengajuan->update([
                'kode_pengajuan' => $kode,
                'nominal' => $totalNominal,
            ]);

            return $pengajuan;
        });

        return redirect()
            ->route('pegawai.dashboard', ['tim_id' => $tim->id])
            ->with('success', "Pengajuan {$pengajuan->kode_pengajuan} berhasil dikirim dan mendapat Nomor Antrian #" . str_pad((string) $pengajuan->antrian, 2, '0', STR_PAD_LEFT) . '!');
    }

    public function pegawaiUploadSpj(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pengajuan_id' => ['required', 'integer', 'exists:pengajuan_honor,id'],
            'realisasi_riil' => ['required', 'numeric', 'min:0'],
        ]);

        $pengajuan = PengajuanHonor::findOrFail($validated['pengajuan_id']);
        $dicairkan = (float) $pengajuan->nominal;
        $realisasi = min($dicairkan, (float) $validated['realisasi_riil']);
        $sisa = max(0, $dicairkan - $realisasi);

        $saveName = function (string $field, string $default) use ($request): string {
            if ($request->hasFile($field)) {
                return $request->file($field)->getClientOriginalName();
            }

            return $default;
        };

        Spj::updateOrCreate(
            ['pengajuan_id' => $pengajuan->id],
            [
                'realisasi_riil' => $realisasi,
                'sisa_kembalian' => $sisa,
                'file_kuitansi' => $saveName('file_kuitansi', 'Kuitansi_' . $pengajuan->kode_pengajuan . '.pdf'),
                'file_daftar_hadir' => $saveName('file_daftar_hadir', 'Daftar_Hadir_' . $pengajuan->kode_pengajuan . '.pdf'),
                'file_foto' => $saveName('file_foto', 'Dokumentasi_' . $pengajuan->kode_pengajuan . '.jpg'),
                'file_bukti_transfer_sisa' => $sisa > 0 ? $saveName('file_bukti_transfer', 'Bukti_Transfer_Sisa_' . $pengajuan->kode_pengajuan . '.jpg') : null,
                'status_spj' => 'Menunggu Verifikasi',
            ]
        );

        return back()->with('success', "Bukti SPJ {$pengajuan->kode_pengajuan} berhasil diunggah! Menunggu verifikasi Bendahara.");
    }
}
