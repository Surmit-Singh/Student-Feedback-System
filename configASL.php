<?php
error_reporting(0);

// ---- Session (started once here; pages must NOT call session_start() again) ----
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// ---- Database credentials come from environment variables ----
// Fallbacks are the default local XAMPP/WAMP settings.
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'feedback';

try {
    $al = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);
} catch (Throwable $e) {
    $al = false;
}
if (!$al) {
    die("Database connection failed.");
}
mysqli_set_charset($al, 'utf8mb4');

// ---- Helpers ----

// Escape text for safe output in HTML
function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Prepared-statement helper: db($al, "select * from t where a=? and b=?", "si", $a, $b)
// Returns the statement on success, false on failure.
function db($al, $sql, $types = '', ...$params) {
    try {
        $st = mysqli_prepare($al, $sql);
        if (!$st) return false;
        if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
        if (!mysqli_stmt_execute($st)) return false;
        return $st;
    } catch (Throwable $e) {
        return false;
    }
}

// Fetch all rows of a SELECT statement as an array
function db_rows($st) {
    if (!$st) return [];
    $r = mysqli_stmt_get_result($st);
    return $r ? mysqli_fetch_all($r, MYSQLI_ASSOC) : [];
}

// Redirect to login unless an admin is logged in
function require_admin() {
    if (!isset($_SESSION['aid'])) {
        header("Location: index.php");
        exit;
    }
}

// CSRF protection for admin forms
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_check() {
    if (empty($_POST['csrf']) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        die("Invalid request.");
    }
}

// Passwords: new passwords use password_hash(); old unsalted SHA-1 hashes still
// work once and are upgraded automatically at the next login.
function is_legacy_hash($stored) {
    return (bool)preg_match('/^[a-f0-9]{40}$/i', $stored);
}
function verify_password($plain, $stored) {
    if (is_legacy_hash($stored)) {
        return hash_equals(strtolower($stored), sha1($plain));
    }
    return password_verify($plain, $stored);
}

// Student-side helpers
function valid_roll($v) {
    return filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 200]]);
}
function get_faculty($al, $faculty_id) {
    $rows = db_rows(db($al, "select * from faculty where faculty_id=?", "s", (string)$faculty_id));
    return $rows ? $rows[0] : null;
}
?>
