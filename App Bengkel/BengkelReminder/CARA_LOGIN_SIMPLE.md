# 🎯 CARA LOGIN APLIKASI BENGKELREMINDER - SIMPLE VERSION

## Akun Login

```
📧 Email:    admin@bengkel.com
🔑 Password: admin123
```

**⚠️ INGAT:** Email dan password besar-kecil hurufnya penting (case-sensitive)!

---

## Setup Yang Diperlukan (HARUS DIKERJAKAN DULU!)

### 1. Buat Database
```
1. Buka phpMyAdmin di browser: http://localhost/phpmyadmin
2. Klik tombol "Import"
3. Pilih file: bengkel_reminder.sql
4. Klik "Go"
5. Tunggu sampai selesai
```

**Atau via terminal:**
```bash
mysql -u root -p < bengkel_reminder.sql
```

### 2. Edit Konfigurasi Database
```
Buka file: backend/config.php

Cari bagian ini:
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bengkel_reminder');

Sesuaikan dengan pengaturan MySQL Anda:
- DB_HOST: biasanya 'localhost'
- DB_USER: biasanya 'root'
- DB_PASS: password MySQL Anda (kosong kalau tidak ada password)
- DB_NAME: harus 'bengkel_reminder'
```

### 3. Pastikan Server Berjalan
```
Buka XAMPP Control Panel:

✅ Apache: KLIK "START" (harus Running)
✅ MySQL: KLIK "START" (harus Running)
```

---

## Langkah Login

### 1. Buka Browser
```
Ketik di address bar:
http://localhost/BengkelReminder/frontend/index.html
```

### 2. Lihat Form Login
```
Akan muncul form dengan 2 field:
- Email
- Password
```

### 3. Masukkan Akun Demo
```
Email:    admin@bengkel.com (TEPAT PERSIS!)
Password: admin123 (TEPAT PERSIS!)
```

### 4. Klik Tombol "Masuk"
```
Browser akan:
✅ Loading (ada icon ⏳)
✅ Jika berhasil → Redirect ke Dashboard
❌ Jika gagal → Muncul pesan error (LIHAT TROUBLESHOOTING)
```

---

## Jika Login Gagal - Cek Ini

### ❌ Error: "API Error" atau "Failed to fetch"
```
KEMUNGKINAN: PHP/MySQL tidak berjalan

SOLUSI:
1. Buka XAMPP Control Panel
2. Pastikan Apache & MySQL "Running" (warna hijau)
3. Jika tidak running, klik "Start"
4. Tunggu 5 detik
5. Refresh browser (F5)
6. Coba login lagi
```

### ❌ Error: "Email atau password salah"
```
KEMUNGKINAN: Database belum di-import atau email/password salah

SOLUSI:
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Cari database bernama "bengkel_reminder"
3. Jika tidak ada:
   - Import file bengkel_reminder.sql
   - (Lihat Step 1 di Setup)
4. Pastikan email & password EXACT: admin@bengkel.com / admin123
   - Jangan ada typo!
   - Jangan ada spasi!
```

### ❌ Error: "Database connection failed" atau Blank Page
```
KEMUNGKINAN: config.php salah konfigurasi

SOLUSI:
1. Buka file: backend/config.php
2. Periksa:
   - DB_HOST: localhost
   - DB_USER: root
   - DB_PASS: (sesuai password MySQL)
   - DB_NAME: bengkel_reminder
3. Pastikan EXACT sesuai setup MySQL Anda
4. Save file
5. Refresh browser
```

### ❌ Muncul Halaman Putih / Tidak Ada Form Login
```
KEMUNGKINAN: Browser cache atau path salah

SOLUSI:
1. Clear browser cache (Ctrl+Shift+Delete)
2. Pastikan URL benar: http://localhost/BengkelReminder/frontend/index.html
3. Gunakan browser Chrome/Firefox terbaru
4. Buka F12 → Console tab → lihat ada error?
```

---

## Setelah Login Berhasil

### Menu Utama Aplikasi
```
1️⃣ DASHBOARD
   - Lihat statistik total pelanggan, kendaraan, reminder
   - Lihat jadwal servis mendatang
   - Lihat servis yang sudah overdue (lewat jadwal)

2️⃣ PELANGGAN (👥)
   - Tambah pelanggan baru
   - Edit data pelanggan
   - Hapus pelanggan
   - Isi: Nama, No WhatsApp, Email

3️⃣ KENDARAAN (🚗)
   - Tambah kendaraan per pelanggan
   - Edit kendaraan
   - Hapus kendaraan
   - Isi: Nama, No Polisi, Jenis (mobil/motor), Tanggal Servis, Interval

4️⃣ JADWAL SERVIS (📅)
   - Lihat jadwal servis yang akan datang (7 hari ke depan)
   - Lihat jadwal yang sudah overdue (lewat waktu)

5️⃣ LOG REMINDER (📨)
   - Lihat riwayat reminder yang dikirim
   - Filter berdasarkan status (Terkirim/Gagal/Menunggu)
   - Lihat channel yang digunakan (WhatsApp/Email)
```

### Quick Tutorial

**TAMBAH PELANGGAN:**
```
1. Klik menu "PELANGGAN"
2. Klik tombol "+ Tambah Pelanggan"
3. Isi form:
   - Nama: John Doe
   - No WhatsApp: 081234567890
   - Email: john@email.com
4. Klik "Simpan"
```

**TAMBAH KENDARAAN:**
```
1. Klik menu "KENDARAAN"
2. Klik tombol "+ Tambah Kendaraan"
3. Isi form:
   - Pilih Pelanggan: (pilih dari dropdown)
   - Nama Kendaraan: Honda Civic
   - No Polisi: B 1234 ABC
   - Jenis: mobil
   - Tgl Servis Terakhir: 2024-01-15
   - Interval Servis: 30 (hari)
4. Klik "Simpan"
5. Sistem otomatis akan hitung jadwal servis berikutnya:
   - Jadwal = Tgl Servis + Interval = 2024-01-15 + 30 hari = 2024-02-14
```

**LIHAT JADWAL SERVIS:**
```
1. Klik menu "JADWAL SERVIS"
2. Ada 2 tab:
   - MENDATANG: Servis 7 hari ke depan
   - OVERDUE: Servis yang sudah lewat
3. Lihat informasi & hubungi pelanggan
```

**LIHAT LOG REMINDER:**
```
1. Klik menu "LOG REMINDER"
2. Ada filter status:
   - SEMUA: Lihat semua reminder
   - TERKIRIM: Reminder berhasil dikirim ✅
   - GAGAL: Reminder gagal ❌
   - MENUNGGU: Belum dikirim ⏳
3. Lihat channel yang digunakan (WhatsApp atau Email)
```

---

## Tips Penting

```
✅ Password default cukup untuk test
   TAPI untuk production, HARUS ganti password yang lebih kuat!

✅ Backup data regular
   Database bisa hilang kapan saja!

✅ Untuk reminder otomatis
   Perlu setup cron job (advanced)
   Lihat file QUICK_START.md untuk info lebih

✅ Jika ingin ubah password admin
   Hubungi developer atau edit database secara manual
```

---

## File Dokumentasi Lengkap

Jika ingin tahu lebih detail:
- `QUICK_START.md` - Setup cepat
- `PANDUAN_LOGIN_DAN_PENGGUNAAN.md` - User guide lengkap
- `TROUBLESHOOTING_LOGIN.md` - Troubleshooting lengkap
- `ANALISIS_TEKNIS.md` - Untuk programmer/developer
- `CHECKLIST_IMPLEMENTASI.md` - Implementasi checklist

---

## Checklist Login (Copy-Paste)

Sebelum login, pastikan:

- [ ] XAMPP Apache running (warna hijau)
- [ ] XAMPP MySQL running (warna hijau)
- [ ] Database bengkel_reminder sudah di-import (phpMyAdmin)
- [ ] backend/config.php sudah benar
- [ ] Buka URL: http://localhost/BengkelReminder/frontend/index.html
- [ ] Masukkan: admin@bengkel.com / admin123
- [ ] Klik "Masuk"
- [ ] Tunggu redirect ke Dashboard

---

## Semua File Penting

```
BengkelReminder/
├── frontend/
│   └── index.html ← LOGIN PAGE (buka ini)
├── backend/
│   └── config.php ← EDIT KONFIGURASI DATABASE DI SINI
├── bengkel_reminder.sql ← IMPORT DATABASE (phpMyAdmin)
│
├── QUICK_START.md ← Baca ini dulu
├── PANDUAN_LOGIN_DAN_PENGGUNAAN.md ← User guide lengkap
├── TROUBLESHOOTING_LOGIN.md ← Jika ada masalah
├── ANALISIS_TEKNIS.md ← Untuk developer
├── README.md ← Dokumentasi original
└── ... (file lainnya)
```

---

## Kontak Support

Jika ada error atau masalah:
1. Baca file `TROUBLESHOOTING_LOGIN.md`
2. Cek checklist di atas
3. Screenshot error + baca error message di browser
4. Hubungi developer

---

**GOOD LUCK! 🚀**

Aplikasi siap digunakan setelah login berhasil!

