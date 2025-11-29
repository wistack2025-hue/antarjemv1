<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Pastikan tidak ada output sebelum header
if (ob_get_level()) ob_clean();

// Mulai session hanya jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    session_regenerate_id(true);
}

function log_message($message) {
    $log_file = dirname(__FILE__) . '/debug.log';
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, $log_file);
}

// Log awal
log_message("=== PROSES VERIFIKASI OTP DIMULAI ===");

// Koneksi database
$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

log_message("Mencoba koneksi database");
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    log_message("Koneksi gagal: " . $conn->connect_error);
    header("Location: verify-otp?error=db_connection");
    exit();
}
log_message("Database terkoneksi");

// Proses verifikasi OTP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pastikan session tersedia
    if (!isset($_SESSION['otp_phone']) || !isset($_SESSION['driver_id'])) {
        log_message("Session tidak ditemukan");
        header("Location: login?error=session_expired");
        exit();
    }
    
    $otp_code = isset($_POST['otp_code']) ? trim($_POST['otp_code']) : '';
    $telepon = $_SESSION['otp_phone'];
    
    log_message("OTP dari form: '$otp_code'");
    log_message("Telepon dari session: '$telepon'");

    // Validasi OTP
    if (empty($otp_code) || strlen($otp_code) !== 6) {
        log_message("OTP tidak valid: '$otp_code'");
        header("Location: verify-otp?error=invalid_otp");
        exit();
    }

    // Cek OTP di database
    $current_time = date('Y-m-d H:i:s');
    $sql = "SELECT * FROM ajotp WHERE telepon = ? AND kode_otp = ? AND waktu_kadaluarsa > ? AND digunakan = 0";
    log_message("SQL Query: " . $sql);
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        log_message("Prepare query gagal: " . $conn->error);
        header("Location: verify-otp?error=query_error");
        exit();
    }

    $stmt->bind_param("sss", $telepon, $otp_code, $current_time);
    if (!$stmt->execute()) {
        log_message("Eksekusi query gagal: " . $stmt->error);
        header("Location: verify-otp?error=query_error");
        exit();
    }

    $result = $stmt->get_result();
    $num_rows = $result->num_rows;
    log_message("Jumlah OTP valid ditemukan: " . $num_rows);
    
   if ($result && $num_rows > 0) {
    $otp_data = $result->fetch_assoc();
    log_message("OTP valid ditemukan: " . print_r($otp_data, true));
    
    // Tandai OTP sebagai digunakan
    $update_sql = "UPDATE ajotp SET digunakan = 1 WHERE idotp = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("i", $otp_data['idotp']);
    $update_stmt->execute();
    $update_stmt->close();
    
    // Set session lengkap untuk login
    $_SESSION['driver_telepon'] = $telepon;
    $_SESSION['driver_status'] = 'Aktif';
    $_SESSION['driver_kode'] = $_SESSION['driver_kode'] ?? '';
    $_SESSION['nomor_unit'] = $_SESSION['nomor_unit'] ?? '';
    
    // GENERATE REMEMBER TOKEN JIKA ADA CHECKBOX "INGAT SAYA"
    if (isset($_POST['remember_me']) && $_POST['remember_me'] === 'on') {
        $remember_token = bin2hex(random_bytes(32)); // Token acak 64 karakter
        $remember_expire = date('Y-m-d H:i:s', strtotime('+1 month')); // Expire 1 bulan
        
        // Update token remember di database
        $update_token_sql = "UPDATE ajdrivers SET remember_token = ?, remember_expire = ? WHERE telepon = ?";
        $update_token_stmt = $conn->prepare($update_token_sql);
        $update_token_stmt->bind_param("sss", $remember_token, $remember_expire, $telepon);
        
        if ($update_token_stmt->execute()) {
            // Set cookie remember me (expire 30 hari)
            setcookie('remember_token', $remember_token, time() + (30 * 24 * 60 * 60), "/", "antarjemput.id", true, true);
            setcookie('driver_identifier', $telepon, time() + (30 * 24 * 60 * 60), "/", "antarjemput.id", true, true);
            log_message("Remember token berhasil disimpan: " . $remember_token);
        } else {
            log_message("Gagal menyimpan remember token: " . $update_token_stmt->error);
        }
        $update_token_stmt->close();
    }
    
    // Catat log login sukses
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $log_sql = "INSERT INTO ajlog_login (iddriver, uuid_driver, telepon, status, keterangan, ip_address) 
               VALUES (?, ?, ?, 'success', 'Login berhasil dengan OTP', ?)";
    $log_stmt = $conn->prepare($log_sql);
    $log_stmt->bind_param("isss", $_SESSION['driver_id'], $_SESSION['driver_uuid'], $telepon, $ip_address);
    $log_stmt->execute();
    $log_stmt->close();
    
    log_message("Login berhasil, redirect ke dashboard");
    
    // Redirect ke dashboard
    header("Location: https://antarjemput.id/driver/dashboard");
    exit();
}
 else {
        log_message("OTP tidak valid atau telah kadaluarsa");
        
        // Catat log login gagal
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $log_sql = "INSERT INTO ajlog_login (telepon, status, keterangan, ip_address) 
                   VALUES (?, 'failed', 'OTP tidak valid', ?)";
        $log_stmt = $conn->prepare($log_sql);
        $log_stmt->bind_param("ss", $telepon, $ip_address);
        $log_stmt->execute();
        $log_stmt->close();
        
        header("Location: verify-otp?error=invalid_otp");
        exit();
    }

    $stmt->close();
} else {
    log_message("Bukan request POST");
    header("Location: login?error=invalid_request");
    exit();
}

$conn->close();
log_message("=== PROSES VERIFIKASI OTP SELESAI ===");
?>