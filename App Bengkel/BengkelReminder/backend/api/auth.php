<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/helpers.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = getInput();

if ($method === 'POST' && isset($input['action'])) {
    $action = $input['action'];

    if ($action === 'login') {
        $email = sanitize($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if (!Validator::email($email)) {
            Response::error('Email tidak valid', 400);
        }

        if (empty($password)) {
            Response::error('Password tidak boleh kosong', 400);
        }

        if (Auth::login($email, $password)) {
            Response::success([
                'admin_id' => Auth::getAdminId(),
                'admin_email' => $_SESSION['admin_email'],
                'admin_name' => $_SESSION['admin_name']
            ], 'Login berhasil', 200);
        } else {
            Response::error('Email atau password salah', 401);
        }
    }

    if ($action === 'logout') {
        Auth::logout();
        Response::success(null, 'Logout berhasil');
    }

    if ($action === 'check') {
        if (Auth::isLoggedIn()) {
            Response::success([
                'admin_id' => Auth::getAdminId(),
                'admin_email' => $_SESSION['admin_email'],
                'admin_name' => $_SESSION['admin_name']
            ]);
        } else {
            Response::error('Tidak terautentikasi', 401);
        }
    }
}

Response::error('Invalid request', 400);
?>
