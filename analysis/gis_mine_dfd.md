# Analisis Sistem GIS Pertambangan (gis-mine)

Berdasarkan analisis terhadap codebase, sistem ini adalah sistem informasi geografis berbasis web yang digunakan untuk memetakan lokasi pertambangan dan zonasi wilayah (seperti kawasan hutan) serta menyediakan platform bagi masyarakat untuk melaporkan aktivitas pertambangan.

## 1. Diagram Konteks
Diagram ini menunjukkan interaksi antara sistem dengan entitas luar secara garis besar.

```mermaid
flowchart LR
    Administrator(("Administrator / Staf"))
    Masyarakat((Masyarakat))
    Sistem["Sistem SIG Pertambangan"]

    %% Aliran dari Administrator ke Sistem
    Administrator -- "Input Data Wilayah (Kecamatan, Jenis Zonasi)" --> Sistem
    Administrator -- "Input Data Spasial (Zonasi GeoJSON)" --> Sistem
    Administrator -- "Input Data Perizinan & Lokasi Tambang" --> Sistem
    Administrator -- "Moderasi Laporan & Blokir Reporter" --> Sistem
    
    %% Aliran dari Sistem ke Administrator
    Sistem -- "Laporan Masyarakat & Notifikasi" --> Administrator
    Sistem -- "Rekap Dashboard & Visualisasi Peta" --> Administrator

    %% Aliran dari Masyarakat ke Sistem
    Masyarakat -- "Kirim Laporan (Foto, Lokasi, Deskripsi)" --> Sistem
    Masyarakat -- "Filter & Cari Wilayah" --> Sistem

    %% Aliran dari Sistem ke Masyarakat
    Sistem -- "Visualisasi Peta (Zonasi & Titik Tambang)" --> Masyarakat
    Sistem -- "Status Pengiriman Laporan" --> Masyarakat
```

## 2. DFD Level 0
Memecah sistem menjadi proses-proses utama dan menunjukkan interaksi dengan penyimpanan data.

```mermaid
flowchart TD
    %% Entities
    Administrator(("Administrator"))
    Masyarakat((Masyarakat))

    %% Processes
    P1("1.0 Manajemen Pengguna & Akses")
    P2("2.0 Manajemen Master Wilayah")
    P3("3.0 Manajemen Pemetaan & Perizinan")
    P4("4.0 Sistem Pelaporan & Moderasi")
    P5("5.0 Visualisasi & Dashboard Pemantauan")

    %% Data Stores
    D1[("Data Pengguna")]
    D2[("Kecamatan & Jenis Zona")]
    D3[("Zonasi & Izin/Lokasi Tambang")]
    D4[("Laporan & Reporter Terblokir")]

    %% Connections P1
    Administrator -- "Kelola Pengguna" --> P1
    P1 <--> D1

    %% Connections P2
    Administrator -- "Input Kecamatan & Jenis Zona" --> P2
    P2 <--> D2

    %% Connections P3
    Administrator -- "Input GeoJSON & Izin Tambang" --> P3
    P3 <--> D3
    D2 -- "Data Referensi" --> P3

    %% Connections P4
    Masyarakat -- "Kirim Laporan" --> P4
    Administrator -- "Validasi & Pemblokiran" --> P4
    P4 <--> D4
    D4 -- "Detail Laporan" --> Administrator

    %% Connections P5
    P5 -- "Ambil Data Peta" --> D3
    P5 -- "Ambil Data Statistik" --> D4
    P5 -- "Tampilkan Peta" --> Masyarakat
    P5 -- "Tampilkan Dashboard" --> Administrator
```

## 3. DFD Level 1 (Tiap Proses)

### P1: Manajemen User & Akses
```mermaid
flowchart LR
    Administrator(("Administrator"))
    P1_1("1.1 Login & Otentikasi")
    P1_2("1.2 Kelola Profil Administrator")
    D1[("Data Pengguna")]

    Administrator -- "Kredensial Login" --> P1_1
    P1_1 -- "Cek Data" --> D1
    P1_1 -- "Sesi Masuk" --> Administrator
    Administrator -- "Perbarui Data" --> P1_2
    P1_2 -- "Simpan Perubahan" --> D1
```

### P2: Manajemen Master Wilayah
```mermaid
flowchart LR
    Administrator(("Administrator"))
    P2_1("2.1 Kelola Kecamatan")
    P2_2("2.2 Kelola Jenis Zonasi")
    D2[("Kecamatan & Jenis Zona")]

    Administrator -- "Data Kecamatan" --> P2_1
    Administrator -- "Data Kategori Zona" --> P2_2
    P2_1 --> D2
    P2_2 --> D2
```

### P3: Manajemen GIS & Perizinan
```mermaid
flowchart LR
    Administrator(("Administrator"))
    P3_1("3.1 Unggah GeoJSON Zonasi")
    P3_2("3.2 Kelola Izin Tambang")
    P3_3("3.3 Pemetaan Lokasi Tambang")
    D3[("Zonasi & Izin/Lokasi Tambang")]

    Administrator -- "Upload GeoJSON" --> P3_1
    Administrator -- "Data WIUP/IUP" --> P3_2
    Administrator -- "Titik Koordinat (Lat/Long)" --> P3_3
    P3_1 --> D3
    P3_2 --> D3
    P3_3 --> D3
```

### P4: Sistem Pelaporan & Moderasi
```mermaid
flowchart LR
    Masyarakat((Masyarakat))
    Administrator(("Administrator"))
    P4_1("4.1 Kirim Laporan")
    P4_2("4.2 Verifikasi Laporan")
    P4_3("4.3 Manajemen Pemblokiran")
    D4[("Laporan & Reporter Terblokir")]

    Masyarakat -- "Form Laporan + Foto" --> P4_1
    P4_1 -- "Cek Status Blokir" --> D4
    P4_1 -- "Simpan Pending" --> D4
    Administrator -- "Perbarui Status (Diterima/Ditolak)" --> P4_2
    P4_2 --> D4
    Administrator -- "Identifikasi IP/Kontak" --> P4_3
    P4_3 --> D4
```

## 4. Diagram Hierarki (Functional Decomposition Diagram)
Diagram ini menunjukkan struktur fungsional sistem dari tingkat tertinggi hingga modul terkecil.

```mermaid
graph TD
    Sistem["Sistem SIG Pertambangan"]

    %% Level 1
    Sistem --> Akses["Manajemen Akses"]
    Sistem --> Master["Data Master"]
    Sistem --> Pemetaan["Operasional Pemetaan"]
    Sistem --> Pelaporan["Pelaporan & Pemantauan"]

    %% Level 2 - Akses
    Akses --> Login["Otentikasi Administrator"]
    Akses --> Pengguna["Pengaturan Pengguna"]

    %% Level 2 - Master
    Master --> Kec["Data Kecamatan"]
    Master --> Type["Kategori Zonasi"]

    %% Level 2 - Pemetaan
    Pemetaan --> Zone["Zonasi GeoJSON"]
    Pemetaan --> Permit["Perizinan WIUP/IUP"]
    Pemetaan --> Loc["Titik Lokasi Tambang"]

    %% Level 2 - Pelaporan
    Pelaporan --> Pengiriman["Pengiriman Laporan Publik"]
    Pelaporan --> Moderasi["Moderasi Administrator"]
    Pelaporan --> Pemblokiran["Manajemen Pemblokiran"]
    Pelaporan --> Peta["Peta Interaktif Publik"]
```

---
**Catatan:**
- Diagram di atas menggunakan sintaks **Mermaid.js**.
- Data spasial disimpan dalam format **GeoJSON** pada tabel `zones` dan koordinat pada tabel `mining_locations`.
- Sistem menggunakan **Filament PHP** sebagai engine utama manajemen data oleh Admin.
