<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        \Illuminate\Support\Facades\View::composer('layouts.partials.*', function ($view) {
            $request = request();

            if (! $request->attributes->has('_imo_nav_context')) {
                $timId = $request->query('tim_id');

                $antreanCount = \App\Models\PengajuanHonor::whereIn('status', [
                    'Dalam Antrean',
                    'Disetujui Bendahara',
                ])->count();

                $notifikasi = \App\Models\PengajuanHonor::with('tim')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get()
                    ->map(function ($p) {
                        $timNama = $p->tim->nama_tim ?? 'Tim Kerja';
                        $nominalFmt = number_format((float) $p->nominal, 0, ',', '.');
                        $isSpj = in_array($p->status, ['Menunggu SPJ', 'Menunggu Verifikasi SPJ', 'Dicairkan'], true);

                        return [
                            'title' => $p->nama_kegiatan,
                            'subtitle' => $timNama . ' • Rp ' . $nominalFmt . ' (' . $p->status . ')',
                            'time' => $p->created_at ? $p->created_at->diffForHumans() : '-',
                            'route' => $isSpj ? route('spj.index') : route('realisasi.index'),
                            'icon' => $p->status === 'Revisi' ? 'bi-exclamation-triangle text-danger' : ($isSpj ? 'bi-file-earmark-check text-primary' : 'bi-cash-coin text-success'),
                        ];
                    })
                    ->all();

                $activeTim = $timId
                    ? \App\Models\TimKerja::find($timId)
                    : (\App\Models\TimKerja::where('kode_tim', 'NP')->first() ?? \App\Models\TimKerja::orderBy('id')->first());

                $tagihanSpjCount = 0;
                if ($activeTim) {
                    $tagihanSpjCount = \App\Models\PengajuanHonor::where('tim_id', $activeTim->id)
                        ->whereIn('status', ['Dicairkan', 'Menunggu SPJ'])
                        ->whereDoesntHave('spj')
                        ->count();
                }

                $request->attributes->set('_imo_nav_context', [
                    'navAntreanCount' => $antreanCount,
                    'navNotifikasi' => $notifikasi,
                    'pegawaiTagihanSpjCount' => $tagihanSpjCount,
                    'navTimAktifNama' => $activeTim->nama_tim ?? 'Tim Kerja BPS',
                    'navTimAktifKode' => $activeTim->kode_tim ?? '-',
                ]);
            }

            $view->with($request->attributes->get('_imo_nav_context'));
        });
    }
}
