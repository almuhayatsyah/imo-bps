<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyelaraskan skema database `imobps` yang sudah di-import dari `imo-bps.sql`
     * tanpa menghapus data master POK (`anggaran`) maupun `pegawai`.
     * Login belum diubah karena nantinya akan diintegrasikan dengan SSO BPS.
     */
    public function up(): void
    {
        // 1. Tabel Tim Kerja (PIC)
        if (! Schema::hasTable('tim_kerja')) {
            Schema::create('tim_kerja', function (Blueprint $table) {
                $table->id();
                $table->string('kode_tim', 20)->unique();
                $table->string('nama_tim', 100)->unique();
                $table->bigInteger('ketua_nip')->nullable();
                $table->timestamps();

                $table->foreign('ketua_nip')
                    ->references('nip')
                    ->on('pegawai')
                    ->nullOnDelete();
            });
        }

        // 2. Tambah kolom mapping tim, blokir (*), dan terpakai di `anggaran`
        Schema::table('anggaran', function (Blueprint $table) {
            if (! Schema::hasColumn('anggaran', 'tim_id')) {
                $table->foreignId('tim_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('tim_kerja')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('anggaran', 'is_blocked')) {
                $table->boolean('is_blocked')
                    ->default(false)
                    ->after('realisasi_anggaran');
            }
            if (! Schema::hasColumn('anggaran', 'terpakai')) {
                $table->decimal('terpakai', 15, 2)
                    ->default(0)
                    ->after('nominal_anggaran');
            }
        });

        // 3. Tambah kolom tim_id & kesiapan SSO di `pegawai` (tanpa mengubah password)
        Schema::table('pegawai', function (Blueprint $table) {
            if (! Schema::hasColumn('pegawai', 'tim_id')) {
                $table->foreignId('tim_id')
                    ->nullable()
                    ->after('id_jabatan')
                    ->constrained('tim_kerja')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('pegawai', 'email')) {
                $table->string('email', 120)->nullable()->after('username');
            }
            if (! Schema::hasColumn('pegawai', 'sso_id')) {
                $table->string('sso_id', 100)->nullable()->after('email');
            }
        });

        // 4. Lengkapi kolom antrian terstruktur, pending, dan revisi di `pengajuan_honor`
        Schema::table('pengajuan_honor', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuan_honor', 'kode_pengajuan')) {
                $table->string('kode_pengajuan', 30)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('pengajuan_honor', 'tim_id')) {
                $table->foreignId('tim_id')
                    ->nullable()
                    ->after('nip')
                    ->constrained('tim_kerja')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('pengajuan_honor', 'tahap')) {
                $table->unsignedTinyInteger('tahap')->default(1)->after('antrian');
            }
            if (! Schema::hasColumn('pengajuan_honor', 'is_pending')) {
                $table->boolean('is_pending')->default(false)->after('status');
            }
            if (! Schema::hasColumn('pengajuan_honor', 'pemilik_aksi')) {
                $table->string('pemilik_aksi', 20)->nullable()->after('is_pending'); // 'tim' | 'admin'
            }
            if (! Schema::hasColumn('pengajuan_honor', 'revisi_ke')) {
                $table->unsignedTinyInteger('revisi_ke')->default(0)->after('pemilik_aksi');
            }
            if (! Schema::hasColumn('pengajuan_honor', 'catatan_revisi')) {
                $table->text('catatan_revisi')->nullable()->after('revisi_ke');
            }
            if (! Schema::hasColumn('pengajuan_honor', 'status_id')) {
                $table->bigInteger('status_id')->nullable()->after('catatan_revisi');
                $table->foreign('status_id')
                    ->references('id_status')
                    ->on('status')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('pengajuan_honor', 'tgl_pelaksanaan')) {
                $table->date('tgl_pelaksanaan')->nullable()->after('nama_kegiatan');
            }
            if (! Schema::hasColumn('pengajuan_honor', 'tgl_ditahan')) {
                $table->dateTime('tgl_ditahan')->nullable()->after('tgl_pelaksanaan');
            }
            if (! Schema::hasColumn('pengajuan_honor', 'updated_at')) {
                $table->dateTime('updated_at')->nullable()->after('created_at');
            }
        });

        // 5. Lengkapi kolom volume & subtotal keranjang pada `detail_anggaran`
        Schema::table('detail_anggaran', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_anggaran', 'volume_diajukan')) {
                $table->integer('volume_diajukan')->default(1)->after('id_pengajuanhonor');
            }
            if (! Schema::hasColumn('detail_anggaran', 'harga_satuan')) {
                $table->decimal('harga_satuan', 15, 2)->default(0)->after('volume_diajukan');
            }
            if (! Schema::hasColumn('detail_anggaran', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->default(0)->after('harga_satuan');
            }
        });

        // 6. Lengkapi detail transfer pada `pembayaran`
        Schema::table('pembayaran', function (Blueprint $table) {
            if (! Schema::hasColumn('pembayaran', 'metode')) {
                $table->string('metode', 80)->nullable()->after('tgl_pembayaran');
            }
            if (! Schema::hasColumn('pembayaran', 'no_referensi')) {
                $table->string('no_referensi', 100)->nullable()->after('metode');
            }
            if (! Schema::hasColumn('pembayaran', 'nominal_dicairkan')) {
                $table->decimal('nominal_dicairkan', 15, 2)->default(0)->after('no_referensi');
            }
        });

        // 7. Tabel SPJ & pengembalian sisa dana
        if (! Schema::hasTable('spj')) {
            Schema::create('spj', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('pengajuan_id');
                $table->decimal('realisasi_riil', 15, 2)->default(0);
                $table->decimal('sisa_kembalian', 15, 2)->default(0);
                $table->string('file_kuitansi', 255)->nullable();
                $table->string('file_daftar_hadir', 255)->nullable();
                $table->string('file_foto', 255)->nullable();
                $table->string('file_bukti_transfer_sisa', 255)->nullable();
                $table->string('status_spj', 40)->default('Menunggu Verifikasi');
                $table->text('catatan')->nullable();
                $table->dateTime('verified_at')->nullable();
                $table->timestamps();

                $table->foreign('pengajuan_id')
                    ->references('id')
                    ->on('pengajuan_honor')
                    ->cascadeOnDelete();
            });
        }

        // 8. Isi data awal referensi tim kerja & status (hanya jika masih kosong)
        $this->seedInitialReferences();
    }

    public function down(): void
    {
        Schema::dropIfExists('spj');

        Schema::table('pembayaran', function (Blueprint $table) {
            foreach (['metode', 'no_referensi', 'nominal_dicairkan'] as $col) {
                if (Schema::hasColumn('pembayaran', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('detail_anggaran', function (Blueprint $table) {
            foreach (['volume_diajukan', 'harga_satuan', 'subtotal'] as $col) {
                if (Schema::hasColumn('detail_anggaran', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('pengajuan_honor', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuan_honor', 'tim_id')) {
                $table->dropConstrainedForeignId('tim_id');
            }
            if (Schema::hasColumn('pengajuan_honor', 'status_id')) {
                $table->dropForeign(['status_id']);
                $table->dropColumn('status_id');
            }
            foreach (['kode_pengajuan', 'tahap', 'is_pending', 'pemilik_aksi', 'revisi_ke', 'catatan_revisi', 'tgl_pelaksanaan', 'tgl_ditahan', 'updated_at'] as $col) {
                if (Schema::hasColumn('pengajuan_honor', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('pegawai', function (Blueprint $table) {
            if (Schema::hasColumn('pegawai', 'tim_id')) {
                $table->dropConstrainedForeignId('tim_id');
            }
            foreach (['email', 'sso_id'] as $col) {
                if (Schema::hasColumn('pegawai', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('anggaran', function (Blueprint $table) {
            if (Schema::hasColumn('anggaran', 'tim_id')) {
                $table->dropConstrainedForeignId('tim_id');
            }
            foreach (['is_blocked', 'terpakai'] as $col) {
                if (Schema::hasColumn('anggaran', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('tim_kerja');
    }

    private function seedInitialReferences(): void
    {
        $now = now();

        if (DB::table('tim_kerja')->count() === 0) {
            DB::table('tim_kerja')->insert([
                ['kode_tim' => 'NP',   'nama_tim' => 'Tim Neraca Produksi',    'ketua_nip' => 199809102021041001, 'created_at' => $now, 'updated_at' => $now],
                ['kode_tim' => 'SOS',  'nama_tim' => 'Tim Statistik Sosial',   'ketua_nip' => 199710082019121003, 'created_at' => $now, 'updated_at' => $now],
                ['kode_tim' => 'DIS',  'nama_tim' => 'Tim Statistik Distribusi','ketua_nip' => 199208092014121002, 'created_at' => $now, 'updated_at' => $now],
                ['kode_tim' => 'PRO',  'nama_tim' => 'Tim Statistik Produksi', 'ketua_nip' => 199806022021041001, 'created_at' => $now, 'updated_at' => $now],
                ['kode_tim' => 'IPDS', 'nama_tim' => 'Tim IPDS',               'ketua_nip' => 199807092022011001, 'created_at' => $now, 'updated_at' => $now],
                ['kode_tim' => 'UM',   'nama_tim' => 'Subbag Umum',            'ketua_nip' => 198805182008011001, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (DB::table('status')->count() === 0) {
            DB::table('status')->insert([
                ['keterangan' => 'Menunggu Verifikasi', 'catatan' => 'Berkas masuk ke antrian verifikasi'],
                ['keterangan' => 'Disetujui',           'catatan' => 'Disetujui PPK / PPSPM dan siap dicairkan'],
                ['keterangan' => 'Revisi / Pending',    'catatan' => 'Keluar sementara dari antrian menunggu perbaikan'],
                ['keterangan' => 'Dicairkan',           'catatan' => 'Dana telah ditransfer Bendahara, menunggu SPJ'],
                ['keterangan' => 'Selesai',             'catatan' => 'SPJ telah diverifikasi selesai'],
            ]);
        }

        $timMap = DB::table('tim_kerja')->pluck('id', 'kode_tim');

        // Mapping awal beberapa kode kegiatan ke Tim Kerja (menyisakan 2886 & 2896 untuk demo "Belum Di-mapping")
        $kegiatanToTim = [
            '2898' => $timMap['NP'] ?? null,
            '2899' => $timMap['NP'] ?? null,
            '2905' => $timMap['SOS'] ?? null,
            '2906' => $timMap['SOS'] ?? null,
            '2907' => $timMap['SOS'] ?? null,
            '2902' => $timMap['DIS'] ?? null,
            '2903' => $timMap['DIS'] ?? null,
            '2908' => $timMap['DIS'] ?? null,
            '2904' => $timMap['PRO'] ?? null,
            '8130' => $timMap['PRO'] ?? null,
            '8131' => $timMap['PRO'] ?? null,
            '2897' => $timMap['IPDS'] ?? null,
            '2900' => $timMap['IPDS'] ?? null,
            '2901' => $timMap['IPDS'] ?? null,
        ];

        foreach ($kegiatanToTim as $kodeKeg => $timId) {
            if ($timId) {
                DB::table('anggaran')
                    ->where('kode_kegiatan', $kodeKeg)
                    ->whereNull('tim_id')
                    ->update(['tim_id' => $timId]);
            }
        }

        // Tandai beberapa pos perjalanan dinas luar kota / paket konsultasi sebagai contoh terblokir (*) jika belum ada yg terblokir
        if (DB::table('anggaran')->where('is_blocked', true)->count() === 0) {
            DB::table('anggaran')
                ->where('kode_kegiatan', '2899')
                ->where('kode_belanja', '524111')
                ->limit(2)
                ->update(['is_blocked' => true]);
        }

        // Set tim default pada beberapa pegawai untuk portal tim
        if (isset($timMap['NP'])) {
            DB::table('pegawai')->where('nip', 199809102021041001)->update(['tim_id' => $timMap['NP']]);
        }
        if (isset($timMap['SOS'])) {
            DB::table('pegawai')->where('nip', 199710082019121003)->update(['tim_id' => $timMap['SOS']]);
        }
        if (isset($timMap['UM'])) {
            DB::table('pegawai')->where('nip', 198805182008011001)->update(['tim_id' => $timMap['UM']]);
        }
    }
};
