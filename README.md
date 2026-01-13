# Medication Prescribing Web Application

Aplikasi web peresepan obat yang dibangun menggunakan **Laravel 12 Framework** sebagai bagian dari Mini Project Test pada RS Delta Surya. Aplikasi ini memfasilitasi alur kerja antara Dokter (pemeriksaan & resep) dan Apoteker (pembayaran & cetak resi).

## 📋 Fitur Utama

Aplikasi ini menyediakan minimal dua peran pengguna utama, serta peran tambahan **Super Admin** untuk manajemen sistem:

### 1. Dokter

-   **Input Pemeriksaan Pasien:** Mencatat waktu pemeriksaan (untuk kalkulasi harga fluktuatif), tanda-tanda vital (Tinggi, Berat, Systole, Diastole, HR, RR, Suhu), hasil pemeriksaan tulisan bebas, dan upload berkas pendukung.
-   **Peresepan Obat:** Memilih obat dari daftar yang tersedia, dimana obat dan harga diambil melalui API.
-   **Edit Resep:** Mengubah resep sebelum dilayani oleh apoteker.
-   **Validasi:** Semua input divalidasi secara ketat di sisi back-end.

### 2. Apoteker

-   **Layanan Resep:** Melihat dan melayani pembayaran dari resep yang telah dituliskan oleh dokter.
-   **Cetak Resi:** Mencetak resi pembayaran resep (dalam format PDF).

### 3. Super Admin (Fitur Tambahan)

-   **Manajemen User:** Mengelola akun pengguna untuk Dokter dan Apoteker agar dapat mengakses aplikasi.
-   **Master Data Obat:** Melihat daftar obat yang terintegrasi dengan API eksternal (Auth & Resource).

---

## 🛠️ Teknologi

-   **Backend:** PHP, Laravel 12 Framework
-   **Database:** MySQL
-   **Frontend:** Bootstrap 5 (atau Tailwind, sesuaikan dengan preferensi Anda)
-   **PDF Generator:** DomPDF
-   **HTTP Client:** Guzzle (untuk konsumsi API)

---

## ⚙️ Cara Menjalankan Project (Installation)

Ikuti langkah berikut untuk menjalankan project di local environment Anda:

**1. Clone Repository**

```bash
git clone https://github.com/dickyhikam/test-deltasurya.git
cd test-deltasurya
```

**2. Install Dependencies**

```bash
composer install
npm install && npm run build
```

**3. Konfigurasi Environment**

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Buka file `.env` dan lakukan konfigurasi berikut:

A. Konfigurasi Database Sesuaikan dengan database lokal Anda:

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

B. Konfigurasi API Eksternal Isi kredensial berikut untuk akses data obat (Sesuai Guideline Poin 5):

```bash
API_BASE_URL=http://recruitment.rsdeltasurya.com/api/v1
API_EMAIL=email_anda@example.com
API_PASSWORD=08xxxxxxxxxx
```

**4. Setup Aplikasi**

Generate Application Key dan jalankan migrasi database beserta seeder (untuk membuat user default):

```bash
php artisan key:generate
php artisan migrate --seed
```

**5. Jalankan Server**

```bash
php artisan serve
Akses aplikasi melalui browser di: http://127.0.0.1:8000
```

---

## 🔑 Akun Demo (Default)

Gunakan akun berikut untuk login pengujian:

| Role        | Email                | Password |
| ----------- | -------------------- | -------- |
| Dokter      | dokter@example.com   | password |
| Apoteker    | apoteker@example.com | password |
| Super Admin | admin@example.com    | password |
