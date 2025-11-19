<?php
// Database Connection Helper
class Database {
    private $conn;
    private $host = DB_HOST;
    private $db_user = DB_USER;
    private $db_pass = DB_PASS;
    private $db_name = DB_NAME;
    private $port = DB_PORT;

    public function connect() {
        $this->conn = new mysqli($this->host, $this->db_user, $this->db_pass, $this->db_name, $this->port);

        if ($this->conn->connect_error) {
            throw new Exception('Database connection failed: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
        return $this->conn;
    }

    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }

    public function escape($str) {
        return $this->conn->real_escape_string($str);
    }

    public function lastInsertId() {
        return $this->conn->insert_id;
    }

    public function affectedRows() {
        return $this->conn->affected_rows;
    }

    public function getError() {
        return $this->conn->error;
    }
}

// Global Database Instance
$db = null;

function getDB() {
    global $db;
    if ($db === null) {
        $db = new Database();
        $db->connect();
    }
    return $db;
}

// Response Helper
class Response {
    public static function success($data = null, $message = 'Success', $code = 200) {
        http_response_code($code);
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit;
    }

    public static function error($message = 'Error', $code = 400, $data = null) {
        http_response_code($code);
        echo json_encode([
            'success' => false,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit;
    }
}

// Validation Helper
class Validator {
    public static function required($value) {
        return !empty($value);
    }

    public static function email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function phone($phone) {
        return preg_match('/^(\+62|0)[0-9]{9,12}$/', str_replace([' ', '-'], '', $phone));
    }

    public static function dateFormat($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    public static function integer($value) {
        return is_numeric($value) && (int)$value == $value;
    }

    public static function inArray($value, $array) {
        return in_array($value, $array);
    }
}

// Authentication Helper
class Auth {
    public static function login($email, $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, email, password, name FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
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

    public static function logout() {
        session_destroy();
    }

    public static function getAdminId() {
        return $_SESSION['admin_id'] ?? null;
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            Response::error('Unauthorized', 401);
        }
    }
}

// Date Helper
class DateHelper {
    public static function addDays($date, $days) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        $d->modify('+' . $days . ' days');
        return $d->format('Y-m-d');
    }

    public static function today() {
        return date('Y-m-d');
    }

    public static function formatID($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d ? $d->format('d/m/Y') : $date;
    }

    public static function daysUntil($date) {
        $today = new DateTime(self::today());
        $target = new DateTime($date);
        $diff = $target->diff($today);
        return $diff->days;
    }
}

// Utility Functions
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function getInput() {
    return json_decode(file_get_contents('php://input'), true) ?? $_REQUEST;
}

function redirect($path) {
    header('Location: ' . APP_URL . $path);
    exit;
}
?>
