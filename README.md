# Mining Sentinel - GIS Pertambangan 🛠️

Mining Sentinel adalah platform Sistem Informasi Geografis (GIS) berbasis web yang dirancang untuk memantau, mendata, dan memetakan lokasi pertambangan. Proyek ini memfokuskan pada pengawasan legalitas tambang dan pelaporan aktivitas tambang ilegal oleh masyarakat.

## 🚀 Fitur Utama

-   **Peta Interaktif (GIS)**: Visualisasi lokasi tambang (Legal/Ilegal) dan area kawasan (Hutan Lindung, Area Tambang, dll) menggunakan Leaflet.js.
-   **Multi-Layer Map**: Dukungan berbagai jenis peta termasuk Google Satellite, Terrain, dan OpenStreetMap.
-   **Pelaporan Masyarakat**: Fitur bagi publik untuk melaporkan aktivitas mencurigakan dengan koordinat GPS otomatis dan unggah bukti foto.
-   **Dashboard Admin (Filament)**: Panel kendali lengkap untuk manajemen data lokasi, izin tambang, jenis kawasan, dan verifikasi laporan masuk.
-   **Sistem Kawasan (Zones)**: Definisi area spasial berbasis GeoJSON yang dapat dikategorikan menurut peruntukannya.

## 💻 Tech Stack

-   **Framework**: [Laravel 12](https://laravel.com)
-   **Admin Panel**: [Filament v3/v4](https://filamentphp.com)
-   **Database**: MySQL / MariaDB
-   **Maps Engine**: [Leaflet.js](https://leafletjs.com)
-   **Styling**: [Tailwind CSS 4.0](https://tailwindcss.com)
-   **Interactivity**: [Alpine.js](https://alpinejs.dev)
-   **Language**: PHP 8.3+

## 🛠️ Instalasi

1.  **Clone Repository**
    ```bash
    git clone https://github.com/username/gis-mine.git
    cd gis-mine
    ```

2.  **Instal Dependensi**
    ```bash
    composer install
    npm install
    ```

3.  **Konfigurasi Environment**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Migrasi & Seed Data**
    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Jalankan Server**
    ```bash
    php artisan serve
    npm run dev
    ```

## 📊 Akun Demo Admin
- **URL**: `/admin`
- **Email**: `admin@mail.com`
- **Password**: `password` (atau sesuai konfigurasi di `DatabaseSeeder`)

---
*Dibuat untuk keperluan monitoring dan pengelolaan data spasial pertambangan.*
