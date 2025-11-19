# 🆘 TROUBLESHOOTING LOGIN - PANDUAN LENGKAP

## ❌ ERROR 1: Blank Page / Tidak Ada Apa-apa

### Gejala
- Buka `index.html` → Layar putih/blank
- Tidak ada form login
- Tidak ada error message

### Penyebab Umum
1. Browser tidak support HTML5
2. CSS tidak ter-load
3. JavaScript error
4. Path salah

### Cara Mengecek
```
1. Buka browser Firefox / Chrome (terbaru)
2. Tekan F12 (Developer Tools)
3. Klik tab "Console"
4. Lihat ada error atau tidak
5. Klik tab "Network" → Lihat ada file yang failed load (merah)?
```

### Solusi

**Jika ada red error di Network:**
```
❌ GET http://localhost/BengkelReminder/assets/css/style.css (404)
   Artinya: File CSS tidak ketemu

✅ Solusi:
   - Pastikan folder struktur benar
   - Pastikan URL path sesuai dengan setup Anda
   - Contoh: Jika di C:\xampp\htdocs\BengkelReminder
     Maka URL: http://localhost/BengkelReminder/frontend/index.html
```

**Jika ada error di Console:**
```javascript
❌ Error: API_BASE_URL is not defined
   Solusi: Pastikan utils.js ter-load, edit API_BASE_URL di utils.js

❌ Uncaught SyntaxError
   Solusi: Ada typo di HTML atau JS, periksa syntax
```

---

## ❌ ERROR 2: "API Error" atau "Failed to fetch"

### Gejala
- Form login terlihat OK
- Input email/password
- Klik "Masuk" → Muncul alert "API Error"

### Penyebab
1. Backend API tidak bisa diakses
2. URL path salah
3. PHP server tidak running
4. Database tidak terhubung

### Cara Mengecek

**Step 1: Cek PHP Server**
```
1. Pastikan XAMPP/WAMP sudah running (Apache & MySQL hijau)
2. Buka http://localhost/index.php (page browser untuk test)
3. Jika blank atau error → PHP tidak berjalan
```

**Step 2: Cek URL Akses ke API**
```
Buka URL ini di browser:
http://localhost/BengkelReminder/backend/api/auth.php

Jika response:
❌ {"success": false, "message": "Invalid request"}
   Artinya: File ketemu, tapi method GET tidak didukung (normal)

❌ File not found (404)
   Artinya: Path salah atau folder backend tidak ada

✅ {"success": false, "message": "Invalid request", ...}
   Artinya: API berfungsi normal
```

**Step 3: Debug API Request**
```javascript
// Buka console (F12), paste code ini:

fetch('/BengkelReminder/backend/api/auth.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        action: 'login',
        email: 'admin@bengkel.com',
        password: 'admin123'
    })
})
.then(r => r.json())
.then(d => console.log(d))
.catch(e => console.error(e));

// Lihat response di console
```

### Solusi

**Opsi 1: Cek Konfigurasi API Path**

Edit file `frontend/assets/js/utils.js`, line 3:
```javascript
const API_BASE_URL = '/BengkelReminder/backend/api';
```

Ubah sesuai setup Anda:
```javascript
// Jika di root hosting:
const API_BASE_URL = '/backend/api';

// Jika di subdomain:
const API_BASE_URL = 'https://bengkel.example.com/backend/api';

// Jika di folder custom:
const API_BASE_URL = '/custom/path/backend/api';
```

**Opsi 2: Cek PHP Server**
```bash
# Pastikan Apache running di XAMPP
1. Buka XAMPP Control Panel
2. Klik "Start" di Apache row
3. Status harus "Running" (hijau)

# Pastikan MySQL running
1. Klik "Start" di MySQL row
2. Status harus "Running" (hijau)
```

**Opsi 3: Cek Database Connection**

Edit `backend/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // Sesuai password MySQL Anda
define('DB_NAME', 'bengkel_reminder');
define('DB_PORT', 3306);
```

Test connection manual:
```bash
# Di terminal/command prompt:
mysql -u root -p -h localhost

# Atau di XAMPP console
```

---

## ❌ ERROR 3: "Email atau password salah"

### Gejala
- Form login OK
- Klik "Masuk" → Alert: "Email atau password salah"
- Padahal email/password sudah benar

### Penyebab Umum
1. Email/password salah ketik
2. Database belum di-import
3. Akun default belum ada di database
4. Password case-sensitive

### Cara Cek Database

**Step 1: Buka phpMyAdmin**
```
URL: http://localhost/phpmyadmin
```

**Step 2: Select database `bengkel_reminder`**

**Step 3: Buka tabel `admins`**

**Expected data:**
```
| id | email | password | name |
|----|-------|----------|------|
| 1 | admin@bengkel.com | $2y$10$... | Admin Bengkel |
```

Jika tabel kosong → Database belum di-import!

### Solusi

**Opsi 1: Re-import Database**
```bash
# Terminal/Command Prompt
mysql -u root -p bengkel_reminder < bengkel_reminder.sql

# Atau di phpmyadmin:
1. Select database bengkel_reminder
2. Tab "Import"
3. Pilih file bengkel_reminder.sql
4. Klik "Go"
```

**Opsi 2: Manual Insert Admin Account**

Di phpMyAdmin → SQL editor:
```sql
DELETE FROM admins;

INSERT INTO admins (email, password, name) VALUES 
('admin@bengkel.com', '$2y$10$YXTr5UKVe3BZy0t7Ni5M5OpnJMPfBBQx7W2h5Z8qE5Q7QbZqXLfLi', 'Admin Bengkel');

-- Password di-hash: admin123 (dengan bcrypt cost 10)
```

**Opsi 3: Buat Password Hash Baru**

Jika ingin ganti password:
```php
<?php
// Buat file test.php di folder project
$password = 'password_baru_anda';
$hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
echo $hashed;
?>

// Buka di browser: http://localhost/BengkelReminder/test.php
// Copy hash yang keluar
// Paste di phpmyadmin admin password field
```

**Opsi 4: Cek Email Format**
```
Email di database: admin@bengkel.com
Email yang diinput: Admin@Bengkel.com (berbeda case)

Solusi: Email input HARUS EXACT MATCH
Gunakan email yang tepat: admin@bengkel.com
```

---

## ❌ ERROR 4: "Database connection failed"

### Gejala
- Klik "Masuk" → Error: "Database connection failed"
- Atau console error di network

### Penyebab
1. MySQL server tidak running
2. Kredensial database salah
3. Database belum dibuat
4. Port MySQL salah

### Cara Cek & Solusi

**Step 1: Pastikan MySQL Running**
```bash
# Windows XAMPP
1. Buka XAMPP Control Panel
2. Lihat MySQL row
3. Jika belum "Running" → Klik "Start"
4. Wait hingga status Running (hijau)

# Atau manual command:
# Di Command Prompt (as Administrator)
net start MySQL80    # untuk MySQL 8.0
net start MySQL57    # untuk MySQL 5.7
```

**Step 2: Test Koneksi**
```bash
# Terminal/Command Prompt
mysql -u root -p

# Jika error: tidak ketemu mysql command
Solusi: Tambah MySQL ke PATH atau gunakan full path:
C:\xampp\mysql\bin\mysql -u root -p
```

**Step 3: Cek Kredensial**

Edit `backend/config.php`:
```php
define('DB_HOST', 'localhost');   // atau 127.0.0.1
define('DB_USER', 'root');         // cek username MySQL
define('DB_PASS', '');             // cek password MySQL
define('DB_NAME', 'bengkel_reminder');
define('DB_PORT', 3306);
```

Pastikan sesuai dengan setup MySQL Anda!

**Step 4: Manual Test Connection**

Edit `backend/test_connection.php`:
```php
<?php
require_once 'config.php';

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }
    echo "✅ Database connection successful!";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
```

Buka di browser: `http://localhost/BengkelReminder/backend/test_connection.php`

---

## ❌ ERROR 5: "Session Expired"

### Gejala
- Sudah login OK
- Bisa lihat dashboard
- Beberapa saat kemudian → Redirect ke login
- Alert: "Session expired"

### Penyebab
1. PHP session timeout (default: 30 menit)
2. Browser crash/close
3. Clear cookies/storage
4. Server restart

### Solusi

**Opsi 1: Ubah Session Timeout**

Edit `backend/config.php` (tambahkan di awal):
```php
<?php
// Ubah session timeout menjadi 24 jam
ini_set('session.gc_maxlifetime', 86400);  // 24 jam dalam detik
session_set_cookie_params(['lifetime' => 86400]);
session_start();
?>
```

**Opsi 2: Auto-refresh Session**

Edit `frontend/pages/dashboard.html` (tambahkan di script):
```javascript
// Auto-refresh session setiap 20 menit
setInterval(async () => {
    try {
        await API.checkAuth();
        console.log('Session refreshed');
    } catch (e) {
        // Session expired
        window.location.href = '/BengkelReminder/frontend/index.html';
    }
}, 20 * 60 * 1000);  // 20 menit
```

**Opsi 3: Login Ulang**
```
Solusi paling simple: Login kembali dengan akun yang sama
Email: admin@bengkel.com
Password: admin123
```

---

## ❌ ERROR 6: "401 Unauthorized"

### Gejala
- Login berhasil
- Tapi di halaman selain login → Error: "Unauthorized"
- Redirect balik ke login

### Penyebab
1. API endpoint require login (normal)
2. Session tidak valid/expired
3. CORS issue

### Solusi

**Opsi 1: Cek Session Aktif**

Buka console (F12):
```javascript
// Test apakah session masih aktif
await API.checkAuth()
  .then(r => console.log('✅ Session OK', r))
  .catch(e => console.log('❌ Session expired', e));
```

**Opsi 2: Clear Browser Cache**
```
1. F12 → Application tab
2. Clear LocalStorage
3. Clear Cookies
4. Login ulang
```

**Opsi 3: CORS Headers (jika cross-domain)**

Pastikan di `backend/config.php`:
```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

---

## ❌ ERROR 7: "Cannot POST /backend/api/auth.php"

### Gejala
- Klik login → Error page dengan text: "Cannot POST /backend/api/auth.php"
- Bukan JSON response

### Penyebab
1. Web server tidak route ke file PHP dengan benar
2. PHP tidak installed/tidak running
3. File auth.php tidak ada atau corrupted

### Solusi

**Opsi 1: Pastikan PHP Installed**
```bash
# Terminal
php -v

# Jika error: php command not found
Solusi: Tambah PHP ke PATH atau gunakan full path
C:\xampp\php\php.exe -v
```

**Opsi 2: Cek File auth.php Exists**
```
Path yang benar:
C:\xampp\htdocs\BengkelReminder\backend\api\auth.php

Pastikan file ada dan tidak empty (bukan 0 bytes)
```

**Opsi 3: Restart Web Server**
```
1. Buka XAMPP Control Panel
2. Klik "Stop" pada Apache
3. Wait 2 detik
4. Klik "Start" pada Apache
5. Coba login ulang
```

---

## ✅ QUICK TROUBLESHOOTING CHECKLIST

```
[ ] 1. Cek PHP server running (XAMPP/WAMP)
[ ] 2. Cek MySQL server running
[ ] 3. Cek database `bengkel_reminder` sudah di-import
[ ] 4. Cek `backend/config.php` kredensial benar
[ ] 5. Cek tabel `admins` punya data (admin@bengkel.com)
[ ] 6. Cek URL path di `utils.js` sesuai setup
[ ] 7. Cek folder struktur benar
[ ] 8. Clear browser cache (F12 → Application → Clear All)
[ ] 9. Cek email/password EXACT (case-sensitive)
[ ] 10. Test di browser baru/incognito mode
```

---

## 📱 TEST LOGIN DARI COMMAND LINE

Jika UI tidak work, test API langsung dari terminal:

### Windows Command Prompt / PowerShell

```powershell
# Test login endpoint
$body = @{
    action = 'login'
    email = 'admin@bengkel.com'
    password = 'admin123'
} | ConvertTo-Json

Invoke-WebRequest -Uri 'http://localhost/BengkelReminder/backend/api/auth.php' `
    -Method POST `
    -ContentType 'application/json' `
    -Body $body | Select-Object -ExpandProperty Content
```

### macOS / Linux Terminal

```bash
# Test login endpoint
curl -X POST http://localhost/BengkelReminder/backend/api/auth.php \
  -H "Content-Type: application/json" \
  -d '{
    "action": "login",
    "email": "admin@bengkel.com",
    "password": "admin123"
  }'
```

**Expected response jika sukses:**
```json
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "admin_id": 1,
    "admin_email": "admin@bengkel.com",
    "admin_name": "Admin Bengkel"
  },
  "timestamp": "2024-11-19 08:00:00"
}
```

**Expected response jika gagal:**
```json
{
  "success": false,
  "message": "Email atau password salah",
  "data": null,
  "timestamp": "2024-11-19 08:00:00"
}
```

---

## 🎯 JIKA MASIH STUCK

1. **Check log files**: Cari di folder `logs/` (jika ada)
2. **Enable debug mode**: Set `APP_DEBUG = true` di config.php
3. **Check file permissions**: Folder harus readable/writable
4. **Reinstall dari scratch**: 
   - Delete folder project
   - Re-download/extract
   - Re-import database
   - Reconfigure config.php
5. **Hubungi tech support**: Provide screenshot error + log files

---

## 📞 TIPS DEBUGGING

1. **Selalu buka F12 (Developer Tools)** - Ini kunci debugging
2. **Lihat Console tab** - Tempat error JavaScript muncul
3. **Lihat Network tab** - Lihat request/response ke backend
4. **Lihat Application tab** - Lihat localStorage/cookies
5. **Screenshot error** - Untuk dibagikan ke tech support

---

**Semoga membantu!** 🚀

