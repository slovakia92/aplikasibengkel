# ⚡ QUICK START - BENGKELREMINDER

## 🚀 SETUP 5 MENIT

### Step 1: Import Database
```sql
# Di phpMyAdmin atau terminal
mysql -u root -p < bengkel_reminder.sql
```

### Step 2: Konfigurasi Database
Edit `backend/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // sesuai password MySQL Anda
define('DB_NAME', 'bengkel_reminder');
```

### Step 3: Buka Browser
```
http://localhost/BengkelReminder/frontend/index.html
```

### Step 4: Login
```
Email:    admin@bengkel.com
Password: admin123
```

---

## 🎯 5 FITUR UTAMA

| Fitur | Fungsi | Akses |
|-------|--------|-------|
| 📊 Dashboard | Lihat statistik & overview | Menu utama |
| 👥 Pelanggan | Tambah/edit pelanggan | Menu "Pelanggan" |
| 🚗 Kendaraan | Tambah/edit kendaraan | Menu "Kendaraan" |
| 📅 Jadwal | Lihat jadwal servis | Menu "Jadwal Servis" |
| 📨 Log | Lihat riwayat reminder | Menu "Log Reminder" |

---

## 📋 WORKFLOW STANDAR

### 1️⃣ HARI PERTAMA (Setup)
```
Login → Tambah Pelanggan → Tambah Kendaraan → Set Service Date & Interval
```

### 2️⃣ SETIAP HARI (Maintenance)
```
Login → Lihat Dashboard → Check Jadwal Overdue → Check Log Reminder
```

### 3️⃣ SAAT SELESAI SERVICE
```
Edit Kendaraan → Update "Tgl Servis Terakhir" → Sistem auto-hitung jadwal berikutnya
```

---

## 💾 DATABASE SCHEMA (Simple)

```
Admins (Login)
├── Email, Password (bcrypt), Name
│
Customers (Pelanggan)
├── Name, Phone, Email
│
Vehicles (Kendaraan) ← Connected to Customers
├── Vehicle Name, Plate Number, Type (mobil/motor)
├── Last Service Date, Service Interval (days)
│
Reminders (Auto-generated)
├── Vehicle ID, Schedule Date, Status (UPCOMING/SENT/FAILED)
│
Reminder Logs (History)
├── Reminder ID, Status, Channel (WhatsApp/Email), Timestamp
```

---

## 🔐 SECURITY

- ✅ Password hashed dengan **bcrypt**
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS prevention (HTML escape)
- ✅ Session-based authentication

---

## 🆘 COMMON ISSUES

| Error | Solusi |
|-------|--------|
| Blank page | F12 → Check console & network |
| "API Error" | PHP/MySQL tidak running |
| "Email atau password salah" | Database belum di-import |
| "Database connection failed" | Cek config.php kredensial |
| "401 Unauthorized" | Session expired, login ulang |

**Lihat file `TROUBLESHOOTING_LOGIN.md` untuk detail**

---

## 📞 FILE DOKUMENTASI

- `PANDUAN_LOGIN_DAN_PENGGUNAAN.md` - Panduan lengkap user
- `ANALISIS_TEKNIS.md` - Analisis teknis developer
- `TROUBLESHOOTING_LOGIN.md` - Troubleshooting detail
- `README.md` - Dokumentasi original

---

## 🎓 TEKNOLOGI

```
Frontend: HTML5 + CSS + Vanilla JavaScript
Backend: PHP 7.4+ (OOP)
Database: MySQL 5.7+
Auth: PHP Session + Bcrypt
API: REST + JSON
```

---

## 📌 PENTING!

1. **JANGAN LUPA**: Ubah password admin sebelum production
2. **BACKUP DATA**: Database regular
3. **SETUP CRON**: Untuk reminder otomatis (optional)
4. **HTTPS**: Untuk production
5. **DEBUG MODE**: Set ke false di production

---

## 🚀 NEXT STEPS

- [ ] Login dan explore dashboard
- [ ] Tambah 2-3 pelanggan test
- [ ] Tambah kendaraan test
- [ ] Lihat jadwal dan log
- [ ] Setup cron job (optional)
- [ ] Deploy ke production

---

**Selamat menggunakan BengkelReminder! 🎉**

Untuk support lebih lanjut, check file dokumentasi lainnya di folder project.

