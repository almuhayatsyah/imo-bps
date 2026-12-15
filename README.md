# IMO — Integrated Management Organization (BPS Kabupaten Nagan Raya)

Sistem informasi digitalisasi pengelolaan anggaran **POK (Petunjuk Operasional Kegiatan)**, pengajuan dana kegiatan tim kerja, antrean verifikasi berjenjang, pencairan dana, hingga pelaporan **SPJ (Surat Pertanggungjawaban)** pada **BPS Kabupaten Nagan Raya**.

---

## 1. Tujuan & Konsep Utama

IMO dirancang untuk menyederhanakan proses administrasi anggaran antara **Tim Teknis (Pegawai)** dan **Tim Pengelola Keuangan (Admin)**:

- **Sembunyikan Kerumitan MAK dari Tim Teknis**: Pegawai tim teknis mengajukan kebutuhan kegiatan layaknya keranjang belanja (memilih item uraian belanja & volume) tanpa harus menghafal kode program, RO, komponen, atau akun belanja (MAK).
- **Kontrol Pagu & Blokir (`*`) Otomatis**: Item anggaran yang berstatus blokir (`is_blocked = true`) atau kuotanya habis otomatis terkunci di sisi pegawai dan hanya bisa dibuka oleh Admin Keuangan.
- **Antrean Terstruktur & Anti-Macet**: Setiap pengajuan masuk antrean berurutan untuk melewati 4 tahap verifikasi keuangan (`Cek Staf Keuangan` -> `Persetujuan PPK` -> `Penerbitan SPM (PPSPM)` -> `Pencairan Bendahara`). Berkas yang perlu perbaikan dikeluarkan sementara ke status `Revisi` (*pending*) agar antrean tim lain tetap berjalan, lalu kembali ke tahap asalnya (`-R1`, dst.) setelah diperbaiki.
- **Transparansi Publik**: Papan **Antrian Pengajuan Dana** dapat dipantau langsung dari Landing Page (`/`) tanpa perlu login.
- **Closed-Loop hingga SPJ**: Setelah dana dicairkan, sistem memantau kewajiban unggah SPJ, menghitung otomatis selisih dana cair vs realisasi riil (sisa kembalian), dan menutup kegiatan sebagai `Selesai` setelah diverifikasi Bendahara/Admin.

---

## 2. Tech Stack

- **Backend**: PHP `^8.2`, Laravel Framework `^12.0` (`composer.json`)
- **Database**: MySQL (`imobps`, menggunakan skema impor `imo-bps.sql` + migrasi penyelarasan Laravel)
- **Frontend**: Blade Templates, Bootstrap 5, Bootstrap Icons, ApexCharts, Flatpickr (`public/assets/libs/`)
- **Styling Kustom**: Skema hijau gelap BPS `#0B3B2D` (`public/assets/css/main.css`, `public/assets/css/imo-modules.css`)

---

## 3. Alur Kerja Sistem

```mermaid
flowchart LR
    A["1. Admin Mapping POK<br/>(/anggaran & /anggaran/mapping)"] --> B["2. Tim Pilih Item & Ajukan<br/>(/pegawai/ajukan)"]
    B --> C["3. Masuk Antrean Verifikasi<br/>(/realisasi: Tahap 1-4)"]
    C -->|Lengkap| D["4. Pencairan Dana<br/>(Tabel pembayaran)"]
    C -->|Kurang / Revisi| R["Pending Revisi Tim<br/>(/pegawai/dashboard)"]
    R -->|Kirim Perbaikan &<br/>Kembalikan Antrean| C
    D --> E["5. Tim Upload Bukti SPJ<br/>(Modal Upload SPJ)"]
    E --> F["6. Verifikasi SPJ & Selesai<br/>(/spj)"]
```

### Peran & Fitur Utama

#### A. Publik (`/`, `/login`)
- **Landing Page (`/`)**: Menampilkan profil tim keuangan, tim pengembang MagangHub, ringkasan pagu POK dari tabel `anggaran`, serta papan **Antrian Pengajuan Dana** (*Antrian Aktif*, *Pending / Revisi*, dan *Dicairkan / Selesai*) dari `pengajuan_honor`.
- **Login Portal (`/login`)**: Portal demo cepat (*Masuk sebagai Admin Keuangan* ke `/dashboard` dan *Masuk sebagai Pegawai Tim* ke `/pegawai/dashboard`). *Integrasi autentikasi resmi menggunakan SSO BPS dijadwalkan pada tahap berikutnya.*

#### B. Sisi Admin Keuangan
1. **Dashboard Keuangan (`/dashboard`)**: Ringkasan total pagu, pagu aktif siap cair, pagu blokir (`*`), realisasi berjalan, grafik tren bulanan *Pengajuan vs Dicairkan*, komposisi status pengajuan (`Selesai`, `Proses`, `Revisi`), dan tabel pengajuan terbaru.
2. **Master Data Anggaran (`/anggaran`)**: Tabel seluruh item POK dengan filter kegiatan, Tim PIC, status aktif/blokir, pencarian cepat, modal simulasi Import POK, toggle blokir `(*)`, serta mapping satuan/massal.
3. **Mapping Tim PIC Berbasis Grup (`/anggaran/mapping`)**: Pemetaan item POK yang dikelompokkan per `Kegiatan` dan `RO` (`kode_RO`) agar admin dapat menetapkan satu Kegiatan atau satu RO penuh ke Tim Kerja PIC dalam sekali klik, atau membuka rincian item untuk pengecualian.
4. **Verifikasi & Pencairan (`/realisasi`)**: Daftar antrean prioritas, modal detail kode MAK, aksi naik tahap 1–4 (`realisasiSetujui`), tahan ke revisi (`realisasiRevisi`), kembalikan ke antrean (`realisasiKembalikanAntrian`), dan catat pencairan dana ke `pembayaran` (`realisasiCairkan`).
5. **Verifikasi SPJ (`/spj`)**: Perbandingan nominal pencairan vs realisasi riil dan sisa kembalian, preview lampiran bukti, serta verifikasi akhir menjadi `Selesai` (`spjVerifikasi`).

#### C. Sisi Pegawai / Tim Teknis
1. **Dashboard Tim (`/pegawai/dashboard`)**: Switcher tim (`?tim_id=`, sementara sebelum SSO aktif), ringkasan saldo pagu aktif dan terblokir tim, pengingat merah SPJ yang belum diunggah, stepper horizontal 6 langkah (`Draft` -> `Diajukan` -> `Disetujui Bendahara` -> `Dana Dicairkan` -> `Menunggu SPJ` -> `Selesai`), serta tabel riwayat pengajuan tim beserta tombol kirim perbaikan revisi.
2. **Ajukan Dana ala Keranjang (`/pegawai/ajukan`)**: Daftar kebutuhan tim tanpa menampilkan kode teknis MAK/akun, kontrol volume `+`/`-`, item terblokir/habis otomatis terkunci, dan kalkulasi subtotal/total keranjang secara live.
3. **Upload Bukti SPJ (`POST /pegawai/spj`)**: Pengisian realisasi riil (otomatis menghitung sisa pengembalian) serta input dokumen kuitansi, daftar hadir, foto kegiatan, dan bukti transfer sisa.

---

## 4. Struktur File Utama

| Bagian | Path | Keterangan |
| --- | --- | --- |
| **Routes** | `routes/web.php` | Definisi seluruh route publik, admin, dan portal pegawai |
| **Controller** | `app/Http/Controllers/ImoPrototypeController.php` | Seluruh logika landing, dashboard, POK, mapping, realisasi, SPJ, dan portal pegawai |
| **Service Provider** | `app/Providers/AppServiceProvider.php` | `Paginator::useBootstrapFive()` dan `View::composer` untuk badge & notifikasi layout |
| **Models** | `app/Models/` | `Anggaran`, `DetailAnggaran`, `Jabatan`, `Pegawai`, `Pembayaran`, `PengajuanHonor`, `Role`, `Spj`, `Status`, `TimKerja`, `User` |
| **Migration** | `database/migrations/2026_12_14_000001_align_imobps_schema_to_system.php` | Penyelarasan skema `imo-bps.sql` tanpa menghapus data master |
| **Views Publik & Auth** | `resources/views/landing.blade.php`, `resources/views/auth/login.blade.php` | Halaman depan & login portal demo |
| **Views Admin** | `resources/views/dashboard.blade.php`, `resources/views/admin/anggaran/{index,mapping}.blade.php`, `resources/views/admin/realisasi/index.blade.php`, `resources/views/admin/spj/index.blade.php` | Seluruh tampilan panel Admin Keuangan |
| **Views Pegawai** | `resources/views/pegawai/{dashboard,ajukan}.blade.php`, `resources/views/pegawai/partials/modal-upload-spj.blade.php` | Seluruh tampilan portal Tim Teknis |
| **Layouts & Partials** | `resources/views/layouts/{app,pegawai,auth}.blade.php`, `resources/views/layouts/partials/` | Template sidebar, navbar, footer, favicon |
| **Assets JS** | `public/assets/js/dashboard.js` | Inisialisasi grafik ApexCharts dari `window.imoDashboardChart` & kontrol UI |

---

## 5. Struktur Database (`imobps`)

Database memakai basis skema dari `imo-bps.sql` yang diselaraskan oleh migrasi `2026_12_14_000001_align_imobps_schema_to_system.php`:

- **`anggaran`** (`592` baris POK TA 2026): menyimpan kode program, kegiatan, KRO, RO, komponen, subkomponen, akun belanja, detail belanja, volume, satuan, harga satuan, `nominal_anggaran`, `terpakai`, `realisasi_anggaran`, `is_blocked`, serta relasi `tim_id` ke `tim_kerja`.
- **`tim_kerja`** (`6` tim): `NP` (*Tim Neraca Produksi*), `SOS` (*Tim Statistik Sosial*), `DIS` (*Tim Statistik Distribusi*), `PRO` (*Tim Statistik Produksi*), `IPDS` (*Tim IPDS*), dan `UM` (*Subbag Umum*), terhubung dengan `ketua_nip` ke `pegawai`.
- **`pegawai`** (`25` pegawai): menggunakan primary key `nip` (`incrementing = false`), terhubung ke `role` (`id_role`), `jabatan` (`id_jabatan`), `tim_kerja` (`tim_id`), serta kolom `email` dan `sso_id` untuk kesiapan SSO BPS.
- **`jabatan`** (`18` jabatan) & **`role`** (`3` role): data referensi jabatan struktural/fungsional/pengelola keuangan (`id_jabatan` `12`–`17` untuk pejabat pengelola keuangan).
- **`status`** (`5` referensi): *Menunggu Verifikasi*, *Disetujui*, *Revisi / Pending*, *Dicairkan*, *Selesai*.
- **`pengajuan_honor`**: header pengajuan kegiatan (`kode_pengajuan`, `nip`, `tim_id`, `antrian`, `tahap`, `nama_kegiatan`, `tgl_pelaksanaan`, `tgl_ditahan`, `nominal`, `status`, `is_pending`, `pemilik_aksi`, `revisi_ke`, `catatan_revisi`, `status_id`).
- **`detail_anggaran`**: rincian item POK yang diajukan (`anggaran_id`, `id_pengajuanhonor`, `volume_diajukan`, `harga_satuan`, `subtotal`).
- **`pembayaran`**: catatan pencairan oleh Bendahara (`pengajuan_id`, `tgl_pembayaran`, `metode`, `no_referensi`, `nominal_dicairkan`, `keterangan`).
- **`spj`**: data pertanggungjawaban kegiatan (`pengajuan_id`, `realisasi_riil`, `sisa_kembalian`, `file_kuitansi`, `file_daftar_hadir`, `file_foto`, `file_bukti_transfer_sisa`, `status_spj`, `catatan`, `verified_at`).

---

## 6. Daftar Route (`routes/web.php`)

| Method | URI | Name | Controller Method |
| --- | --- | --- | --- |
| `GET` | `/` | `home` | `landing` |
| `GET` | `/login` | `login` | `login` |
| `GET` | `/dashboard` | `dashboard` | `dashboard` |
| `GET` | `/anggaran` | `anggaran.index` | `anggaran` |
| `GET` | `/anggaran/mapping` | `anggaran.mapping.index` | `anggaranMappingPage` |
| `POST` | `/anggaran/mapping` | `anggaran.mapping` | `anggaranMapping` |
| `POST` | `/anggaran/mapping/group` | `anggaran.mapping.group` | `anggaranMappingGroup` |
| `PATCH` | `/anggaran/{anggaran}/toggle-blokir` | `anggaran.toggle-blokir` | `anggaranToggleBlokir` |
| `GET` | `/realisasi` | `realisasi.index` | `realisasi` |
| `POST` | `/realisasi/{pengajuan}/setujui` | `realisasi.setujui` | `realisasiSetujui` |
| `POST` | `/realisasi/{pengajuan}/revisi` | `realisasi.revisi` | `realisasiRevisi` |
| `POST` | `/realisasi/{pengajuan}/kembalikan-antrian` | `realisasi.kembalikan` | `realisasiKembalikanAntrian` |
| `POST` | `/realisasi/{pengajuan}/cairkan` | `realisasi.cairkan` | `realisasiCairkan` |
| `GET` | `/spj` | `spj.index` | `spj` |
| `POST` | `/spj/{pengajuan}/verifikasi` | `spj.verifikasi` | `spjVerifikasi` |
| `GET` | `/pegawai/dashboard` | `pegawai.dashboard` | `pegawaiDashboard` |
| `GET` | `/pegawai/ajukan` | `pegawai.ajukan` | `pegawaiAjukan` |
| `POST` | `/pegawai/ajukan` | `pegawai.ajukan.store` | `pegawaiStoreAjukan` |
| `POST` | `/pegawai/pengajuan/{pengajuan}/perbaiki` | `pegawai.pengajuan.perbaiki` | `pegawaiKirimPerbaikan` |
| `POST` | `/pegawai/spj` | `pegawai.spj.store` | `pegawaiUploadSpj` |

---

## 7. Instalasi & Menjalankan di Lokal (Laragon / Apache + MySQL)

1. **Siapkan Database**:
   - Buat database MySQL bernama `imobps`.
   - Impor file `imo-bps.sql` ke database `imobps`.
2. **Konfigurasi Environment**:
   - Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan `DB_DATABASE=imobps`, `DB_USERNAME`, dan `DB_PASSWORD`.
3. **Instal Dependensi & Jalankan Migrasi**:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   ```
   > **Penting:** Jangan jalankan `php artisan migrate:fresh` pada database produksi/impor karena akan menghapus data master POK (`anggaran`) dan `pegawai` dari `imo-bps.sql`.
4. **Jalankan Aplikasi**:
   - Melalui Laragon virtual host (`http://imo-bps.test`) atau:
   ```bash
   php artisan serve
   ```

---

## 8. Catatan Status Saat Ini & Pekerjaan Lanjutan (Roadmap)

Hal-hal yang sudah berjalan vs yang disiapkan untuk tahap *production*:

- **Sudah siap untuk demo & uji coba alur**: seluruh view utama, grafik dashboard, papan antrean landing page, mapping POK, pengajuan keranjang, verifikasi 4 tahap, pencairan, dan verifikasi SPJ sudah tersambung penuh ke MySQL `imobps`.
- **Integrasi Login SSO BPS (Prioritas Production)**: mengganti portal demo `/login` dengan autentikasi SSO BPS (memanfaatkan kolom `pegawai.sso_id` dan `pegawai.email`), menambahkan middleware `auth` & pengecekan `id_role` / `id_jabatan`, serta mengambil identitas NIP/tim langsung dari sesi login.
- **Penyimpanan File Fisik SPJ**: memperbarui `pegawaiUploadSpj` agar menyimpan file fisik ke `storage/app/public` (`Storage`) dan menautkannya pada modal preview di `/spj`.
- **Import POK Excel/CSV**: menghubungkan form `#modalImportPok` pada `/anggaran` ke parser CSV/Excel backend untuk pembaruan data DIPA/POK revisi.
- **Sinkronisasi Badge Antrean**: menyelaraskan kondisi status badge `$antreanCount` di `AppServiceProvider.php` agar sesuai dengan nilai status `Menunggu Verifikasi` dan `Disetujui`.
