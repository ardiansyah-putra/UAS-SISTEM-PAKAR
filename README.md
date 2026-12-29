# 🩺 Sistem Pakar Diagnosa Penyakit Kulit

Aplikasi web sistem pakar untuk membantu pengguna melakukan diagnosa awal penyakit kulit menggunakan metode **Forward Chaining** berbasis HTML, CSS, JavaScript, PHP (PDO), & MySQL.

## ✨ Fitur Utama

### Pengguna
- **Halaman Konsultasi Interaktif** dengan pemilihan gejala kulit yang dimuat secara dinamis menggunakan `fetch` API (tanpa *reload* halaman).
- **Proses Diagnosa Instan** melalui pencocokan fakta gejala terhadap basis aturan `IF–THEN` pakar di server.
- **Hasil Diagnosa Lengkap** menampilkan penyakit yang teridentifikasi, deskripsi penyakit, serta saran penanganan awal.

### Admin
- **Dashboard Admin** yang menampilkan ringkasan jumlah data penyakit, gejala, dan aturan.
- **Autentikasi Admin** berbasis *session* dan *password hashing* (`password_hash` / `password_verify`).
- **CRUD Penyakit, Gejala, dan Aturan** untuk mengelola basis pengetahuan Forward Chaining secara dinamis.

## 🧠 Metode yang Digunakan

- **Forward Chaining (Penalaran Maju)** — bekerja secara *data-driven* dengan mengevaluasi fakta/gejala yang dipilih pengguna terhadap basis aturan (`IF–THEN`) di tabel `aturan`.
- Sistem ini menggunakan **Forward Chaining murni** (logika biner ada/tidaknya gejala) tanpa bobot *Certainty Factor* (CF).
- Persentase kecocokan (untuk keperluan analisis/simulasi):
  - `Persentase Kecocokan = (Jumlah gejala cocok / Total gejala pada aturan penyakit) × 100%`

## 📊 Basis Pengetahuan (`db_pakar_kulit`)

Data awal pada database `db_pakar_kulit`:
- **3 Penyakit** (`P01` – `P03`):
  - `P01` — Tinea Corporis (Kurap)
  - `P02` — Dermatitis Kontak
  - `P03` — Skabies (Kudis)
- **8 Gejala** (`G01` – `G08`)
- **3 Aturan IF–THEN** (`R1` – `R3`):
  - `R1`: `IF G01 AND G02 AND G03 THEN P01`
  - `R2`: `IF G04 AND G05 THEN P02`
  - `R3`: `IF G06 AND G07 AND G08 THEN P03`

## 📁 Struktur Folder

```text
SISTEM-PAKAR-forward-chaining-kulit/
├── admin/
│   ├── aturan.php        # CRUD relasi IF-THEN Forward Chaining
│   ├── dashboard.php     # Ringkasan jumlah penyakit, gejala, aturan
│   ├── gejala.php        # CRUD data gejala
│   ├── login.php         # Halaman login admin
│   ├── logout.php        # Hapus session admin
│   └── penyakit.php      # CRUD data penyakit
├── api/
│   ├── diagnosa.php      # Mesin inferensi Forward Chaining
│   └── gejala.php        # Endpoint JSON daftar gejala
├── assets/
│   ├── app.js            # Memuat gejala via fetch & mengirim diagnosa
│   └── style.css         # Styling antarmuka
├── config/
│   └── db.php            # Koneksi PDO, helper e(), dan require_admin()
├── database.sql          # Skrip tabel & data awal MySQL (db_pakar_kulit)
└── index.html            # Halaman konsultasi utama

## 🚀 Cara Instalasi (XAMPP)
Salin folder SISTEM-PAKAR-forward-chaining-kulit ke dalam C:\xampp\htdocs\.

Jalankan Apache dan MySQL di XAMPP Control Panel.

Buka phpMyAdmin (http://localhost/phpmyadmin), buat database bernama db_pakar_kulit, lalu Import file database.sql.

Sesuaikan konfigurasi koneksi database di config/db.php jika diperlukan.

Akses aplikasi di browser (pastikan melalui http://localhost/, bukan file:///):

Halaman Pengguna: http://localhost/SISTEM-PAKAR-forward-chaining-kulit/index.html

Halaman Admin: http://localhost/SISTEM-PAKAR-forward-chaining-kulit/admin/login.php

Akun Admin Default:

Username: admin

Password awal: admin123 (atau password_baru jika sudah di-update melalui hash)

## 👥 Penyusun
Ardiansyah Putra — (2405101046)
Zendhy Artemisya — (2405101030)

Dosen Pengampu: (Yessi Yunitasari)

## 📊 Referensi
Zulkhairani. (2024). Sistem Pakar Mendeteksi Penyakit Kulit Menggunakan Metode Forward Chaining di RS HAMS Kisaran. Jurnal Minfo Polgan, 13(2), 1858–1865. https://doi.org/10.33395/jmp.v13i2.14287
