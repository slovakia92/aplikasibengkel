# 🔍 ANALISIS TEKNIS APLIKASI BENGKELREMINDER

## 📊 ANALISIS DATABASE

### 1. SKEMA DATABASE (bengkel_reminder.sql)

#### Tabel: `admins` (User/Admin untuk login)
```sql
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),  -- Hashed dengan bcrypt
    name VARCHAR(255),
    created_at TIMESTAMP
);
```

**Data Default:**
```
Email:    admin@bengkel.com
Password: $2y$10$YXTr5UKVe3BZy0t7Ni5M5OpnJMPfBBQx7W2h5Z8qE5Q7QbZqXLfLi
          (hashed: admin123)
Name:     Admin Bengkel
```

**Penjelasan:**
- Password di-hash menggunakan bcrypt (cost 10)
- Email unik, tidak boleh ada duplicate
- Session-based authentication (tidak JWT)

---

#### Tabel: `customers` (Daftar Pelanggan)
```sql
CREATE TABLE customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(255),
    created_at TIMESTAMP
);
```

**Contoh Data:**
```
| id | name | phone | email | created_at |
|----|------|-------|-------|------------|
| 1 | Budi Santoso | 081234567890 | budi@email.com | 2024-01-15 |
| 2 | Andi Wijaya | 087654321098 | andi@email.com | 2024-01-16 |
```

**Penjelasan:**
- Menyimpan informasi dasar pelanggan bengkel
- Phone digunakan untuk WhatsApp reminder
- Email untuk email reminder

---

#### Tabel: `vehicles` (Data Kendaraan)
```sql
CREATE TABLE vehicles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT,  -- Foreign key ke customers
    vehicle_name VARCHAR(255),
    plate_number VARCHAR(20) UNIQUE,
    type VARCHAR(50),  -- 'mobil' atau 'motor'
    last_service_date DATE,
    service_interval_days INT,
    created_at TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);
```

**Contoh Data:**
```
| id | customer_id | vehicle_name | plate_number | type  | last_service_date | service_interval_days |
|----|-------------|--------------|--------------|-------|-------------------|----------------------|
| 1  | 1 | Honda Civic | B 1234 ABC | mobil | 2024-01-15 | 30 |
| 2  | 1 | Beat 110 | B 5678 ABC | motor | 2024-01-20 | 30 |
| 3  | 2 | Toyota Avanza | B 9012 DEF | mobil | 2024-01-10 | 60 |
```

**Penjelasan:**
- Satu pelanggan bisa punya multiple kendaraan
- Plate number unik untuk identifikasi kendaraan
- Type untuk membedakan mobil/motor
- Service interval dalam hari (30, 60, 90, dll)
- Jadwal servis berikutnya = last_service_date + service_interval_days

---

#### Tabel: `reminders` (Jadwal Reminder)
```sql
CREATE TABLE reminders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    vehicle_id INT,
    schedule_date DATE,  -- Tanggal reminder dijadwalkan
    status ENUM('UPCOMING', 'SENT', 'FAILED'),
    notification_type VARCHAR(50),  -- 'email' atau 'whatsapp'
    message TEXT,  -- Isi pesan reminder
    error_message TEXT,  -- Error jika gagal
    created_at TIMESTAMP,
    sent_at TIMESTAMP,  -- Kapan reminder terkirim
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);
```

**Contoh Data:**
```
| id | vehicle_id | schedule_date | status | notification_type | sent_at | message |
|----|------------|---------------|--------|-------------------|---------|---------|
| 1 | 1 | 2024-02-14 | SENT | whatsapp | 2024-02-14 08:00 | Reminder servis... |
| 2 | 1 | 2024-02-14 | SENT | email | 2024-02-14 08:05 | Reminder servis... |
| 3 | 2 | 2024-02-20 | UPCOMING | NULL | NULL | NULL |
```

**Penjelasan:**
- Status UPCOMING = belum terkirim
- Status SENT = berhasil terkirim
- Status FAILED = gagal terkirim
- Reminder otomatis dibuat untuk setiap jadwal
- Message customizable di notification.php

---

#### Tabel: `reminder_logs` (History Pengiriman)
```sql
CREATE TABLE reminder_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reminder_id INT,
    customer_id INT,
    vehicle_id INT,
    notification_channel VARCHAR(50),  -- 'whatsapp', 'email'
    status VARCHAR(50),  -- 'success', 'failed'
    response_code VARCHAR(100),  -- HTTP response code
    response_message TEXT,  -- Response detail
    created_at TIMESTAMP,
    FOREIGN KEY (reminder_id) REFERENCES reminders(id)
);
```

**Penjelasan:**
- Tracking detail setiap pengiriman reminder
- Menyimpan response dari API (WhatsApp/Email)
- Untuk debugging dan audit trail

---

### 2. RELASI DATABASE

```
┌──────────────┐
│   admins     │  (1 admin bisa manage multiple pelanggan)
└──────────────┘

┌──────────────┐       1:N      ┌──────────────┐
│  customers   │ ─────────────> │  vehicles    │
└──────────────┘                 └──────────────┘
                                     1:N
                                      │
                            ┌─────────┴──────────┐
                            │                    │
                       ┌──────────────┐  ┌──────────────────┐
                       │  reminders   │  │ reminder_logs    │
                       └──────────────┘  └──────────────────┘
```

**Flow:**
1. Admin login
2. Manage customers (pelanggan)
3. Untuk setiap customer, manage vehicles (kendaraan)
4. Untuk setiap vehicle, sistem otomatis create reminders
5. Reminder scheduler akan send reminders dan log hasilnya

---

## 🔌 ANALISIS BACKEND

### 1. STRUKTUR FILE BACKEND

```
backend/
├── config.php                 # Konfigurasi database & app
├── reminder_scheduler.php     # Cron job untuk reminder otomatis
├── api/
│   ├── auth.php              # Login/logout/check auth
│   ├── customers.php         # CRUD customers
│   ├── vehicles.php          # CRUD vehicles
│   ├── dashboard.php         # Dashboard statistics
│   └── reminders.php         # Get reminder logs
└── includes/
    ├── helpers.php           # Database & utility functions
    └── notification.php      # Email & WhatsApp functions
```

### 2. ALUR LOGIN (Flow Chart)

```
┌─────────────────────────┐
│   Frontend: index.html  │
│   User input email/pwd  │
└───────────┬─────────────┘
            │
            │ POST /backend/api/auth.php
            │ { action: 'login', email, password }
            ▼
┌─────────────────────────────────────┐
│   Backend: api/auth.php             │
│   1. Cek input valid                │
│   2. Query DB cari email            │
│   3. Password verify (bcrypt)       │
└───────────┬─────────────────────────┘
            │
      ┌─────┴──────┐
      │             │
   ✅ SUKSES     ❌ GAGAL
      │             │
      ▼             ▼
┌──────────┐   ┌──────────────┐
│Set $_SESSION│  │ Return error │
│ admin_id   │  │ 401 Unauthorized
│ admin_email│  └──────────────┘
│ admin_name │
└─────┬──────┘
      │
      ▼
┌──────────────────────┐
│ Return JSON:         │
│ {                    │
│   success: true,     │
│   data: { ... },     │
│   message: "Login OK"│
│ }                    │
└─────┬────────────────┘
      │
      ▼
┌─────────────────────────┐
│   Frontend: utils.js    │
│   Save ke localStorage  │
│   Redirect dashboard.html
└─────────────────────────┘
```

### 3. ANALISIS FILE auth.php

```php
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/helpers.php';

// Step 1: Cek method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Step 2: Parse input JSON
    $input = getInput();
    
    // Step 3: Handle berbagai action
    if ($input['action'] === 'login') {
        $email = sanitize($input['email'] ?? '');
        $password = $input['password'] ?? '';
        
        // Step 4: Validasi format
        if (!Validator::email($email)) {
            Response::error('Email tidak valid', 400);
        }
        
        // Step 5: Call Auth::login() dari helpers.php
        if (Auth::login($email, $password)) {
            // Login sukses: $_SESSION sudah di-set
            Response::success([
                'admin_id' => Auth::getAdminId(),
                'admin_email' => $_SESSION['admin_email'],
                'admin_name' => $_SESSION['admin_name']
            ], 'Login berhasil', 200);
        } else {
            // Login gagal
            Response::error('Email atau password salah', 401);
        }
    }
    
    // Action lain: logout, check
}
?>
```

### 4. ANALISIS FILE helpers.php (Auth Class)

```php
class Auth {
    public static function login($email, $password) {
        $db = getDB();
        
        // Step 1: Cari admin berdasarkan email
        $stmt = $db->prepare("SELECT id, email, password, name FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        
        // Step 2: Cek admin ada dan password cocok (bcrypt verify)
        if ($admin && password_verify($password, $admin['password'])) {
            // Step 3: Set $_SESSION untuk keep user logged in
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['logged_in'] = true;
            return true;
        }
        return false;
    }
    
    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            Response::error('Unauthorized', 401);
        }
    }
}
```

### 5. PASSWORD HASHING DETAIL

Database menyimpan password yang sudah di-hash:
```
email:    admin@bengkel.com
password: $2y$10$YXTr5UKVe3BZy0t7Ni5M5OpnJMPfBBQx7W2h5Z8qE5Q7QbZqXLfLi
plain:    admin123
```

Cara hash:
```php
// Untuk hash password baru:
$hashedPassword = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 10]);

// Untuk verify saat login:
if (password_verify('admin123', $storedHash)) {
    // Password cocok
}
```

---

## 🎨 ANALISIS FRONTEND

### 1. LOGIN PAGE FLOW

**File:** `frontend/index.html`

```
┌────────────────────────┐
│  Login Page Load       │
│  - HTML form ready     │
│  - CSS styling applied │
└────────┬───────────────┘
         │
         ├─ Check Auth (automatic)
         │  └─ Jika sudah login → redirect dashboard
         │
         │ User input email/password
         │ Click "Masuk" button
         │
         ▼
┌────────────────────────┐
│  Validation (Client)   │
│  - Email format check  │
│  - Password min 6 char │
└────────┬───────────────┘
         │
         ▼
┌────────────────────────┐
│  Show Loading          │
│  Button disabled       │
└────────┬───────────────┘
         │
         │ API.login(email, password)
         │ POST to /backend/api/auth.php
         │
         ▼
┌────────────────────────┐
│  Handle Response       │
│  - Success: save to    │
│    localStorage,       │
│    redirect dashboard  │
│  - Error: show alert   │
└────────────────────────┘
```

### 2. ANALISIS FILE utils.js (API Client)

```javascript
class API {
    static async login(email, password) {
        // Call endpoint auth.php dengan method POST
        return this.request('auth.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'login',
                email,
                password,
            }),
        });
    }
    
    // Response akan di-parse sebagai JSON
    // Jika success = true, redirect ke dashboard
    // Jika success = false, show error alert
}

// Global helpers:
class Storage {
    static set(key, value) {
        // Save ke localStorage
        localStorage.setItem(key, JSON.stringify(value));
    }
}

class Validator {
    static email(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
}
```

### 3. HTML FORM ELEMENTS

```html
<form id="loginForm">
    <!-- Email Input -->
    <input 
        type="email" 
        id="email" 
        name="email" 
        placeholder="admin@bengkel.com" 
        required 
    />
    
    <!-- Password Input -->
    <input 
        type="password" 
        id="password" 
        name="password" 
        placeholder="••••••••" 
        required 
    />
    
    <!-- Submit Button -->
    <button type="submit" class="btn-login">
        <span id="btnText">Masuk</span>
        <span id="btnSpinner" style="display: none;">⏳</span>
    </button>
</form>
```

---

## 🔒 KEAMANAN LOGIN

### 1. Password Security
- ✅ Password di-hash dengan **bcrypt** (cost 10)
- ✅ **Salting** otomatis (built-in bcrypt)
- ✅ **Not reversible** (one-way hashing)

### 2. Session Security
- ✅ Server-side session (tidak JWT)
- ✅ Session ID di-track di $_SESSION
- ✅ Session destroy saat logout

### 3. Input Sanitization
- ✅ Email di-validate format
- ✅ Password tidak di-sanitize (preserve special chars)
- ✅ HTML escape untuk prevent XSS

### 4. SQL Injection Prevention
- ✅ Prepared statements dengan `bind_param()`
- ✅ Input tidak di-concatenate langsung ke query

### 5. CORS Headers
```php
// Di config.php:
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

---

## 🌐 API ENDPOINTS LENGKAP

### Authentication
```
POST /backend/api/auth.php
{
    "action": "login",
    "email": "admin@bengkel.com",
    "password": "admin123"
}
Response: { success: true, data: { admin_id, admin_email, admin_name } }

---

POST /backend/api/auth.php
{ "action": "check" }
Response: { success: true, data: { ... } } atau { success: false, code: 401 }

---

POST /backend/api/auth.php
{ "action": "logout" }
Response: { success: true }
```

### Customers
```
GET /backend/api/customers.php
Response: { success: true, data: [...] }

POST /backend/api/customers.php
{ "action": "add", "name": "...", "phone": "...", "email": "..." }

POST /backend/api/customers.php
{ "action": "edit", "id": 1, "name": "...", "phone": "...", "email": "..." }

POST /backend/api/customers.php
{ "action": "delete", "id": 1 }
```

### Vehicles
```
GET /backend/api/vehicles.php
GET /backend/api/vehicles.php?customer_id=1

POST /backend/api/vehicles.php
{ "action": "add", "customer_id": 1, "vehicle_name": "...", "plate_number": "...", "type": "mobil", "last_service_date": "2024-01-15", "service_interval_days": 30 }

POST /backend/api/vehicles.php
{ "action": "edit", "id": 1, "vehicle_name": "...", ... }

POST /backend/api/vehicles.php
{ "action": "delete", "id": 1 }
```

### Dashboard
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
```
GET /backend/api/reminders.php?limit=50&offset=0
Response: { success: true, data: [...] }

POST /backend/api/reminders.php
{ "action": "by_status", "status": "SENT" }
```

---

## 🔧 KONFIGURASI (config.php)

```php
// Database Configuration
define('DB_HOST', 'localhost');      // MySQL host
define('DB_USER', 'root');           // MySQL user
define('DB_PASS', '');               // MySQL password (empty = no password)
define('DB_NAME', 'bengkel_reminder'); // Database name
define('DB_PORT', 3306);             // MySQL port (default)

// Application Configuration
define('APP_NAME', 'BengkelReminder');
define('APP_URL', 'http://localhost/BengkelReminder');
define('APP_DEBUG', true);           // Untuk development

// Optional: WhatsApp API Configuration
define('WHATSAPP_API_KEY', 'your-api-key');
define('WHATSAPP_API_URL', 'https://api.whatsapp.com/send');

// Optional: Email Configuration (SMTP)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password'); // Use App Password for Gmail
define('MAIL_FROM', 'noreply@bengkelreminder.com');
define('MAIL_FROM_NAME', 'Bengkel Reminder');
```

---

## 📝 CHECKLIST SETUP

- [ ] Database MySQL sudah running
- [ ] File `bengkel_reminder.sql` sudah di-import
- [ ] `backend/config.php` sudah di-konfigurasi dengan kredensial MySQL
- [ ] `frontend/index.html` bisa diakses di browser
- [ ] `APP_URL` di config.php sudah sesuai dengan setup Anda
- [ ] Folder `logs/` sudah dibuat dengan permission 755 (untuk logging)

---

## 🚀 DEPLOYMENT CHECKLIST

Sebelum production:

- [ ] Set `APP_DEBUG` = false di config.php
- [ ] Ubah password admin default
- [ ] Enable HTTPS (SSL certificate)
- [ ] Setup firewall dan rate limiting
- [ ] Configure backup strategy
- [ ] Enable error logging (bukan display errors)
- [ ] Update `APP_URL` ke domain production
- [ ] Setup cron job untuk reminder scheduler
- [ ] Test semua functionality

---

**Analisis Selesai!**  
Aplikasi ini menggunakan teknologi:
- **Backend**: PHP native (OOP), MySQL, Session-based auth
- **Frontend**: Vanilla JavaScript, localStorage, Fetch API
- **Security**: bcrypt password hashing, prepared statements, input validation
- **Architecture**: REST API, Modular helpers, Clean code

