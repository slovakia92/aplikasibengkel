# ✅ CHECKLIST IMPLEMENTASI BENGKELREMINDER

## 🔧 PRE-REQUISITE CHECKLIST

### Instalasi Software
- [ ] PHP 7.4+ sudah install
- [ ] MySQL 5.7+ sudah install  
- [ ] Web Server (Apache/Nginx) sudah install
- [ ] phpMyAdmin sudah tersedia (http://localhost/phpmyadmin)

### Konfigurasi Environment
- [ ] MySQL service running
- [ ] Apache/Web Server service running
- [ ] PHP module MySQL sudah enable
- [ ] Project folder di path yang benar (C:\xampp\htdocs atau sesuai setup Anda)

---

## 📁 FILE STRUCTURE VERIFICATION

Pastikan struktur folder benar:

```
BengkelReminder/
├── ✅ backend/
│   ├── ✅ config.php
│   ├── ✅ reminder_scheduler.php
│   ├── ✅ api/
│   │   ├── ✅ auth.php
│   │   ├── ✅ customers.php
│   │   ├── ✅ vehicles.php
│   │   ├── ✅ dashboard.php
│   │   └── ✅ reminders.php
│   └── ✅ includes/
│       ├── ✅ helpers.php
│       └── ✅ notification.php
├── ✅ frontend/
│   ├── ✅ index.html (Login page)
│   ├── ✅ assets/
│   │   ├── ✅ css/
│   │   │   └── ✅ style.css
│   │   └── ✅ js/
│   │       └── ✅ utils.js
│   └── ✅ pages/
│       ├── ✅ dashboard.html
│       ├── ✅ customers.html
│       ├── ✅ vehicles.html
│       ├── ✅ schedule.html
│       └── ✅ reminders.html
├── ✅ bengkel_reminder.sql
├── ✅ README.md
└── ✅ logs/ (Create if not exists)
```

**ACTION:** Verify semua file ada dan tidak corrupted

---

## 🗄️ DATABASE SETUP

### Import Database Schema

- [ ] Buka phpMyAdmin: http://localhost/phpmyadmin
- [ ] Create database baru bernama `bengkel_reminder` (atau gunakan existing)
- [ ] Select database `bengkel_reminder`
- [ ] Go to "Import" tab
- [ ] Upload file `bengkel_reminder.sql`
- [ ] Click "Go"
- [ ] Verifikasi: Tabel `admins`, `customers`, `vehicles`, `reminders` sudah ada

**Verify dengan query:**
```sql
-- Check database
SELECT DATABASE();

-- Check tables
SHOW TABLES;

-- Check admin account
SELECT * FROM admins;
-- Expected: 1 row dengan email admin@bengkel.com
```

---

## ⚙️ BACKEND CONFIGURATION

### 1. Edit backend/config.php

- [ ] Open file: `backend/config.php`
- [ ] Update DB_HOST (biasanya: localhost)
- [ ] Update DB_USER (biasanya: root)
- [ ] Update DB_PASS (sesuai password MySQL Anda)
- [ ] Update DB_NAME (bengkel_reminder)
- [ ] Update DB_PORT (default: 3306)
- [ ] Update APP_URL (sesuai path di sistem Anda)
- [ ] Set APP_DEBUG = true untuk development

**Example config.php:**
```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Set password jika ada
define('DB_NAME', 'bengkel_reminder');
define('DB_PORT', 3306);
define('APP_URL', 'http://localhost/BengkelReminder');
define('APP_DEBUG', true);
?>
```

- [ ] Save file
- [ ] Test connection (buka browser ke http://localhost/BengkelReminder/backend/api/auth.php)

### 2. Email Configuration (Optional)

Jika ingin enable email reminder:

- [ ] Edit MAIL_HOST (default: smtp.gmail.com)
- [ ] Edit MAIL_PORT (default: 587)
- [ ] Edit MAIL_USERNAME (your email)
- [ ] Edit MAIL_PASSWORD (app password, bukan password biasa)
- [ ] Edit MAIL_FROM (sender email)

---

## 🌐 FRONTEND CONFIGURATION

### 1. Check utils.js

- [ ] Open: `frontend/assets/js/utils.js`
- [ ] Check `API_BASE_URL` constant (line 3)
- [ ] Verify path sesuai dengan setup Anda
- [ ] Contoh:
  ```javascript
  const API_BASE_URL = '/BengkelReminder/backend/api';
  // Atau untuk root:
  const API_BASE_URL = '/backend/api';
  // Atau untuk domain:
  const API_BASE_URL = 'https://example.com/BengkelReminder/backend/api';
  ```

- [ ] Save jika ada perubahan

### 2. Check HTML Links

- [ ] Open: `frontend/index.html`
- [ ] Verify CSS link pointing ke: `assets/css/style.css`
- [ ] Verify JS link pointing ke: `assets/js/utils.js`

---

## 🧪 TEST CHECKLIST

### Phase 1: Database Connection Test

- [ ] Open terminal/command prompt
- [ ] Test MySQL connection:
  ```bash
  mysql -u root -p -h localhost
  # Jika success, exit dengan: exit
  ```

### Phase 2: API Endpoint Test

- [ ] Test auth API endpoint:
  ```
  Buka di browser: http://localhost/BengkelReminder/backend/api/auth.php
  Expected response: {"success": false, "message": "Invalid request", ...}
  ```

### Phase 3: Login Test

- [ ] Open browser: http://localhost/BengkelReminder/frontend/index.html
- [ ] Verify login form terlihat
- [ ] Enter credentials:
  - Email: admin@bengkel.com
  - Password: admin123
- [ ] Click "Masuk"
- [ ] Expected: Redirect ke dashboard.html

### Phase 4: Dashboard Test

- [ ] Verify dashboard loaded
- [ ] Check statistics (Total customers, vehicles, etc.)
- [ ] Check menu items ada: Pelanggan, Kendaraan, Jadwal Servis, Log Reminder

### Phase 5: Full Feature Test

- [ ] Test "Pelanggan" menu → Create, Read, Update, Delete
- [ ] Test "Kendaraan" menu → Create, Read, Update, Delete
- [ ] Test "Jadwal Servis" menu → View upcoming & overdue
- [ ] Test "Log Reminder" menu → View logs & filter
- [ ] Test Logout functionality

---

## 📁 FOLDER PERMISSIONS

### Linux/macOS
```bash
# Set folder permissions
chmod 755 /path/to/BengkelReminder
chmod 755 /path/to/BengkelReminder/logs

# Set file permissions
chmod 644 /path/to/BengkelReminder/backend/config.php
chmod 644 /path/to/BengkelReminder/frontend/index.html
```

### Windows
- [ ] Verify folder accessible dari web server
- [ ] Verify XAMPP user punya read/write permission

---

## 🔒 SECURITY CHECKLIST (Pre-Production)

- [ ] Change admin password dari `admin123` ke password yang kuat
- [ ] Set `APP_DEBUG = false` di config.php
- [ ] Verify file permissions (no world-readable sensitive files)
- [ ] Backup database
- [ ] Setup SSL/HTTPS (jika production)
- [ ] Review & update API endpoints security
- [ ] Test SQL injection prevention
- [ ] Test XSS prevention

### Update Admin Password

```sql
-- Generate new hash di PHP:
<?php
$newPassword = 'password_baru_yang_kuat';
$hashed = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);
echo $hashed;
?>

-- Update di database:
UPDATE admins SET password = 'hashed_value_dari_atas' WHERE email = 'admin@bengkel.com';
```

---

## 📊 DATA POPULATION TEST

### Add Test Data

- [ ] Add 2-3 customer records
  - Nama: Test Customer 1, 2, 3
  - Phone: 081234567890, 087654321098, 085432109876
  - Email: test1@email.com, test2@email.com, test3@email.com

- [ ] Add 2-3 vehicle records per customer
  - Vehicle Name: Honda Civic, Toyota Avanza, Suzuki Beat
  - Plate Number: B 1234 ABC, B 5678 ABC, B 9012 ABC
  - Type: mobil, mobil, motor
  - Last Service: 2024-01-15, 2024-01-10, 2024-01-20
  - Service Interval: 30, 60, 30

- [ ] Verify jadwal service calculated correctly
- [ ] Check dashboard statistics updated

---

## 🔄 CRON JOB SETUP (Optional - For Auto Reminders)

### Linux/Unix

- [ ] Open crontab: `crontab -e`
- [ ] Add line:
  ```
  0 8 * * * /usr/bin/php /home/user/public_html/BengkelReminder/backend/reminder_scheduler.php
  ```
- [ ] Save and exit
- [ ] Verify: `crontab -l`

### Windows Task Scheduler

- [ ] Open Task Scheduler
- [ ] Create Basic Task
- [ ] Name: "BengkelReminder Scheduler"
- [ ] Set Trigger: Daily at 08:00
- [ ] Set Action: Start a program
  - Program: C:\xampp\php\php.exe
  - Arguments: C:\xampp\htdocs\BengkelReminder\backend\reminder_scheduler.php
- [ ] Create

### cPanel

- [ ] Login to cPanel
- [ ] Find "Cron Jobs"
- [ ] Add new cron job:
  - Common Settings: Every day
  - Command: `/usr/bin/php /home/username/public_html/BengkelReminder/backend/reminder_scheduler.php`
- [ ] Add

---

## 📝 LOGGING & MONITORING

- [ ] Check logs folder: `BengkelReminder/logs/`
- [ ] Verify log files created (reminder_scheduler_YYYY-MM-DD.log)
- [ ] Monitor log content untuk errors/warnings
- [ ] Setup log rotation policy (optional)

---

## 🚀 DEPLOYMENT CHECKLIST

### Before Going Live

- [ ] Database backed up
- [ ] config.php secured (not publicly accessible)
- [ ] logs/ folder writable but not accessible via web
- [ ] Static files compressed (CSS, JS minified)
- [ ] Set APP_DEBUG = false
- [ ] Test all features once more
- [ ] Document any customizations
- [ ] Create admin backup account
- [ ] Setup monitoring/alerts
- [ ] Document deployment steps for future reference

### Production Environment

- [ ] Verify URL accessible from internet
- [ ] Test login dari browser/IP berbeda
- [ ] Test email/WhatsApp notification (jika configured)
- [ ] Monitor server resources
- [ ] Setup backup automation
- [ ] Setup SSL certificate

---

## 📞 POST-DEPLOYMENT

### Daily Checks
- [ ] Login and check dashboard
- [ ] Monitor reminder logs
- [ ] Check for any error messages
- [ ] Verify database integrity

### Weekly Checks
- [ ] Backup database
- [ ] Check log file sizes
- [ ] Review overdue services
- [ ] Test user access

### Monthly Checks
- [ ] Full system audit
- [ ] Performance review
- [ ] Database optimization
- [ ] Security patches

---

## 🆘 TROUBLESHOOTING REFERENCE

**Jika ada issue, check file:** `TROUBLESHOOTING_LOGIN.md`

**Common checklist:**
- [ ] PHP server running
- [ ] MySQL server running
- [ ] Database imported
- [ ] config.php configured correctly
- [ ] Browser cache cleared
- [ ] F12 console checked untuk errors
- [ ] Network tab checked untuk failed requests
- [ ] Database connection tested manually

---

## 📋 SIGN-OFF

### Checklist Completion Status

- [ ] All prerequisites met
- [ ] Database setup complete
- [ ] Backend configured
- [ ] Frontend configured
- [ ] Tests passed (all phases)
- [ ] Security reviewed
- [ ] Documentation complete
- [ ] Ready for production deployment

**Date Completed:** ___________  
**Implemented By:** ___________  
**Verified By:** ___________  

---

## 📚 DOCUMENTATION REFERENCE

1. **QUICK_START.md** - Quick setup guide
2. **PANDUAN_LOGIN_DAN_PENGGUNAAN.md** - User manual (Bahasa Indonesia)
3. **ANALISIS_TEKNIS.md** - Technical analysis
4. **TROUBLESHOOTING_LOGIN.md** - Troubleshooting guide
5. **README.md** - Original documentation
6. **CHECKLIST_IMPLEMENTASI.md** - This file

---

**Version:** 1.0.0  
**Last Updated:** November 2024  
**Status:** Ready for Implementation

