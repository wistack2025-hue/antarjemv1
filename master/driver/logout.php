<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Pastikan tidak ada output sebelum session_start()
if (ob_get_level()) ob_clean();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerate ID session untuk prevent session fixation attacks
session_regenerate_id(true);

function log_message($message) {
    $log_file = dirname(__FILE__) . '/debug.log';
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, $log_file);
}

log_message("=== PROSES LOGOUT DIMULAI ===");

// Koneksi database
$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

log_message("Mencoba koneksi database untuk logout");
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    log_message("Koneksi gagal: " . $conn->connect_error);
    // Lanjutkan logout meskipun koneksi database gagal
} else {
    log_message("Database terkoneksi untuk logout");

    // Jika user sudah login, hapus remember_token dan remember_expire
    if (isset($_SESSION['driver_telepon'])) {
        $telepon = $_SESSION['driver_telepon'];
        log_message("Menghapus remember_token untuk telepon: '$telepon'");
        
        $sql = "UPDATE ajdrivers SET remember_token = NULL, remember_expire = NULL WHERE telepon = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $telepon);
            if ($stmt->execute()) {
                log_message("remember_token dan remember_expire berhasil dihapus untuk telepon: '$telepon'");
            } else {
                log_message("Gagal menghapus remember_token: " . $stmt->error);
            }
            $stmt->close();
        } else {
            log_message("Prepare query gagal untuk menghapus token: " . $conn->error);
        }
        
        // Catat log logout di ajlog_login
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $log_sql = "INSERT INTO ajlog_login (telepon, status, keterangan, ip_address, waktu_login) 
                   VALUES (?, 'success', 'Logout berhasil', ?, NOW())";
        $log_stmt = $conn->prepare($log_sql);
        if ($log_stmt) {
            $log_stmt->bind_param("ss", $telepon, $ip_address);
            if ($log_stmt->execute()) {
                log_message("Log logout sukses dicatat untuk telepon: '$telepon'");
            } else {
                log_message("Gagal mencatat log logout: " . $log_stmt->error);
            }
            $log_stmt->close();
        } else {
            log_message("Prepare query log logout gagal: " . $conn->error);
        }
        
        $conn->close();
    } else {
        log_message("Tidak ada driver_telepon di session, melewati penghapusan token");
    }
}

// Hapus cookie remember_token dan driver_identifier
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, "/", "antarjemput.id", true, true);
    log_message("Cookie remember_token dihapus");
}
if (isset($_COOKIE['driver_identifier'])) {
    setcookie('driver_identifier', '', time() - 3600, "/", "antarjemput.id", true, true);
    log_message("Cookie driver_identifier dihapus");
}

// Hapus semua data session
$_SESSION = array();

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
    log_message("Cookie session dihapus");
}

// Hancurkan session
session_destroy();
log_message("Session dihancurkan");

// Redirect ke halaman login dengan parameter logout=success
header("Location: https://antarjemput.id/driver/login?logout=success");
exit();
?>