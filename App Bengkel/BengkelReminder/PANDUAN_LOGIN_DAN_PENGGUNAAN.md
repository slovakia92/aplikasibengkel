# 📘 PANDUAN LOGIN & PENGGUNAAN APLIKASI BENGKELREMINDER

## 🔐 AKUN LOGIN DEFAULT

Aplikasi ini sudah memiliki akun demo yang siap digunakan:

```
Email:    admin@bengkel.com
Password: admin123
```

---

## 🚀 CARA LOGIN

### Langkah 1: Buka Aplikasi
1. Pastikan PHP server sudah running (XAMPP, WAMP, atau sejenisnya)
2. Buka browser dan navigasi ke:
   ```
   http://localhost/BengkelReminder/frontend/index.html
   ```
   atau sesuai URL lokal Anda

### Langkah 2: Masukkan Kredensial
1. Masukkan **Email**: `admin@bengkel.com`
2. Masukkan **Password**: `admin123`
3. Klik tombol **"Masuk"**

### Langkah 3: Tunggu Proses Login
- Sistem akan memvalidasi email dan password
- Jika berhasil, Anda akan diarahkan ke **Dashboard**
- Jika gagal, akan muncul pesan error (periksa email/password)

---

## ⚙️ SETUP AWAL (PENTING!)

Sebelum login, pastikan:

### 1. Database Sudah Dibuat
```bash
# Buka phpMyAdmin atau terminal
mysql -u root -p < bengkel_reminder.sql
```

Database akan otomatis membuat:
- ✅ Tabel `admins` dengan akun default
- ✅ Tabel `customers` (pelanggan)
- ✅ Tabel `vehicles` (kendaraan)
- ✅ Tabel `reminders` (jadwal reminder)
- ✅ Tabel `reminder_logs` (history pengiriman)

### 2. Konfigurasi Database (`backend/config.php`)
```php
define('DB_HOST', 'localhost');    // Alamat MySQL
define('DB_USER', 'root');         // Username MySQL
define('DB_PASS', '');             // Password MySQL (kosong jika default)
define('DB_NAME', 'bengkel_reminder');
define('DB_PORT', 3306);
```

### 3. Pastikan Struktur Folder Benar
```
BengkelReminder/
├── backend/
│   ├── config.php ✅
│   ├── api/
│   │   ├── auth.php ✅
│   │   └── ...
│   └── includes/
│       └── helpers.php ✅
└── frontend/
    ├── index.html ✅ (halaman login)
    └── pages/
        └── dashboard.html ✅
```

---

## 🎯 SETELAH LOGIN - FITUR UTAMA

Setelah login berhasil, Anda akan masuk ke **Dashboard** dengan menu berikut:

### 1. 📊 DASHBOARD
**Fungsi**: Melihat overview/statistik keseluruhan
- **Total Pelanggan**: Berapa banyak pelanggan terdaftar
- **Total Kendaraan**: Berapa banyak kendaraan terdaftar
- **Reminder Terkirim**: Berapa banyak reminder yang sukses dikirim
- **Reminder Gagal**: Berapa banyak reminder yang gagal
- **Jadwal Servis Mendatang**: Daftar servis 7 hari ke depan
- **Servis Overdue**: Daftar servis yang sudah lewat waktu

### 2. 👥 PELANGGAN
**Fungsi**: Mengelola data pelanggan bengkel

#### Tambah Pelanggan:
1. Klik tombol "+ Tambah Pelanggan"
2. Isi form:
   - **Nama**: Nama pemilik kendaraan
   - **No. WhatsApp**: Nomor WA untuk reminder (format: 0812xxxx atau +6281xxxx)
   - **Email**: Email untuk notifikasi
3. Klik "Simpan"

#### Edit Pelanggan:
1. Klik ikon edit (✏️) pada baris pelanggan
2. Ubah data yang diperlukan
3. Klik "Simpan"

#### Hapus Pelanggan:
1. Klik ikon hapus (🗑️) pada baris pelanggan
2. Konfirmasi penghapusan
3. Semua kendaraan pelanggan juga akan terhapus

### 3. 🚗 KENDARAAN
**Fungsi**: Mengelola data kendaraan pelanggan

#### Tambah Kendaraan:
1. Klik tombol "+ Tambah Kendaraan"
2. Isi form:
   - **Pilih Pelanggan**: Pilih dari dropdown
   - **Nama Kendaraan**: Contoh: "Honda Civic", "Beat 110"
   - **No. Polisi**: Contoh: "B 1234 ABC"
   - **Jenis**: Pilih "Mobil" atau "Motor"
   - **Tgl Servis Terakhir**: Kapan kendaraan terakhir di-service
   - **Interval Servis**: Berapa hari sekali harus di-service (misal: 30 hari, 60 hari)
3. Klik "Simpan"

**Contoh pengaturan interval:**
- Service ringan: 30 hari
- Service berkala: 60 hari
- Service besar: 180 hari

Setelah disimpan, sistem akan **otomatis menghitung jadwal servis berikutnya**.

#### Lihat Jadwal Servis:
1. Di halaman Kendaraan, Anda bisa melihat kolom "Jadwal Servis Berikutnya"
2. Misal: Jika servis terakhir 2024-01-15 dan interval 30 hari → Jadwal berikutnya 2024-02-14

### 4. 📅 JADWAL SERVIS
**Fungsi**: Lihat jadwal servis mendatang dan yang sudah lewat

#### Jadwal Mendatang (7 hari ke depan):
1. Klik menu "Jadwal Servis"
2. Lihat tab "Mendatang"
3. Daftar servis yang akan datang dalam 7 hari berikutnya

#### Servis Overdue (Sudah Lewat):
1. Klik tab "Overdue"
2. Daftar servis yang sudah lewat waktu (belum di-service)
3. Prioritaskan servis ini terlebih dahulu

**Info yang ditampilkan:**
- Nama pelanggan
- Kendaraan & No. Polisi
- Jadwal servis yang dijadwalkan
- Berapa hari sudah terlambat (jika overdue)

### 5. 📨 LOG REMINDER
**Fungsi**: Lihat history pengiriman reminder (WhatsApp & Email)

#### Filter Status:
1. Klik dropdown "Filter Status"
2. Pilih:
   - **Semua**: Tampilkan semua reminder
   - **Terkirim**: Reminder yang berhasil dikirim
   - **Gagal**: Reminder yang gagal terkirim
   - **Menunggu**: Reminder yang belum dikirim

#### Info yang ditampilkan:
- Nama pelanggan
- Kendaraan & No. Polisi
- Tanggal reminder dijadwalkan
- Status pengiriman (Terkirim ✅ / Gagal ❌ / Menunggu ⏳)
- Channel yang digunakan (WhatsApp atau Email)
- Waktu pengiriman

---

## 🔄 WORKFLOW PENGGUNAAN NORMAL

### Hari Pertama (Setup Awal):
```
1. Login dengan akun admin@bengkel.com / admin123
2. Ke menu "Pelanggan" → Tambah pelanggan (bisa satu atau lebih)
3. Ke menu "Kendaraan" → Tambah kendaraan untuk setiap pelanggan
4. Atur tanggal servis terakhir dan interval
```

### Setiap Hari (Rutin):
```
1. Login ke Dashboard
2. Lihat jadwal servis mendatang (7 hari)
3. Lihat servis overdue (yang sudah lewat)
4. Hubungi pelanggan untuk reminder manual
5. Lihat Log Reminder untuk status pengiriman otomatis
```

### Saat Pelanggan Selesai Service:
```
1. Go to menu "Kendaraan"
2. Klik edit kendaraan
3. Update "Tgl Servis Terakhir" dengan hari ini
4. Sistem akan otomatis hitung jadwal berikutnya
```

---

## 🐛 TROUBLESHOOTING LOGIN

### ❌ Error: "API Error" atau Blank Page
**Penyebab**: PHP server tidak berjalan atau path salah

**Solusi:**
1. Pastikan XAMPP/WAMP sudah running
2. Pastikan MySQL service aktif
3. Periksa URL benar: `http://localhost/BengkelReminder/frontend/index.html`
4. Buka Browser DevTools (F12) → Console untuk lihat error detail

### ❌ Error: "Database connection failed"
**Penyebab**: Database belum dibuat atau kredensial salah

**Solusi:**
1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Import file `bengkel_reminder.sql`
3. Periksa kredensial di `backend/config.php`
4. Pastikan MySQL running

### ❌ Error: "Email atau password salah"
**Penyebab**: Akun tidak ada atau password salah

**Solusi:**
1. Pastikan gunakan: `admin@bengkel.com` (tepat persis)
2. Password: `admin123` (case sensitive)
3. Database sudah di-import (akun default ada di database)

### ❌ Session expired setelah beberapa waktu
**Penyebab**: PHP session timeout (normal)

**Solusi:**
1. Login kembali dengan akun yang sama
2. Atau edit `backend/config.php` untuk tambah session timeout

---

## 🔒 KEAMANAN

### ⚠️ JANGAN LUPA:
1. **Ubah password default** setelah login pertama:
   - Edit file `backend/config.php` atau
   - Buat fitur change password (feature future)
2. **Jangan share akun admin** ke semua orang
3. **Backup database regularly** untuk keamanan data
4. **Gunakan HTTPS** jika deploy ke production
5. **Ubah APP_URL** di `backend/config.php` sesuai domain Anda

---

## 💡 TIPS & TRICK

### Membaca Jadwal Servis Berikutnya:
```
Formula: Tgl Servis Terakhir + Interval Servis = Jadwal Servis Berikutnya

Contoh:
- Tgl Servis: 2024-01-15
- Interval: 30 hari
- Jadwal Berikutnya: 2024-02-14 (tgl + 30 hari)
```

### Optimal Pengaturan Interval:
```
Motor:
- Service ringan: 30 hari (ganti oli)
- Service berkala: 60 hari

Mobil:
- Service ringan: 45 hari (ganti oli)
- Service berkala: 90 hari
```

### Menggunakan Dashboard:
- Buka Dashboard setiap pagi untuk lihat servis hari itu
- Prioritaskan overdue services
- Monitor reminder yang gagal di Log Reminder

---

## 📱 API ENDPOINTS (Developer Reference)

Jika ingin custom atau integrate dengan aplikasi lain:

### Login
```
POST /backend/api/auth.php
Body: {
    "action": "login",
    "email": "admin@bengkel.com",
    "password": "admin123"
}
```

### Get All Customers
```
GET /backend/api/customers.php
```

### Get All Vehicles
```
GET /backend/api/vehicles.php
```

### Get Dashboard Data
```
GET /backend/api/dashboard.php
```

### Get Reminders
```
GET /backend/api/reminders.php?limit=50&offset=0
```

---

## 🎓 VIDEO TUTORIAL (Opsional)

Untuk lebih mudah, buat video tutorial dengan langkah-langkah di atas.

---

## 📞 FAQ (Frequently Asked Questions)

**Q: Berapa maksimal pelanggan yang bisa ditambah?**
A: Unlimited, tergantung kapasitas database server Anda.

**Q: Apakah reminder otomatis terkirim setiap hari?**
A: Ya, jika Anda setup cron job. Lihat README.md untuk setup.

**Q: Bisa ganti password admin?**
A: Saat ini belum ada fitur change password. Harus edit database secara manual atau hubungi developer.

**Q: Apakah data aman?**
A: Data disimpan di database MySQL yang secure. Pastikan backup regular.

**Q: Bisa akses dari mobile?**
A: Ya, karena responsive. Buka URL yang sama dari mobile browser.

---

## 🚀 NEXT STEPS

1. ✅ Login dengan akun default
2. ✅ Tambah 1-2 pelanggan untuk testing
3. ✅ Tambah kendaraan untuk pelanggan
4. ✅ Test lihat dashboard dan jadwal
5. ✅ Explore semua menu
6. ✅ Setup cron job untuk reminder otomatis (optional)
7. ✅ Ubah password admin untuk production
8. ✅ Deploy ke server/hosting

---

**Version:** 1.0.0  
**Last Updated:** November 2024  
**Created for:** BengkelReminder Application

