# UML — SIM Kebersihan Puskesmas Kecamatan Cempaka Putih

**Sistem:** Sistem Informasi Monitoring dan Penilaian Kinerja Cleaning Service  
**Versi:** 2.2 | **Tanggal:** Oktober 2026  
**Tech Stack:** Laravel 10, MySQL, PHP 8.1+  
**Catatan:** ERD dan LRS lengkap tersedia terpisah di file `erd-lrs.md`

---

## Daftar Isi

1. [Use Case Diagram](#1-use-case-diagram)
2. [Activity Diagram](#2-activity-diagram)
3. [Sequence Diagram](#3-sequence-diagram)
4. [Class Diagram](#4-class-diagram)

---

## 1. Use Case Diagram

### 1.1 Use Case Keseluruhan Sistem

```mermaid
graph TD

    %% Aktor
    Publik(["👤 PJ Lantai / Publik"])
    CS(["👷 Cleaning Service"])
    SPV(["👔 Supervisor / PJ Lantai"])
    GDG(["🏭 Petugas Gudang"])
    ADM(["⚙️ Admin"])

    %% Use Case Umum
    UC_Login["Login"]
    UC_Logout["Logout"]
    UC_GantiPass["Ganti Password"]

    %% Use Case Publik
    UC_IsiPenilaian["Mengisi Formulir\nPenilaian PJ Lantai"]

    %% Dasbor per peran
    UC_DasborCS["Lihat Dasbor CS"]
    UC_DasborSPV["Lihat Dasbor Supervisor"]
    UC_DasborGDG["Lihat Dasbor Gudang"]
    UC_DasborADM["Lihat Dasbor Admin"]

    %% Tugas Mingguan
    UC_TugasBuat["Buat Tugas Mingguan\n+ Foto Watermark GPS"]
    UC_TugasLihat["Lihat Daftar Tugas Mingguan"]
    UC_TugasVerif["Verifikasi Tugas Mingguan"]
    UC_TugasCetak["Cetak / Export Laporan\nTugas Mingguan"]

    %% Operan Shift
    UC_OperanKirim["Kirim Operan Shift"]
    UC_OperanTerima["Konfirmasi Terima Operan"]
    UC_OperanEskalasi["Eskalasi Tugas ke\nShift Berikutnya"]
    UC_OperanMonitor["Monitor Operan Shift\nRead-only"]
    UC_OperanCetak["Cetak / Export Laporan\nOperan Shift"]

    %% Permintaan Barang
    UC_KatalogBarang["Lihat Katalog Barang"]
    UC_KeranjangBarang["Kelola Keranjang Barang"]
    UC_PilihArea["Pilih Area Bertugas"]
    UC_KirimPermintaan["Kirim Permintaan Barang"]
    UC_ValidasiSPV["Validasi Permintaan\nBarang Tahap 1"]
    UC_ValidasiGDG["Validasi Permintaan\nBarang Tahap 2"]
    UC_RekapPemakaian["Rekapan Pemakaian\nBarang Bulanan"]

    %% Bank Sampah
    UC_SetoranBuat["Setor Sampah"]
    UC_SetoranValidasi["Rekap & Validasi\nSetoran Sampah"]
    UC_SetoranCetak["Cetak / Export Laporan\nBank Sampah"]

    %% Laporan
    UC_Laporan["Lihat Laporan Terpadu\nPDF / Excel"]
    UC_PenilaianLihat["Lihat & Cetak Lembar\nPenilaian PJ Lantai"]
    UC_StokLihat["Lihat Laporan Stok Barang"]

    %% Stok Gudang
    UC_StokMasuk["Catat Stok Masuk / Restok"]
    UC_StokKeluar["Lihat Laporan Barang Keluar"]
    UC_Penyesuaian["Penyesuaian Stok\nOpname Fisik"]
    UC_KelolaMasterBarang["Kelola Master Barang\nInventori"]

    %% Admin Eksklusif
    UC_KelolaPengguna["Kelola Pengguna"]
    UC_KelolaArea["Kelola Area / Lantai"]
    UC_KelolaJenis["Kelola Jenis Pekerjaan"]

    %% Publik tanpa login
    Publik --> UC_IsiPenilaian

    %% include Login - semua pengguna butuh login
    CS  -->|«include»| UC_Login
    SPV -->|«include»| UC_Login
    GDG -->|«include»| UC_Login
    ADM -->|«include»| UC_Login

    %% Semua pengguna login
    CS  --> UC_Logout
    SPV --> UC_Logout
    GDG --> UC_Logout
    ADM --> UC_Logout
    CS  --> UC_GantiPass
    SPV --> UC_GantiPass
    GDG --> UC_GantiPass
    ADM --> UC_GantiPass

    %% Dasbor
    CS  --> UC_DasborCS
    SPV --> UC_DasborSPV
    GDG --> UC_DasborGDG
    ADM --> UC_DasborADM

    %% Tugas Mingguan
    CS  --> UC_TugasBuat
    CS  --> UC_TugasLihat
    SPV --> UC_TugasLihat
    ADM --> UC_TugasLihat
    SPV --> UC_TugasVerif
    ADM --> UC_TugasVerif
    SPV --> UC_TugasCetak
    ADM --> UC_TugasCetak

    %% Operan Shift
    CS  --> UC_OperanKirim
    CS  --> UC_OperanTerima
    ADM --> UC_OperanKirim
    ADM --> UC_OperanTerima
    UC_OperanTerima -->|«extend»| UC_OperanEskalasi
    SPV --> UC_OperanMonitor
    ADM --> UC_OperanMonitor
    SPV --> UC_OperanCetak
    ADM --> UC_OperanCetak

    %% Permintaan Barang
    CS  --> UC_KatalogBarang
    CS  --> UC_KeranjangBarang
    CS  --> UC_KirimPermintaan
    UC_KirimPermintaan -->|«include»| UC_PilihArea
    SPV --> UC_ValidasiSPV
    ADM --> UC_ValidasiSPV
    GDG --> UC_ValidasiGDG
    ADM --> UC_ValidasiGDG
    GDG --> UC_RekapPemakaian
    ADM --> UC_RekapPemakaian

    %% Bank Sampah
    CS  --> UC_SetoranBuat
    SPV --> UC_SetoranValidasi
    ADM --> UC_SetoranValidasi
    SPV --> UC_SetoranCetak
    ADM --> UC_SetoranCetak

    %% Laporan - supervisor, pj_lantai, admin
    SPV --> UC_Laporan
    ADM --> UC_Laporan
    SPV --> UC_PenilaianLihat
    ADM --> UC_PenilaianLihat
    SPV --> UC_StokLihat
    GDG --> UC_StokLihat
    ADM --> UC_StokLihat

    %% Stok Gudang - gudang + admin
    GDG --> UC_StokMasuk
    ADM --> UC_StokMasuk
    GDG --> UC_StokKeluar
    ADM --> UC_StokKeluar
    GDG --> UC_Penyesuaian
    ADM --> UC_Penyesuaian
    GDG --> UC_KelolaMasterBarang
    ADM --> UC_KelolaMasterBarang

    %% Admin eksklusif
    ADM --> UC_KelolaPengguna
    ADM --> UC_KelolaArea
    ADM --> UC_KelolaJenis
```

---

### 1.2 Penjelasan Relasi

| Relasi | Contoh | Alasan |
|---|---|---|
| **«include»** | Semua aktor → Login | Login **selalu wajib** sebelum UC apapun bisa dijalankan (prasyarat) |
| **«include»** | Kirim Permintaan → Pilih Area | Pilih area **wajib diisi** sebagai bagian dari alur kirim permintaan |
| **«extend»** | Terima Operan → Eskalasi | Eskalasi hanya dilakukan **jika tugas tidak bisa diselesaikan** (opsional/kondisional) |
| **Koneksi langsung** | Beberapa aktor → 1 UC yang sama | UC yang dapat dilakukan lebih dari satu aktor cukup dibuat 1, aktor tinggal tarik garis ke UC yang sama |

---

### 1.3 Matriks Akses Per Aktor (dari routes aktual)

| Use Case | CS | Supervisor | Gudang | Admin |
|---|:---:|:---:|:---:|:---:|
| Login / Logout / Ganti Password | ✓ | ✓ | ✓ | ✓ |
| Dasbor | Dasbor CS | Dasbor SPV | Dasbor Gudang | Dasbor Admin |
| Buat Tugas Mingguan | ✓ | — | — | ✓ |
| Lihat Tugas Mingguan | ✓ milik sendiri | ✓ semua | — | ✓ semua |
| Verifikasi Tugas Mingguan | — | ✓ | — | ✓ |
| Cetak Laporan Tugas Mingguan | — | ✓ | — | ✓ |
| Kirim / Terima Operan Shift | ✓ | — | — | ✓ |
| Eskalasi Operan *(extend)* | ✓ | — | — | ✓ |
| Monitor Operan (read-only) | — | ✓ | — | ✓ |
| Cetak Laporan Operan | — | ✓ | — | ✓ |
| Katalog & Keranjang Barang | ✓ | — | — | — |
| Kirim Permintaan Barang | ✓ | — | — | — |
| Validasi Permintaan Tahap 1 | — | ✓ | — | ✓ |
| Validasi Permintaan Tahap 2 | — | — | ✓ | ✓ |
| Rekapan Pemakaian Barang | — | — | ✓ | ✓ |
| Setor Sampah | ✓ | — | — | — |
| Rekap & Validasi Setoran Sampah | — | ✓ | — | ✓ |
| Cetak Laporan Sampah | — | ✓ | — | ✓ |
| Lihat Laporan Terpadu (PDF/Excel) | — | ✓ | — | ✓ |
| Lihat & Cetak Penilaian PJ Lantai | — | ✓ | — | ✓ |
| Formulir Penilaian PJ *(publik)* | Publik | Publik | — | — |
| Lihat Laporan Stok Barang | — | ✓ | ✓ | ✓ |
| Catat Stok Masuk / Restok | — | — | ✓ | ✓ |
| Laporan Barang Keluar | — | — | ✓ | ✓ |
| Penyesuaian Stok Opname | — | — | ✓ | ✓ |
| Kelola Master Barang Inventori | — | — | ✓ | ✓ |
| Kelola Pengguna | — | — | — | ✓ |
| Kelola Area / Lantai | — | — | — | ✓ |
| Kelola Jenis Pekerjaan | — | — | — | ✓ |

---

## 2. Activity Diagram

> **Keterangan Notasi:**
> - `([Mulai]) / ([Selesai])` = Start / End node
> - `[Aksi]` = Action node
> - `{Kondisi?}` = Decision node
> - `Swimlane` = Aktor yang bertanggung jawab pada langkah tersebut

---

### AD-01 — Login

**Aktor:** Semua Pengguna (CS, Supervisor, Gudang, Admin)

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka halaman login]
    B --> C[Masukkan NIK dan Password]
    C --> D[Klik tombol Login]
    D --> E{NIK & Password\nvalid?}
    E -->|Tidak| F[Tampilkan pesan\nkredensial tidak valid]
    F --> C
    E -->|Ya| G{Periksa peran\npengguna}
    G -->|cs| H[Redirect ke Dasbor CS]
    G -->|supervisor / pj_lantai| I[Redirect ke Dasbor Supervisor]
    G -->|gudang| J[Redirect ke Dasbor Gudang]
    G -->|admin| K[Redirect ke Dasbor Admin]
    H --> L([Selesai])
    I --> L
    J --> L
    K --> L
```

---

### AD-02 — Logout

**Aktor:** Semua Pengguna

```mermaid
flowchart TD
    A([Mulai]) --> B[Klik tombol Keluar]
    B --> C[Modal konfirmasi muncul]
    C --> D{Yakin\nkeluar?}
    D -->|Batal| E[Tutup modal — tetap di halaman]
    D -->|Ya, Keluar| F[POST /logout]
    F --> G[Sesi dihapus dari server]
    G --> H[Redirect ke halaman Login]
    H --> I([Selesai])
```

---

### AD-03 — Ganti Password

**Aktor:** Semua Pengguna

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Ganti Password]
    B --> C[Isi form: password lama,\npassword baru, konfirmasi]
    C --> D[Klik Simpan]
    D --> E{Password lama\ncocok?}
    E -->|Tidak| F[Tampilkan pesan\npassword lama salah]
    F --> C
    E -->|Ya| G{Password baru &\nkonfirmasi sama?}
    G -->|Tidak| H[Tampilkan pesan\nkonfirmasi tidak cocok]
    H --> C
    G -->|Ya| I[Hash password baru\nSimpan ke database]
    I --> J[Tampilkan flash sukses]
    J --> K([Selesai])
```

---

### AD-04 — Lihat Dasbor

**Aktor:** CS, Supervisor, Gudang, Admin *(tampilan berbeda per peran)*

```mermaid
flowchart TD
    A([Mulai]) --> B[Pengguna berhasil login]
    B --> C{Peran\npengguna?}
    C -->|cs| D[Render Dasbor CS\nTugas mingguan, notifikasi operan,\nmenu 4 tombol besar]
    C -->|supervisor / pj_lantai| E[Render Dasbor Supervisor\nKPI area bersih, ceklis hari ini,\nsetoran sampah, aksi cepat]
    C -->|gudang| F[Render Dasbor Gudang\nStok menipis, permintaan pending,\nTotal mutasi]
    C -->|admin| G[Render Dasbor Admin\n6 KPI, grafik tren, feed aktivitas]
    D --> H[Tampilkan dasbor sesuai peran]
    E --> H
    F --> H
    G --> H
    H --> I([Selesai])
```

---

### AD-05 — Kelola Data Pengguna (Admin)

**Aktor:** Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin buka menu Kelola Pengguna]
    B --> C[Lihat daftar semua pengguna]
    C --> D{Pilih aksi?}

    D -->|Tambah| E[Klik Tambah Pengguna]
    E --> F[Isi form: NIK, nama,\npassword, peran]
    F --> G{Validasi\ndata?}
    G -->|Tidak valid| H[Tampilkan error validasi]
    H --> F
    G -->|Valid| I[Simpan ke tabel users]
    I --> J[Flash sukses pengguna dibuat]

    D -->|Edit| K[Klik Ubah pada pengguna]
    K --> L[Tampilkan form pre-filled]
    L --> M[Ubah data yang perlu]
    M --> N{Validasi\ndata?}
    N -->|Tidak valid| O[Tampilkan error validasi]
    O --> M
    N -->|Valid| P[Update record di database]
    P --> Q[Flash sukses data diperbarui]

    D -->|Hapus| R[Klik Hapus pada pengguna]
    R --> S{Konfirmasi\nhapus?}
    S -->|Batal| C
    S -->|Ya| T[Delete record dari database]
    T --> U[Flash sukses pengguna dihapus]

    J --> C
    Q --> C
    U --> C
    C --> V([Selesai])
```

---

### AD-06 — Kelola Data Area / Lantai (Admin)

**Aktor:** Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin buka menu Kelola Area]
    B --> C[Lihat daftar area / lantai]
    C --> D{Pilih aksi?}

    D -->|Tambah| E[Isi nama lantai / area]
    E --> F{Nama sudah\nterisi?}
    F -->|Tidak| G[Tampilkan error]
    G --> E
    F -->|Ya| H[Simpan ke tabel area]
    H --> I[Flash sukses]

    D -->|Edit| J[Klik Ubah pada area]
    J --> K[Ubah nama lantai]
    K --> L[Update ke database]
    L --> M[Flash sukses]

    D -->|Hapus| N[Klik Hapus pada area]
    N --> O{Konfirmasi\nhapus?}
    O -->|Batal| C
    O -->|Ya| P[Hapus dari database]
    P --> Q[Flash sukses]

    I --> C
    M --> C
    Q --> C
    C --> R([Selesai])
```

---

### AD-07 — Kelola Jenis Pekerjaan (Admin)

**Aktor:** Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin buka Kelola Jenis Pekerjaan]
    B --> C[Lihat daftar jenis pekerjaan]
    C --> D{Pilih aksi?}

    D -->|Tambah| E[Isi nama pekerjaan, deskripsi, urutan]
    E --> F[Simpan ke database]
    F --> G[Flash sukses]

    D -->|Edit| H[Ubah data jenis pekerjaan]
    H --> I[Update ke database]
    I --> J[Flash sukses]

    D -->|Toggle Status| K{Status\nsaat ini?}
    K -->|Aktif| L[Nonaktifkan is_aktif = 0]
    K -->|Nonaktif| M[Aktifkan is_aktif = 1]
    L --> N[Update database]
    M --> N
    N --> O[Flash sukses]

    D -->|Hapus| P{Konfirmasi\nhapus?}
    P -->|Batal| C
    P -->|Ya| Q[Hapus dari database]
    Q --> R[Flash sukses]

    G --> C
    J --> C
    O --> C
    R --> C
    C --> S([Selesai])
```

---

### AD-08 — Buat Tugas Mingguan + Upload Foto (CS / Admin)

**Aktor:** CS, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka form Buat Tugas Mingguan]
    B --> C[Isi tanggal, waktu, rincian kegiatan]
    C --> D[Kamera aktif — Live Preview]
    D --> E{GPS\ntersedia?}
    E -->|Ya| F[Tampilkan koordinat GPS di overlay]
    E -->|Tidak| G[Overlay tanpa GPS]
    F --> H[Tap tombol Shutter]
    G --> H
    H --> I[Watermark di-burn ke canvas\nNama Sistem + Tanggal + Waktu + GPS]
    I --> J{Maks 5 foto\ntercapai?}
    J -->|Belum| K[Ambil foto lagi?]
    K -->|Ya| D
    K -->|Tidak| L[Simpan & Lanjut]
    J -->|Sudah| L
    L --> M[POST ke server\nKompresiFoto max 1280px JPEG 80%]
    M --> N[status = PROSES\nData tersimpan di tugas_mingguan]
    N --> O[Redirect ke form Foto AFTER]
    O --> P[Ambil foto AFTER + Watermark AFTER]
    P --> Q[Submit foto after\nstatus = SELESAI]
    Q --> R([Selesai])
```

---

### AD-09 — Verifikasi Tugas Mingguan (Supervisor / Admin)

**Aktor:** Supervisor, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Tugas Mingguan]
    B --> C[Lihat daftar semua tugas\nfilter: petugas, status]
    C --> D[Pilih tugas dengan status SELESAI]
    D --> E[Lihat detail: rincian, foto before & after]
    E --> F{Keputusan\nverifikasi?}
    F -->|Setujui| G[Pilih status = DISETUJUI]
    F -->|Kembalikan| H[Pilih status = PROSES]
    H --> I[Isi catatan supervisor\ntentang perbaikan yang dibutuhkan]
    I --> J[Simpan → status kembali PROSES\nCS mendapat catatan]
    G --> K[Simpan → status = DISETUJUI\ncatat diverifikasi_oleh + diverifikasi_pada]
    J --> C
    K --> C
    C --> L([Selesai])
```

---

### AD-10 — Lihat & Cetak Laporan Tugas Mingguan (Supervisor / Admin)

**Aktor:** Supervisor, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Tugas Mingguan\nPortal Admin/Supervisor]
    B --> C[Pilih filter: tanggal dari-sampai,\npetugas, status]
    C --> D[Klik Cetak Laporan]
    D --> E[Halaman cetak formal terbuka\ndi tab baru]
    E --> F[Tampilkan: Kop Surat, Ringkasan\nRekap per Petugas, Detail Tugas]
    F --> G{Cetak atau\nExport?}
    G -->|Print| H[Klik tombol Cetak\nBrowser print dialog]
    G -->|Export Excel| I[Download file .xlsx]
    H --> J([Selesai])
    I --> J
```

---

### AD-11 — Kirim Operan Shift (CS / Admin)

**Aktor:** CS, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Operan Shift]
    B --> C[Klik Kirim Operan]
    C --> D[Pilih rekan penerima]
    D --> E[Isi: tempat tugas, waktu jaga,\nuraian kegiatan]
    E --> F{Ada tugas yang\nbelum selesai?}
    F -->|Ya| G[Tambahkan daftar tugas\nyang perlu diselesaikan]
    F -->|Tidak| H[Langsung submit]
    G --> H
    H --> I{Sudah pernah\nkirim ke orang ini\nhari ini?}
    I -->|Ya| J[Tampilkan error:\nsudah kirim hari ini]
    J --> D
    I -->|Tidak| K[Simpan OperanShift\nstatus_terima = menunggu]
    K --> L[Notifikasi muncul\ndi badge penerima\npolling 30 detik]
    L --> M([Selesai])
```

---

### AD-12 — Konfirmasi Terima Operan + Eskalasi (CS / Admin)

**Aktor:** CS, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Penerima lihat notifikasi\nbadge operan masuk]
    B --> C[Buka halaman Operan Shift]
    C --> D[Lihat detail operan masuk]
    D --> E[Klik Konfirmasi Terima]
    E --> F[status_terima = diterima\ndibaca_pada = now]
    F --> G{Ada tugas\nbelum selesai?}
    G -->|Tidak| H[Selesai — tidak ada aksi lanjut]
    G -->|Ya| I[Kerjakan tugas yang tertera]
    I --> J{Bisa\ndiselesaikan?}
    J -->|Ya| K[Klik Tandai Selesai]
    K --> L[status_penyelesaian = selesai]
    J -->|Tidak| M[Klik Eskalasi]
    M --> N[Pilih penerima eskalasi]
    N --> O[Tulis alasan tidak bisa mengerjakan]
    O --> P[Buat OperanShift BARU\nparent_operan_id = operan asal\nstatus asal = dieskalasi]
    P --> Q[Notifikasi ke penerima eskalasi]
    H --> R([Selesai])
    L --> R
    Q --> R
```

---

### AD-13 — Monitor Operan Shift (Supervisor / Admin)

**Aktor:** Supervisor, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Operan Shift\nTampilan monitoring read-only]
    B --> C[Pilih filter periode:\nHari Ini / Kemarin / Minggu / Bulan]
    C --> D[Lihat daftar operan:\nPengirim, Penerima, Status, Tugas]
    D --> E{Perlu cetak\nlaporan?}
    E -->|Tidak| F[Selesai monitoring]
    E -->|Ya| G[Klik Cetak Laporan]
    G --> H[Tab baru: laporan formal\nKop Surat + 2 Section]
    H --> I{Cetak atau\nExport?}
    I -->|Print| J[Browser print dialog]
    I -->|Export Excel| K[Download .xlsx]
    F --> L([Selesai])
    J --> L
    K --> L
```

---

### AD-14 — Permintaan Barang CS (CS)

**Aktor:** CS

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka Katalog Barang]
    B --> C[Cari barang — filter realtime]
    C --> D{Stok\ntersedia?}
    D -->|Habis| E[Label HABIS\nTidak bisa dipilih]
    E --> C
    D -->|Tersedia| F[Tap Tambah ke Keranjang]
    F --> G[Set jumlah, simpan ke session]
    G --> H{Tambah\nbarang lain?}
    H -->|Ya| B
    H -->|Tidak| I[Buka Keranjang]
    I --> J{Area bertugas\nsudah dipilih?}
    J -->|Belum| K[Pilih Area/Lantai\nTombol Kirim disabled]
    K --> L[Simpan area ke session]
    L --> M[Tombol Kirim aktif]
    J -->|Sudah| M
    M --> N[Klik Kirim Permintaan]
    N --> O[Modal konfirmasi:\narea + jumlah barang]
    O --> P{Yakin\nkirim?}
    P -->|Batal| I
    P -->|Ya| Q[Buat N record PermintaanBarang\nstatus = menunggu_spv\narea_id tersimpan\nkeranjang & area di-clear]
    Q --> R([Selesai])
```

---

### AD-15 — Validasi Permintaan Barang Tahap 1 (Supervisor / Admin)

**Aktor:** Supervisor, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Validasi Permintaan]
    B --> C[Lihat daftar permintaan\nstatus menunggu_spv]
    C --> D[Lihat detail: pemohon, barang,\njumlah, area bertugas]
    D --> E{Keputusan?}
    E -->|Setujui| F[PATCH /setujui-spv]
    F --> G[status = disetujui_spv\nsupervisor_id + waktu_approve_spv tersimpan]
    G --> H[Diteruskan ke antrian gudang]
    E -->|Tolak| I[Isi catatan_spv — alasan penolakan]
    I --> J[PATCH /tolak-spv]
    J --> K[status = ditolak_spv]
    H --> C
    K --> C
    C --> L([Selesai])
```

---

### AD-16 — Validasi Permintaan Barang Tahap 2 (Gudang / Admin)

**Aktor:** Gudang, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Kelola Permintaan]
    B --> C[Lihat daftar permintaan\nstatus disetujui_spv]
    C --> D[Lihat detail: pemohon, barang,\njumlah, stok tersedia, area bertugas]
    D --> E{Keputusan?}
    E -->|Setujui| F{Stok\ncukup?}
    F -->|Tidak| G[Tampilkan pesan\nstok tidak mencukupi]
    G --> C
    F -->|Ya| H[DB Transaction:\nstok_saat_ini -= jumlah\nINSERT mutasi_stok\nstatus = disetujui\nwaktu_approve = now]
    H --> I[Bukti transaksi PDF tersedia\nnama petugas + area bertugas]
    E -->|Tolak| J[Isi alasan_penolakan]
    J --> K[status = ditolak]
    I --> C
    K --> C
    C --> L([Selesai])
```

---

### AD-17 — Rekapan Pemakaian Barang Bulanan (Gudang / Admin)

**Aktor:** Gudang, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Rekapan Pemakaian]
    B --> C[Pilih filter: Tahun, Kategori]
    C --> D[Klik Tampilkan]
    D --> E[Sistem ambil data permintaan\nyang disetujui dalam tahun tersebut]
    E --> F[Hitung matrix:\nBarang × Bulan = jumlah pemakaian]
    F --> G[Tampilkan tabel:\nNo, Nama, Kode, Satuan,\nJan-Des, Total, Rata²/Bln, Pembulatan]
    G --> H{Perlu\nexport?}
    H -->|Tidak| I([Selesai])
    H -->|Ya| J[Klik Export Excel]
    J --> K[Download file .xlsx\nformat tabel per bulan]
    K --> I
```

---

### AD-18 — Setor Sampah (CS)

**Aktor:** CS

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Bank Sampah]
    B --> C[Pilih jenis sampah — multi-pilih\nBottol, Kardus, Kertas, dll]
    C --> D[Pilih lokasi setor]
    D --> E[Upload foto bukti timbangan]
    E --> F[Server kompres foto\nmax 1280px JPEG 80%]
    F --> G[Isi keterangan]
    G --> H[Submit]
    H --> I[INSERT setoran_sampah\nstatus_validasi = menunggu]
    I --> J([Selesai])
```

---

### AD-19 — Rekap & Validasi Setoran Sampah (Supervisor / Admin)

**Aktor:** Supervisor, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Bank Sampah — Rekapan]
    B --> C[Pilih filter:\nHari Ini / Minggu Ini / Bulan]
    C --> D[Lihat statistik:\nTotal, Tervalidasi, Menunggu]
    D --> E[Lihat rekap per jenis\ndan per petugas]
    E --> F[Lihat detail setoran]
    F --> G{Validasi\nsetoran?}
    G -->|Tidak| H{Cetak\nlaporan?}
    G -->|Valid| I[PATCH /validasi\nstatus = valid\nvalidator_id + timestamp]
    G -->|Tolak| J[Isi catatan_validasi]
    J --> K[PATCH /tolak\nstatus = ditolak]
    I --> F
    K --> F
    H -->|Tidak| L([Selesai])
    H -->|Ya| M[Buka tab cetak laporan formal\n4 Section: Ringkasan, Jenis,\nPetugas, Detail]
    M --> N[Browser print / Export Excel]
    N --> L
```

---

### AD-20 — Kelola Master Barang Inventori (Gudang / Admin)

**Aktor:** Gudang, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Master Barang]
    B --> C[Lihat daftar barang\nfilter: kategori, nama]
    C --> D{Pilih aksi?}

    D -->|Tambah| E[Isi form: nama, kategori,\nsatuan, stok awal, stok minimum]
    E --> F{Validasi\ndata?}
    F -->|Tidak valid| G[Tampilkan error]
    G --> E
    F -->|Valid| H[Kode barang di-generate\nBRG-XXXX otomatis]
    H --> I[Simpan ke barang_inventori]
    I --> J[Flash sukses]

    D -->|Edit| K[Form pre-filled data barang]
    K --> L[Ubah data yang perlu]
    L --> M[Update ke database]
    M --> N[Flash sukses]

    D -->|Hapus| O{Konfirmasi\nhapus?}
    O -->|Batal| C
    O -->|Ya| P[Hapus dari database]
    P --> Q[Flash sukses]

    J --> C
    N --> C
    Q --> C
    C --> R([Selesai])
```

---

### AD-21 — Catat Stok Masuk / Restok (Gudang / Admin)

**Aktor:** Gudang, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Stok Masuk / Restok]
    B --> C[Pilih barang — dropdown dengan pencarian]
    C --> D[Lihat info stok saat ini]
    D --> E[Isi tanggal masuk]
    E --> F[Isi jumlah masuk]
    F --> G[Isi keterangan opsional]
    G --> H[Klik Simpan Stok Masuk]
    H --> I[DB Transaction:\nbarang_inventori.stok_saat_ini += jumlah\nINSERT mutasi_stok\njenis = stok_masuk\nnomor = SM-YYMMDD-NNN]
    I --> J[Flash sukses\nStok bertambah + riwayat tercatat]
    J --> K([Selesai])
```

---

### AD-22 — Penyesuaian Stok Opname Fisik (Gudang / Admin)

**Aktor:** Gudang, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka form Penyesuaian Stok]
    B --> C[Pilih barang — dropdown dengan pencarian]
    C --> D[Lihat stok sistem saat ini\nterisi otomatis di input]
    D --> E[Isi stok baru hasil opname fisik]
    E --> F[Isi keterangan alasan penyesuaian]
    F --> G[Klik Simpan Penyesuaian]
    G --> H[Modal konfirmasi muncul]
    H --> I{Yakin\nmenyesuaikan?}
    I -->|Batal| B
    I -->|Ya| J[Hitung selisih:\nstok_baru - stok_lama]
    J --> K{Selisih\npositif / negatif?}
    K -->|Positif| L[jumlah_masuk = selisih]
    K -->|Negatif| M[jumlah_keluar = abs selisih]
    L --> N[DB Transaction:\nbarang_inventori.stok_saat_ini = stok_baru\nINSERT mutasi_stok jenis = penyesuaian\nnomor = PA-YYMMDD-NNN]
    M --> N
    N --> O[Flash sukses\nStok disesuaikan + riwayat tercatat]
    O --> P([Selesai])
```

---

### AD-23 — Lihat Laporan Stok Barang (Supervisor / Gudang / Admin)

**Aktor:** Supervisor, Gudang, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Laporan Stok Barang]
    B --> C[Pilih filter:\nBulan, Tahun, Unit/Lokasi, Minggu]
    C --> D[Klik Tampilkan]
    D --> E[Lihat tabel:\nBarang × Unit × Minggu = Pemakaian]
    E --> F{Aksi\nlanjutan?}
    F -->|Edit Stok Masuk| G[Klik edit pada baris laporan]
    G --> H[Update stok_masuk\ndan info barang]
    H --> E
    F -->|Input Pemakaian| I[Buka modal grid pemakaian\nunit × minggu AJAX]
    I --> J[Isi jumlah pemakaian per sel]
    J --> K[Simpan — sinkronisasi stok_saat_ini]
    K --> E
    F -->|Export Excel| L[Download file .xlsx\nlandscape A4/A3]
    F -->|Cetak PDF| M[Halaman cetak formal\ndi tab baru]
    F -->|Selesai| N([Selesai])
    L --> N
    M --> N
```

---

### AD-24 — Lihat Laporan Barang Keluar (Gudang / Admin)

**Aktor:** Gudang, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Laporan Barang Keluar]
    B --> C[Pilih filter:\nperiode, status, cari nama/kode]
    C --> D[Lihat riwayat distribusi barang\nnomor transaksi, barang, jumlah, petugas]
    D --> E{Aksi?}
    E -->|Lihat bukti| F[Buka PDF bukti transaksi\nnama + area bertugas + daftar barang]
    E -->|Export Excel| G[Download file .xlsx]
    E -->|Cetak PDF| H[Cetak laporan barang keluar]
    E -->|Selesai| I([Selesai])
    F --> D
    G --> I
    H --> I
```

---

### AD-25 — Lihat & Cetak Penilaian PJ Lantai (Supervisor / Admin)

**Aktor:** Supervisor, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Penilaian PJ Lantai]
    B --> C[Filter: bulan, tahun, nama CS]
    C --> D[Lihat daftar penilaian\nnama CS, lokasi, rata-rata, kategori]
    D --> E{Aksi?}
    E -->|Lihat Detail| F[Lihat 16 indikator + masukan\nbukti dokumentasi foto]
    F --> G{Cetak\nlembar?}
    G -->|Ya| H[Buka tab cetak lembar penilaian\nformat formal kop surat TTD]
    G -->|Tidak| D
    H --> D
    E -->|Export Excel| I[Download semua data penilaian\nfile .xlsx]
    E -->|Hapus| J{Konfirmasi\nhapus?}
    J -->|Batal| D
    J -->|Ya| K[Hapus record + foto dari storage]
    K --> D
    E -->|Selesai| L([Selesai])
    I --> L
```

---

### AD-26 — Mengisi Formulir Penilaian PJ Lantai (Publik / PJ Lantai)

**Aktor:** PJ Lantai (tanpa login)

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka URL publik\n/penilaian-pj-lantai]
    B --> C{Cache throttle\nper IP 30 menit?}
    C -->|Sudah submit| D[Pesan: tunggu 30 menit]
    D --> E([Selesai - ditolak])
    C -->|Belum| F{Honeypot\nfield terisi?}
    F -->|Ya — bot| G[Redirect sukses tanpa simpan]
    G --> E
    F -->|Tidak| H[Isi identitas:\nnama CS, lokasi, nama PJ, tanggal]
    H --> I[Isi 16 indikator skor 0–100\nGrup A: Kehadiran 2 indikator\nGrup B: Kinerja 12 indikator\nGrup C: Mutu 2 indikator]
    I --> J[Isi masukan evaluasi]
    J --> K[Upload bukti dokumentasi\nmaks 5 file opsional]
    K --> L[Submit form]
    L --> M[Server hitung rata-rata 16 skor]
    M --> N{Kategori\nhasil?}
    N -->|≥86| O[Sangat Baik]
    N -->|76-85| P[Baik]
    N -->|75| Q[Cukup]
    N -->|51-74| R[Kurang]
    N -->|≤50| S[Sangat Kurang]
    O & P & Q & R & S --> T[Simpan ke penilaian_pj_lantai]
    T --> U[Set Cache throttle 30 menit per IP]
    U --> V[Redirect halaman Sukses]
    V --> W([Selesai])
```

---

### AD-27 — Lihat Laporan Terpadu PDF / Excel (Supervisor / Admin)

**Aktor:** Supervisor, Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka menu Laporan Terpadu]
    B --> C[Pilih filter periode:\nHari Ini / Minggu Ini / Bulan Tertentu]
    C --> D[Sistem agregasi data 4 modul:\nCeklis, Permintaan Barang,\nBank Sampah, Penilaian Kinerja]
    D --> E[Tampilkan dashboard laporan:\nKPI cards, grafik tren 7 hari,\ndetail per area, top performer]
    E --> F{Aksi\neksport?}
    F -->|Lihat Preview PDF| G[Buka halaman cetak HTML\ndi tab baru]
    G --> H[Klik Cetak Laporan\nBrowser print dialog]
    F -->|Download PDF| I[DomPDF stream PDF\nke browser]
    F -->|Export Excel| J[Download file .xlsx\n3 section: Ringkasan, Ceklis, Barang]
    F -->|Tidak| K([Selesai])
    H --> K
    I --> K
    J --> K
```



```mermaid
flowchart TD
    A([Mulai]) --> B[CS buka menu Tugas Mingguan]
    B --> C[Tap Catat Tugas Mingguan Baru]
    C --> D[Isi tanggal, waktu, rincian kegiatan]
    D --> E[Kamera aktif — Live Preview]
    E --> F{GPS tersedia?}
    F -->|Ya| G[Tampilkan koordinat GPS di overlay]
    F -->|Tidak| H[Overlay tanpa GPS]
    G --> I[CS tap tombol Shutter]
    H --> I
    I --> J[Watermark di-burn ke canvas\nNama Sistem • Tanggal • Waktu WIB • GPS]
    J --> K{Foto cukup?\nmaks 5 foto}
    K -->|Belum| L[Tap Ambil Foto Lagi]
    L --> E
    K -->|Ya| M[Tap Simpan]
    M --> N[Server kompres foto\nKompresiFoto max 1280px JPEG 80%]
    N --> O[status = PROSES]
    O --> P[CS kerjakan tugas]
    P --> Q[Buka form Foto AFTER]
    Q --> R[Ambil foto AFTER + Watermark AFTER]
    R --> S[Simpan → status = SELESAI]
    S --> T[Supervisor buka Tugas Mingguan]
    T --> U{Verifikasi?}
    U -->|Setujui| V[status = DISETUJUI]
    U -->|Kembalikan| W[status = PROSES + catatan]
    W --> D
    V --> X([Selesai])
```

---

## 3. Sequence Diagram

### 3.1 Alur Login dan Auto-Redirect
    B --> C{Ada operan\nmasuk menunggu?}
    C -->|Ya| D[Notifikasi badge + banner tampil\npolling AJAX 30 detik]
    D --> E[CS buka halaman Operan]
    E --> F[Tap Konfirmasi Terima]
    F --> G{Ada tugas\nbelum selesai?}
    G -->|Ya| H[CS kerjakan tugas]
    H --> I{Bisa diselesaikan?}
    I -->|Ya| J[Tap Tandai Selesai\nstatus = selesai]
    I -->|Tidak| K[Tap Eskalasi]
    K --> L[Pilih penerima eskalasi + tulis alasan]
    L --> M[Buat OperanShift baru\nparent_operan_id = operan asal\nstatus asal = dieskalasi]
    M --> N[Notifikasi badge ke CS penerima]
    J --> O([Tugas Selesai])
    C -->|Tidak| P[CS siap shift baru]
    P --> Q[Akhir shift: Kirim Operan]
    Q --> R[Isi form: penerima, tempat,\nwaktu jaga, uraian, daftar tugas]
    R --> S[Submit → OperanShift tersimpan\nstatus_terima = menunggu]
    S --> T[Polling CS penerima mendeteksi\njumlah_operan > 0]
    T --> U([Menunggu konfirmasi penerima])
```

---

### 2.3 Alur Permintaan Barang (Approval 2 Tahap)

```mermaid
flowchart TD
    A([CS butuh barang]) --> B[Buka Katalog Barang]
    B --> C[Cari barang — filter realtime JS]
    C --> D{Stok tersedia?}
    D -->|Habis| E[Label HABIS\nTidak bisa dipilih]
    D -->|Tersedia| F[Tap Tambah ke Keranjang]
    F --> G[Item + jumlah tersimpan di Session]
    G --> H{Masih ada barang lain?}
    H -->|Ya| B
    H -->|Tidak| I[Buka Keranjang]
    I --> J{Area bertugas\nsudah dipilih?}
    J -->|Belum| K[Pilih Area/Lantai\nTombol Kirim disabled]
    K --> L[Simpan area ke session\nTombol Kirim aktif]
    J -->|Sudah| L
    L --> M[Tap Kirim Permintaan]
    M --> N[Modal konfirmasi\ntampil area + jumlah barang]
    N --> O[Submit → status: menunggu_spv]
    O --> P[Supervisor terima permintaan]
    P --> Q{Supervisor setujui?}
    Q -->|Tolak| R[status: ditolak_spv + catatan_spv]
    Q -->|Setujui| S[status: disetujui_spv]
    S --> T[Gudang terima permintaan]
    T --> U{Gudang setujui?}
    U -->|Tolak| V[status: ditolak + alasan]
    U -->|Setujui| W[DB Transaction:\nStok berkurang\nMutasiStok dicatat\nstatus: disetujui]
    W --> X[Bukti transaksi PDF tersedia\nTampilkan nama + area bertugas]
    X --> Y([Selesai])
```

---

### 2.4 Alur Bank Sampah

```mermaid
flowchart TD
    A([CS punya sampah daur ulang]) --> B[Buka menu Bank Sampah]
    B --> C[Pilih jenis sampah — multi-pilih\nBottol Plastik, Kardus, dll]
    C --> D[Pilih lokasi setor]
    D --> E[Upload foto bukti timbangan]
    E --> F[Server kompres foto\nKompresiFoto max 1280px JPEG 80%]
    F --> G[Submit → status_validasi = menunggu]
    G --> H[Supervisor buka Rekapan Bank Sampah]
    H --> I[Filter Hari Ini / Minggu / Bulan]
    I --> J[Lihat detail setoran]
    J --> K{Validasi?}
    K -->|Valid| L[Update status = valid\nCatat validator_id + timestamp]
    K -->|Tolak| M[Modal tolak — isi alasan]
    M --> N[Update status = ditolak + catatan_validasi]
    L --> O[Rekap per jenis + per petugas ter-update]
    N --> O
    O --> P{Perlu cetak laporan?}
    P -->|Ya| Q[Tap Cetak Laporan\nFilter periode aktif diteruskan]
    Q --> R[View formal: Ringkasan, Rekap Jenis,\nRekap Petugas, Detail Setoran]
    R --> S[Browser Print Dialog]
    S --> T([Laporan tercetak])
    P -->|Tidak| U([Selesai])
```

---

### 2.5 Alur Penilaian Kinerja PJ Lantai (Form Publik)

```mermaid
flowchart TD
    A([PJ Lantai buka URL publik]) --> B[Cek Cache throttle per IP]
    B --> C{Sudah submit\ndalam 30 menit?}
    C -->|Ya| D[Pesan: tunggu 30 menit]
    D --> Z([Ditolak])
    C -->|Tidak| E[Form tampil]
    E --> F{Honeypot field\nwebsite terisi?}
    F -->|Ya — bot| G[Redirect sukses tanpa simpan]
    F -->|Tidak| H[Isi identitas: nama CS, lokasi, nama PJ, tanggal]
    H --> I[Isi 16 indikator skor 0–100\nGrup A: Kehadiran 2 indikator\nGrup B: Kinerja 12 indikator\nGrup C: Mutu 2 indikator]
    I --> J[Isi masukan evaluasi]
    J --> K[Upload bukti dokumentasi maks 5 file]
    K --> L[Submit — validasi server]
    L --> M[Hitung rata-rata 16 skor]
    M --> N{Kategori?}
    N -->|≥86| O[Sangat Baik]
    N -->|76-85| P[Baik]
    N -->|75| Q[Cukup]
    N -->|51-74| R[Kurang]
    N -->|≤50| S[Sangat Kurang]
    O & P & Q & R & S --> T[Simpan ke penilaian_pj_lantai]
    T --> U[Set Cache throttle 30 menit per IP]
    U --> V([Redirect halaman Sukses])
```

---

### 2.6 Alur Stok Masuk dan Penyesuaian (Gudang)

```mermaid
flowchart TD
    A([Gudang terima barang / opname]) --> B{Jenis aksi?}

    B -->|Stok Masuk / Restok| C[Buka form Stok Masuk]
    C --> D[Pilih barang — dropdown dengan pencarian]
    D --> E[Isi tanggal + jumlah masuk + keterangan]
    E --> F[Submit → DB Transaction]
    F --> G[barang_inventori.stok_saat_ini += jumlah]
    G --> H[INSERT mutasi_stok\nnomor: SM-YYMMDD-NNN\njenis: stok_masuk]
    H --> I([Stok bertambah + riwayat tercatat])

    B -->|Penyesuaian Opname| J[Buka form Penyesuaian Stok]
    J --> K[Pilih barang — dropdown dengan pencarian]
    K --> L[Isi stok baru hasil opname fisik]
    L --> M[Isi keterangan alasan penyesuaian]
    M --> N[Konfirmasi modal]
    N --> O[Submit → DB Transaction]
    O --> P{Selisih > 0?}
    P -->|Ya bertambah| Q[jumlah_masuk = selisih positif]
    P -->|Ya berkurang| R[jumlah_keluar = selisih negatif]
    Q & R --> S[barang_inventori.stok_saat_ini = stok_baru]
    S --> T[INSERT mutasi_stok\nnomor: PA-YYMMDD-NNN\njenis: penyesuaian]
    T --> U([Stok disesuaikan + riwayat tercatat])
```

---

## 3. Sequence Diagram

### 3.1 Alur Login dan Auto-Redirect

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant LoginController
    participant Middleware as CekPeran Middleware
    participant DB as Database

    User->>Browser: Buka / atau /login
    Browser->>LoginController: GET /login
    LoginController-->>Browser: Tampilkan form login (autentikasi/masuk)

    User->>Browser: Input NIK + Password
    Browser->>LoginController: POST /login {nik, password}
    LoginController->>DB: SELECT * FROM users WHERE nik = ?
    DB-->>LoginController: User record
    LoginController->>LoginController: Hash::check(password, hashed)

    alt Password cocok
        LoginController->>DB: SELECT * FROM peran WHERE id = peran_id
        DB-->>LoginController: Peran record
        LoginController->>LoginController: ruteDasbor() → URL by peran
        LoginController-->>Browser: Redirect 302 ke /dasbor/{peran}
        Browser->>Middleware: GET /dasbor/{peran}
        Middleware->>Middleware: Cek session auth + cek nama_peran
        Middleware-->>Browser: 200 OK — Render dasbor sesuai peran
    else Password salah
        LoginController-->>Browser: Redirect back + error
    end
```

---

### 3.2 Alur Upload Foto dengan Watermark GPS dan Kompresi

```mermaid
sequenceDiagram
    actor CS
    participant Browser
    participant Canvas as HTML5 Canvas
    participant GPS as Geolocation API
    participant Controller as TugasMingguanController
    participant Helper as KompresiFoto Helper
    participant Storage as Storage Disk public
    participant DB as Database

    CS->>Browser: Buka form Tugas Mingguan
    Browser->>GPS: navigator.geolocation.getCurrentPosition()
    GPS-->>Browser: latitude, longitude atau error

    CS->>Browser: Tap Shutter
    Browser->>Canvas: ctx.drawImage(video, 0, 0)
    Browser->>Canvas: Burn watermark overlay\nNama Sistem + Tanggal + Waktu WIB + GPS
    Canvas-->>Browser: canvas.toBlob JPEG quality 0.85
    Browser->>Browser: new File blob nama before_timestamp.jpg

    CS->>Browser: Submit form
    Browser->>Controller: POST /tugas-mingguan/simpan\nfoto_sebelum[] rincian_kegiatan tanggal

    Controller->>Helper: KompresiFoto::simpanBanyak\nfiles tugas-mingguan maxLebar=1280 kualitas=80
    Helper->>Helper: imagecreatefromjpeg tmpPath
    Helper->>Helper: imagecopyresampled resize proportional
    Helper->>Helper: imagejpeg output quality=80
    Helper-->>Controller: array paths uuid.jpg

    Controller->>Storage: Simpan file hasil kompresi
    Controller->>DB: INSERT tugas_mingguan\nuser_id tanggal foto_sebelum status=proses
    DB-->>Controller: ID baru
    Controller-->>Browser: Redirect /tugas-mingguan/id/after
```

---

### 3.3 Alur Permintaan Barang Approval 2 Tahap

```mermaid
sequenceDiagram
    actor CS
    actor SPV as Supervisor
    actor GDG as Gudang
    participant Sys as Sistem

    CS->>Sys: POST /barang/keranjang/kirim
    Note over Sys: Validasi: area_id wajib ada di session
    Sys->>Sys: DB Transaction: Buat N record PermintaanBarang\nkode_transaksi sama, status=menunggu_spv, area_id tersimpan
    Sys-->>CS: Redirect sukses → keranjang + area di-clear

    SPV->>Sys: GET /barang/supervisor
    Sys-->>SPV: Daftar permintaan status menunggu_spv

    SPV->>Sys: PATCH /barang/id/setujui-spv
    Sys->>Sys: UPDATE status=disetujui_spv\nsupervisor_id=auth.id\nwaktu_approve_spv=now
    Sys-->>SPV: Flash sukses diteruskan ke gudang

    GDG->>Sys: GET /barang/gudang
    Sys-->>GDG: Daftar permintaan status disetujui_spv

    GDG->>Sys: PATCH /barang/id/setujui
    Sys->>Sys: BEGIN TRANSACTION
    Sys->>Sys: UPDATE barang_inventori stok_saat_ini -= jumlah
    Sys->>Sys: INSERT mutasi_stok jenis=distribusi
    Sys->>Sys: UPDATE permintaan_barang status=disetujui waktu_approve=now
    Sys->>Sys: COMMIT
    Sys-->>GDG: Flash sukses stok berkurang

    GDG->>Sys: GET /barang/id/bukti
    Sys-->>GDG: PDF Bukti Transaksi\nnama petugas + area bertugas + daftar barang
```

---

### 3.4 Alur Polling Notifikasi Operan Real-time

```mermaid
sequenceDiagram
    participant Browser as Browser CS
    participant JS as JavaScript Polling
    participant Route as GET /api/notifikasi/operan-masuk
    participant DB as Database

    Browser->>JS: DOMContentLoaded
    JS->>JS: setTimeout 5000ms

    loop Setiap 30 detik
        JS->>Route: fetch /api/notifikasi/operan-masuk
        Route->>DB: SELECT COUNT FROM operan\nWHERE penerima_id=auth_id\nAND status_terima=menunggu
        DB-->>Route: jumlah N
        Route-->>JS: JSON jumlah N

        alt N lebih dari 0
            JS->>Browser: badge-operan-nav show N
            JS->>Browser: badge-operan-card show N
            JS->>Browser: banner-operan display block
            JS->>Browser: document.title = N SIM Kebersihan Dasbor
        else N sama dengan 0
            JS->>Browser: Sembunyikan badge dan banner
            JS->>Browser: document.title normal
        end
    end
```

---

### 3.5 Alur Operan Shift dengan Eskalasi

```mermaid
sequenceDiagram
    actor CS1 as CS Shift Pagi
    actor CS2 as CS Shift Siang
    actor CS3 as CS Shift Sore
    participant Sys as Sistem

    CS1->>Sys: POST /operan/kirim\npenerima=CS2 tugas=[kuras dispenser]
    Sys->>Sys: INSERT operan status_terima=menunggu
    Sys-->>CS2: Polling deteksi jumlah_operan=1 → badge muncul

    CS2->>Sys: PATCH /operan/id/terima
    Sys->>Sys: UPDATE status_terima=diterima dibaca_pada=now
    Sys-->>CS2: Flash sukses operan diterima

    alt CS2 tidak bisa selesaikan
        CS2->>Sys: POST /operan/id/eskalasi\npenerima=CS3 alasan=dispenser rusak
        Sys->>Sys: UPDATE operan asal status_penyelesaian=dieskalasi
        Sys->>Sys: INSERT operan baru parent_operan_id=id_asal\npengirim=CS2 penerima=CS3 status_terima=menunggu
        Sys-->>CS3: Polling deteksi badge muncul
        CS3->>Sys: PATCH /operan/id_baru/terima
        CS3->>Sys: PATCH /operan/id_baru/selesaikan
        Sys->>Sys: UPDATE status_penyelesaian=selesai
        Sys-->>CS3: Flash sukses tugas selesai
    else CS2 berhasil selesaikan
        CS2->>Sys: PATCH /operan/id/selesaikan
        Sys->>Sys: UPDATE status_penyelesaian=selesai
        Sys-->>CS2: Flash sukses
    end
```

---

## 4. Class Diagram

### 4.1 Class Diagram — Model Layer

```mermaid
classDiagram
    class User {
        +bigint id
        +string nik
        +string name
        +string password
        +bigint peran_id
        +peran() BelongsTo
        +ceklis() HasMany
        +permintaanBarang() HasMany
        +setoranSampah() HasMany
        +penilaianPj() HasMany
        +tugasMingguan() HasMany
        +ruteDasbor() string
    }

    class Peran {
        +bigint id
        +string nama_peran
        +pengguna() HasMany
    }

    class Area {
        +bigint id
        +string lantai
        +getNamaRuanganAttribute() string
        +getNamaRapiAttribute() string
    }

    class JenisPekerjaan {
        +bigint id
        +string nama_pekerjaan
        +text deskripsi
        +bool is_aktif
        +int urutan
    }

    class TugasMingguan {
        +bigint id
        +bigint user_id
        +date tanggal
        +time waktu_pelaporan
        +text rincian_kegiatan
        +array foto_sebelum
        +string foto_setelah
        +enum status
        +text catatan_supervisor
        +bigint diverifikasi_oleh
        +datetime diverifikasi_pada
        +user() BelongsTo
        +verifikator() BelongsTo
        +badgeStatus() string
    }

    class OperanShift {
        +bigint id
        +bigint pengirim_id
        +bigint penerima_id
        +date tanggal
        +time waktu
        +string tempat_tugas
        +string waktu_jaga
        +array status_alat
        +text catatan
        +enum status_terima
        +array tugas_items
        +enum status_penyelesaian
        +text catatan_eskalasi
        +bigint parent_operan_id
        +datetime dibaca_pada
        +pengirim() BelongsTo
        +penerima() BelongsTo
        +parentOperan() BelongsTo
        +eskalasiBerikutnya() HasOne
        +adaTugasBelumSelesai() bool
        +badgeTerima() string
        +badgePenyelesaian() string
    }

    class PermintaanBarang {
        +bigint id
        +string kode_transaksi
        +bigint user_id
        +bigint supervisor_id
        +bigint barang_id
        +bigint area_id
        +int jumlah
        +enum status_request
        +text alasan_penolakan
        +text catatan_spv
        +datetime waktu_request
        +datetime waktu_approve
        +datetime waktu_approve_spv
        +pengguna() BelongsTo
        +supervisor() BelongsTo
        +barang() BelongsTo
        +area() BelongsTo
        +itemsSatuTransaksi() Collection
        +buatKodeTransaksi()$ string static
        +labelStatus() string
        +badgeStatus() string
    }

    class BarangInventori {
        +bigint id
        +string kode_barang
        +string nama_barang
        +string kategori
        +text deskripsi
        +string foto_barang
        +int stok_saat_ini
        +string satuan
        +int stok_minimum
        +$ daftarKategori[] static
        +$ daftarSatuan[] static
        +$ daftarUnit[] static
        +permintaan() HasMany
        +laporanStok() HasMany
        +pemakaianStok() HasMany
        +mutasiStok() HasMany
        +statusStok() string
        +stokMenipis() bool
        +badgeStatusStok() string
        +buatKodeOtomatis()$ string static
        +pastikanLaporanPeriode(bulan, tahun) LaporanStok
    }

    class LaporanStok {
        +bigint id
        +bigint barang_id
        +int periode_bulan
        +int periode_tahun
        +date tanggal
        +int stok_masuk
        +barang() BelongsTo
        +produk() BelongsTo
        +pemakaian() HasMany
        +totalPemakaian() int
        +sisaStok() int
        +pemakaianPerUnit() array
        +pemakaianPerUnitMinggu() array
    }

    class PemakaianStok {
        +bigint id
        +bigint laporan_stok_id
        +bigint barang_id
        +string unit
        +int minggu
        +int jumlah
        +laporanStok() BelongsTo
        +barang() BelongsTo
    }

    class MutasiStok {
        +bigint id
        +string nomor_transaksi
        +bigint barang_id
        +date tanggal
        +string jenis_transaksi
        +int jumlah_masuk
        +int jumlah_keluar
        +int saldo_sebelumnya
        +int saldo_setelahnya
        +string tipe_stok
        +string unit
        +string sumber_pasokan
        +string nomor_referensi
        +text keterangan
        +bigint petugas_id
        +barang() BelongsTo
        +petugas() BelongsTo
        +buatNomor(prefix)$ string static
        +badgeJenisTransaksi() string
    }

    class SetoranSampah {
        +bigint id
        +bigint user_id
        +array jenis_sampah
        +string lokasi_setor
        +string foto_timbangan
        +text catatan
        +date tanggal
        +enum status_validasi
        +text catatan_validasi
        +bigint validator_id
        +pengguna() BelongsTo
        +validator() BelongsTo
        +jenisSampahTeks() string
    }

    class PenilaianPjLantai {
        +bigint id
        +bigint petugas_cs_id
        +string nama_petugas_cs
        +string lokasi_tugas
        +string nama_pj
        +date tanggal_penilaian
        +int skor_disiplin
        +int skor_komunikasi
        +int skor_sapu_pel
        +int skor_lap_kaca_perabot
        +int skor_tangga
        +int skor_kontrol_kebersihan
        +int skor_buang_sampah
        +int skor_koordinasi
        +int skor_tidak_tinggalkan_tugas
        +int skor_toilet
        +int skor_pelihara_sarana
        +int skor_kerjasama
        +int skor_kesopanan
        +int skor_cekatan
        +int skor_sop
        +int skor_kepuasan
        +text masukan_evaluasi
        +array bukti_dokumentasi
        +decimal rata_rata
        +string kategori
        +petugasCs() BelongsTo
        +hitungKategori()$ string static
        +badgeKategori() string
        +daftarIndikator()$ array static
    }

    class KompresiFoto {
        <<Helper>>
        +simpan(file, folder, maxLebar, kualitas)$ string static
        +simpanBanyak(files, folder, maxLebar, kualitas)$ array static
    }

    %% Relasi
    User "N" --> "1" Peran : memiliki
    User "1" --> "N" TugasMingguan : membuat
    User "1" --> "N" OperanShift : mengirim
    User "1" --> "N" OperanShift : menerima
    OperanShift "0..1" --> "N" OperanShift : dieskalasi ke
    User "1" --> "N" PermintaanBarang : mengajukan
    User "0..1" --> "N" PermintaanBarang : menyetujui spv
    Area "0..1" --> "N" PermintaanBarang : area bertugas
    BarangInventori "1" --> "N" PermintaanBarang : diminta
    BarangInventori "1" --> "N" LaporanStok : dicatat di
    BarangInventori "1" --> "N" PemakaianStok : dipakai
    BarangInventori "1" --> "N" MutasiStok : bermutasi
    LaporanStok "1" --> "N" PemakaianStok : dirinci di
    User "1" --> "N" SetoranSampah : menyetor
    User "0..1" --> "N" SetoranSampah : memvalidasi
    User "0..1" --> "N" PenilaianPjLantai : dinilai
    User "0..1" --> "N" MutasiStok : mencatat
```

---

### 4.2 Class Diagram — Controller Layer

```mermaid
classDiagram
    class Controller {
        <<abstract>>
    }

    class DasborAdminController {
        +index() View
    }
    class DasborCsController {
        +index() View
    }
    class DasborSupervisorController {
        +index() View
    }
    class DasborGudangController {
        +index() View
    }

    class TugasMingguanController {
        +index(Request) View
        +buat() View
        +simpan(Request) Redirect
        +detail(id) View
        +isiAfter(id) View
        +simpanAfter(Request, id) Redirect
        +verifikasi(Request, id) Redirect
        +cetakLaporan(Request) View
        +exportExcel(Request) BinaryFileResponse
    }

    class OperanShiftController {
        +index() View
        +kirim(Request) Redirect
        +terima(id) Redirect
        +selesaikan(id) Redirect
        +eskalasi(Request, id) Redirect
        +detail(id) View
        +cetakLaporan() View
        +exportExcel(Request) BinaryFileResponse
        -monitoringOperan() View
    }

    class PermintaanBarangController {
        +katalog() View
        +addToCart(Request) Redirect
        +viewCart() View
        +pilihArea(Request) Redirect
        +updateCartItem(Request) Redirect
        +removeCartItem(Request) Redirect
        +clearCart() Redirect
        +submitCart() Redirect
        +daftarSupervisor(Request) View
        +setujuiSupervisor(id) Redirect
        +tolakSupervisor(Request, id) Redirect
        +daftarGudang(Request) View
        +setujui(id) Redirect
        +tolak(Request, id) Redirect
        +showProof(id) Response
        +exportExcel(Request) BinaryFileResponse
        +rekapanPemakaian(Request) View
        +exportRekapan(Request) BinaryFileResponse
        -kunciKeranjang() string
        -kunciArea() string
        -ambilKeranjang() array
        -simpanKeranjang(array) void
        -ambilAreaSesi() int|null
        -simpanAreaSesi(int|null) void
    }

    class SetoranSampahController {
        +buat() View
        +simpan(Request) Redirect
        +rekapan(Request) View
        +validasi(id) Redirect
        +tolak(Request, id) Redirect
        +cetakLaporan(Request) View
        +exportExcel(Request) BinaryFileResponse
    }

    class LaporanController {
        +index(Request) View
        +previewPdf(Request) View
        +cetakPdf(Request) View
        +cetakExcel(Request) BinaryFileResponse
        -ambilDataLaporan(dari, sampai) array
        -rentangWaktu(filter, bulan) array
    }

    class StokBarangController {
        +index(Request) View
        +simpanBarang(Request) Redirect
        +tambahKePeriode(Request) Redirect
        +updateLaporan(Request, id) Redirect
        +updatePemakaian(Request, id) JsonResponse
        +dataPemakaian(id) JsonResponse
        +hapusLaporan(id) Redirect
        +exportExcel(Request) BinaryFileResponse
        +cetakPdf(Request) View
        +kodeOtomatis() JsonResponse
        -namaBulan() array
    }

    class StokMasukController {
        +index(Request) View
        +store(Request) Redirect
        +penyesuaian(Request) Redirect
    }

    class StokKeluarController {
        +index(Request) View
        +store(Request) Redirect
        +showBukti(id) Response
        +cetakPdf(Request) Response
        +exportExcel(Request) BinaryFileResponse
    }

    class PenilaianPjPublicController {
        +index() View
        +store(Request) Redirect
        +sukses() View
    }

    class GantiPasswordController {
        +edit() View
        +update(Request) Redirect
    }

    class AdminPenggunaController {
        +index(Request) View
        +create() View
        +store(Request) Redirect
        +edit(id) View
        +update(Request, id) Redirect
        +destroy(id) Redirect
    }

    class AdminAreaController {
        +index() View
        +create() View
        +store(Request) Redirect
        +edit(id) View
        +update(Request, id) Redirect
        +destroy(id) Redirect
    }

    class AdminBarangController {
        +index(Request) View
        +create() View
        +store(Request) Redirect
        +edit(id) View
        +update(Request, id) Redirect
        +destroy(id) Redirect
    }

    class AdminPenilaianPjController {
        +index(Request) View
        +show(id) View
        +cetak(id) View
        +destroy(id) Redirect
        +exportExcel(Request) BinaryFileResponse
    }

    class AdminJenisPekerjaanController {
        +index() View
        +store(Request) Redirect
        +update(Request, id) Redirect
        +toggleStatus(id) Redirect
        +destroy(id) Redirect
    }

    Controller <|-- DasborAdminController
    Controller <|-- DasborCsController
    Controller <|-- DasborSupervisorController
    Controller <|-- DasborGudangController
    Controller <|-- TugasMingguanController
    Controller <|-- OperanShiftController
    Controller <|-- PermintaanBarangController
    Controller <|-- SetoranSampahController
    Controller <|-- LaporanController
    Controller <|-- StokBarangController
    Controller <|-- StokMasukController
    Controller <|-- StokKeluarController
    Controller <|-- PenilaianPjPublicController
    Controller <|-- GantiPasswordController
    Controller <|-- AdminPenggunaController
    Controller <|-- AdminAreaController
    Controller <|-- AdminBarangController
    Controller <|-- AdminPenilaianPjController
    Controller <|-- AdminJenisPekerjaanController
```

---

## Ringkasan Statistik Sistem

| Komponen | Jumlah | Catatan |
|---|---|---|
| Tabel Database Aktif | 14 tabel bisnis | Detail lengkap di `erd-lrs.md` |
| Model Eloquent | 13 model | +MutasiStok, +JenisPekerjaan vs v2.1 |
| Controller | 19 controller | +StokMasukController, +StokKeluarController, +AdminJenisPekerjaanController |
| Total Route | 119 route | Termasuk API polling notifikasi |
| Peran Pengguna | 5 peran + publik | admin, supervisor, pj_lantai, cs, gudang |
| Export Class | 9 class | LaporanExport, LaporanStokExport, BarangKeluarExport, OperanShiftExport, PenilaianPjExport, PermintaanBarangExport, RekapanPemakaianExport, SetoranSampahExport, TugasMingguanExport |
| Helper Class | 1 (`KompresiFoto`) | GD native, resize 1280px, JPEG 80% |
| View Template | 40+ blade files | 2 layout: Sidebar + Mobile UI |
| Approval Permintaan | 2 tahap | Supervisor → Gudang |

---

## Riwayat Perubahan

| Versi | Tanggal | Perubahan |
|---|---|---|
| 2.0 | Sep 2026 | Rilis awal — sistem lengkap |
| 2.1 | Sep 2026 | Unifikasi master barang (hapus `produk_kebersihan`). Hapus legacy `ceklis` → `tugas_mingguan`. Tambah `mutasi_stok`, `jenis_pekerjaan`. |
| 2.2 | Okt 2026 | **File dipisah:** ERD & LRS dipindah ke `erd-lrs.md`, file ini khusus UML. Tambah `area_id` di `PermintaanBarang`. Tambah alur approval 2 tahap (Supervisor → Gudang). Tambah Activity Diagram Stok Masuk & Penyesuaian. Update Class Diagram: +MutasiStok, +JenisPekerjaan, +StokMasukController, +StokKeluarController, +AdminJenisPekerjaanController. Update PermintaanBarang: +area_id, +supervisor_id, +kode_transaksi, +catatan_spv, +pilihArea(), +rekapanPemakaian(). |

---

*Seluruh diagram menggunakan sintaks **Mermaid** — dapat dirender di GitHub, GitLab, Notion, Obsidian, dan VS Code (ekstensi Mermaid Preview).*  
*ERD dan LRS lengkap tersedia di file `erd-lrs.md`.*
