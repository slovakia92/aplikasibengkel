# BengkelReminder - Sistem Pengingat Jadwal Servis Kendaraan

Aplikasi web lengkap untuk mengelola jadwal servis kendaraan pelanggan bengkel dengan sistem reminder otomatis via WhatsApp dan Email.

## 📋 Fitur Utama

### 1. Dashboard Admin
- Melihat statistik: Total pelanggan, total kendaraan, reminder terkirim, reminder gagal
- Melihat jadwal servis mendatang (7 hari ke depan)
- Melihat servis yang sudah lewat (overdue)
- Interface yang user-friendly dan responsif

### 2. Manajemen Pelanggan
- Tambah pelanggan baru (nama, nomor WhatsApp, email)
- Edit data pelanggan
- Hapus pelanggan
- Lihat daftar semua pelanggan

### 3. Manajemen Kendaraan
- Tambah kendaraan per pelanggan
- Data: nama, nomor polisi, jenis (mobil/motor), tanggal servis terakhir, interval servis
- Edit kendaraan
- Hapus kendaraan
- Lihat semua kendaraan dengan informasi jadwal servis berikutnya

### 4. Jadwal Servis
- Lihat jadwal servis mendatang dalam 7 hari
- Lihat servis yang sudah lewat (overdue)
- Informasi detail: nama kendaraan, pelanggan, nomor polisi, tanggal servis

### 5. Log Reminder
- Lihat riwayat pengiriman reminder
- Filter berdasarkan status: Terkirim, Gagal, Menunggu
- Lihat tipe notifikasi yang dikirim (WhatsApp/Email)
- Pagination untuk navigasi data

### 6. Sistem Reminder Otomatis
- Cek jadwal servis setiap hari
- Kirim notifikasi WhatsApp otomatis
- Kirim notifikasi Email otomatis
- Catat status pengiriman reminder

## 🛠️ Teknologi yang Digunakan

### Frontend
- **HTML5** - Struktur halaman
- **CSS** - TailwindCSS untuk styling responsif
- **JavaScript Vanilla** - Interaksi tanpa framework
- **Fetch API** - Komunikasi dengan backend

### Backend
- **PHP Native** - Tanpa framework, modular dan clean code
- **MySQL** - Database relasional
- **Session Management** - Autentikasi admin

## 📁 Struktur Folder

```
BengkelReminder/
├── frontend/
│   ├── index.html                 # Login page
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css          # Semua styling
│   │   └── js/
│   │       └── utils.js           # API client & utilities
│   └── pages/
│       ├── dashboard.html         # Dashboard
│       ├── customers.html         # Manajemen pelanggan
│       ├── vehicles.html          # Manajemen kendaraan
│       ├── schedule.html          # Jadwal servis
│       └── reminders.html         # Log reminder
├── backend/
│   ├── config.php                 # Konfigurasi database & app
│   ├── reminder_scheduler.php     # Cron job scheduler
│   ├── includes/
│   │   ├── helpers.php            # Database & utility functions
│   │   └── notification.php       # Email & WhatsApp functions
│   └── api/
│       ├── auth.php               # Login/logout
│       ├── customers.php          # CRUD customers
│       ├── vehicles.php           # CRUD vehicles
│       ├── dashboard.php          # Dashboard data
│       └── reminders.php          # Reminders data
├── bengkel_reminder.sql           # Database schema
├── README.md                       # Dokumentasi
└── logs/                           # Log files (otomatis dibuat)
```

## 🚀 Cara Install & Setup

### Prasyarat
- PHP 7.4+
- MySQL 5.7+
- Web Server (Apache/Nginx)
- Akses ke cPanel atau terminal

### Langkah-langkah Instalasi

#### 1. Download & Extract Project
```bash
# Extract file ke folder project Anda
# Misal: /var/www/html/BengkelReminder
```

#### 2. Setup Database

**Cara 1: Menggunakan phpmyadmin**
1. Buka phpmyadmin (http://localhost/phpmyadmin)
2. Buat database baru bernama `bengkel_reminder`
3. Pilih database yang baru dibuat
4. Klik tab "Import"
5. Pilih file `bengkel_reminder.sql`
6. Klik "Go"

**Cara 2: Menggunakan MySQL Command**
```bash
mysql -u root -p < bengkel_reminder.sql
```

#### 3. Setup Konfigurasi Database

Edit file `backend/config.php`:
```php
define('DB_HOST', 'localhost');        // Host database
define('DB_USER', 'root');             // Username MySQL
define('DB_PASS', '');                 // Password MySQL
define('DB_NAME', 'bengkel_reminder'); // Nama database
define('DB_PORT', 3306);               // Port MySQL
```

#### 4. Setup Konfigurasi Email (Opsional)

Edit file `backend/config.php` bagian email:
```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');  // Gunakan App Password, bukan password biasa
```

#### 5. Setup WhatsApp API (Opsional)

Edit file `backend/config.php`:
```php
define('WHATSAPP_API_KEY', 'your-api-key');
define('WHATSAPP_API_URL', 'https://api.whatsapp.com/send');
```

Saat ini menggunakan placeholder. Untuk production, gunakan:
- Twilio WhatsApp API
- WhatsApp Business API
- atau layanan penyedia WhatsApp lainnya

#### 6. Setup Folder Logs

```bash
mkdir logs
chmod 755 logs
```

#### 7. Jalankan Aplikasi

```
http://localhost/BengkelReminder/frontend/index.html
atau
http://your-domain/BengkelReminder/frontend/index.html
```

## 🔐 Akun Demo

```
Email:    admin@bengkel.com
Password: admin123
```

⚠️ **PENTING**: Ubah password setelah login pertama kali di production!

## ⏰ Setup Automatic Reminder (Cron Job)

Reminder akan berjalan otomatis jika Anda setup cron job.

### Linux/Unix (via Crontab)

```bash
# Edit crontab
crontab -e

# Tambahkan baris ini untuk menjalankan reminder setiap hari jam 08:00
0 8 * * * /usr/bin/php /home/user/public_html/BengkelReminder/backend/reminder_scheduler.php

# Atau untuk menjalankan setiap jam
0 * * * * /usr/bin/php /home/user/public_html/BengkelReminder/backend/reminder_scheduler.php
```

### Windows (via Task Scheduler)

1. Buka Task Scheduler
2. Create Basic Task
3. Set trigger: Daily at 08:00
4. Set action: Start a program
5. Program: `C:\xampp\php\php.exe`
6. Arguments: `C:\xampp\htdocs\BengkelReminder\backend\reminder_scheduler.php`

### cPanel

1. Login ke cPanel
2. Cari "Cron Jobs"
3. Tambah cron job baru
4. Common Settings: Every day
5. Command: `/usr/bin/php /home/username/public_html/BengkelReminder/backend/reminder_scheduler.php`

## 📖 Panduan Penggunaan

### Login
1. Buka halaman login
2. Masukkan email dan password
3. Klik "Masuk"

### Tambah Pelanggan
1. Klik menu "Pelanggan"
2. Klik tombol "+ Tambah Pelanggan"
3. Isi form dengan data pelanggan
4. Klik "Simpan"

### Tambah Kendaraan
1. Klik menu "Kendaraan"
2. Klik tombol "+ Tambah Kendaraan"
3. Pilih pelanggan
4. Isi data kendaraan:
   - Nama kendaraan
   - Nomor polisi
   - Jenis (mobil/motor)
   - Tanggal servis terakhir
   - Interval servis (dalam hari)
5. Klik "Simpan"

### Lihat Jadwal Servis
1. Klik menu "Jadwal Servis"
2. Lihat jadwal yang akan datang dan yang sudah lewat

### Lihat Log Reminder
1. Klik menu "Log Reminder"
2. Filter berdasarkan status jika diperlukan
3. Lihat riwayat pengiriman reminder

## 🔧 API Reference

Semua API menggunakan format JSON dan memerlukan autentikasi (session).

### Authentication

**Login**
```
POST /backend/api/auth.php
{
    "action": "login",
    "email": "admin@bengkel.com",
    "password": "admin123"
}
```

**Logout**
```
POST /backend/api/auth.php
{
    "action": "logout"
}
```

### Customers

**Get All Customers**
```
GET /backend/api/customers.php
```

**Add Customer**
```
POST /backend/api/customers.php
{
    "action": "add",
    "name": "Nama Pelanggan",
    "phone": "081234567890",
    "email": "pelanggan@email.com"
}
```

**Edit Customer**
```
POST /backend/api/customers.php
{
    "action": "edit",
    "id": 1,
    "name": "Nama Baru",
    "phone": "081234567890",
    "email": "email@baru.com"
}
```

**Delete Customer**
```
POST /backend/api/customers.php
{
    "action": "delete",
    "id": 1
}
```

### Vehicles

**Get All Vehicles**
```
GET /backend/api/vehicles.php
```

**Get Vehicles by Customer**
```
GET /backend/api/vehicles.php?customer_id=1
```

**Add Vehicle**
```
POST /backend/api/vehicles.php
{
    "action": "add",
    "customer_id": 1,
    "vehicle_name": "Honda Civic",
    "plate_number": "B 1234 ABC",
    "type": "mobil",
    "last_service_date": "2024-01-15",
    "service_interval_days": 30
}
```

**Edit Vehicle**
```
POST /backend/api/vehicles.php
{
    "action": "edit",
    "id": 1,
    "vehicle_name": "Honda Civic",
    "plate_number": "B 1234 ABC",
    "type": "mobil",
    "last_service_date": "2024-02-15",
    "service_interval_days": 30
}
```

**Delete Vehicle**
```
POST /backend/api/vehicles.php
{
    "action": "delete",
    "id": 1
}
```

### Dashboard

**Get Dashboard Data**
```
GET /backend/api/dashboard.php

Response:
{
    "statistics": {
        "total_customers": 10,
        "total_vehicles": 15,
        "reminders_sent": 50,
        "reminders_failed": 5
    },
    "upcoming_services": [...],
    "overdue_services": [...]
}
```

### Reminders

**Get Reminders**
```
GET /backend/api/reminders.php?limit=50&offset=0
```

## 🐛 Troubleshooting

### Error: Cannot connect to database
**Solusi:**
- Pastikan MySQL service berjalan
- Periksa kredensial di `backend/config.php`
- Pastikan database sudah dibuat

### Error: API not found
**Solusi:**
- Pastikan URL path benar
- Periksa struktur folder backend/api
- Pastikan file API ada

### Email/WhatsApp tidak terkirim
**Solusi:**
- Pastikan konfigurasi SMTP sudah benar
- Untuk Gmail: gunakan App Password, bukan password biasa
- Untuk WhatsApp: setup API key dan URL yang benar
- Lihat file log di folder `logs/`

### Reminder tidak berjalan otomatis
**Solusi:**
- Setup cron job atau task scheduler
- Pastikan PHP executable path benar
- Cek log files untuk error messages

## 📝 Log Files

Log files disimpan di folder `logs/` dengan format:
```
reminder_scheduler_YYYY-MM-DD.log
```

Contoh isi log:
```
[2024-01-15 08:00:05] === Reminder Scheduler Started ===
[2024-01-15 08:00:05] Processing vehicle: B 1234 ABC for customer John Doe
[2024-01-15 08:00:06] ✓ WhatsApp sent to 081234567890
[2024-01-15 08:00:07] ✓ Email sent to john@email.com
[2024-01-15 08:00:07] Processed 1 reminders for today
[2024-01-15 08:00:07] === Reminder Scheduler Completed ===
```

## 🔒 Security Tips

1. **Change Default Password**
   - Login pertama kali
   - Ubah password admin

2. **Use HTTPS**
   - Setup SSL certificate
   - Redirect HTTP ke HTTPS

3. **Database Backup**
   - Backup database regularly
   - Gunakan cPanel backup feature

4. **Update PHP**
   - Gunakan PHP 7.4+
   - Selalu update ke versi terbaru

5. **Folder Permissions**
   - Set folder permissions ke 755
   - Set file permissions ke 644

## 📞 Support

Untuk pertanyaan atau masalah, silakan:
1. Cek file log
2. Periksa troubleshooting section
3. Hubungi support/developer

## 📄 Lisensi

Aplikasi ini dibuat untuk penggunaan internal bengkel.
Silakan gunakan dan modifikasi sesuai kebutuhan.

## 🎉 Fitur Future

- [ ] Dashboard dengan chart/graph
- [ ] Export data ke Excel/PDF
- [ ] Multi-admin management
- [ ] SMS notification via Twilio
- [ ] Mobile app (React Native)
- [ ] Integration dengan WhatsApp Business API
- [ ] Integration dengan payment gateway
- [ ] Customer portal/app
- [ ] Automated invoice generation

---

**Version:** 1.0.0  
**Last Updated:** November 2024  
**Author:** Bengkel System Dev
