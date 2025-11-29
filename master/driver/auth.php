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
log_message("=== PROSES AUTENTIKASI DIMULAI ===");

// Koneksi database
$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

log_message("Mencoba koneksi database");
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    log_message("Koneksi gagal: " . $conn->connect_error);
    header("Location: login?error=db_connection");
    exit();
}
log_message("Database terkoneksi");

// Cek apakah tabel ajdrivers ada
$check_table = $conn->query("SHOW TABLES LIKE 'ajdrivers'");
if ($check_table->num_rows == 0) {
    log_message("Tabel ajdrivers tidak ditemukan");
    header("Location: login?error=table_missing");
    exit();
}

// Cek apakah tabel ajlog_login ada
$check_log_table = $conn->query("SHOW TABLES LIKE 'ajlog_login'");
if ($check_log_table->num_rows == 0) {
    log_message("Tabel ajlog_login tidak ditemukan");
    header("Location: login?error=table_missing");
    exit();
}

// Proses autentikasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    log_message("Telepon dari form: '$telepon'");
    log_message("Password diterima: [HIDDEN]");

    // Validasi input
    if (empty($telepon)) {
        log_message("Nomor telepon kosong");
        header("Location: login?error=empty_phone");
        exit();
    }

    if (empty($password)) {
        log_message("Kata sandi kosong");
        header("Location: login?error=empty_password");
        exit();
    }

    // Validasi format nomor telepon
    $telepon = preg_replace('/\D/', '', $telepon); // Hapus karakter non-digit
    if (!preg_match('/^62\d{9,13}$/', $telepon)) {
        log_message("Format nomor telepon tidak valid: '$telepon'");
        header("Location: login?error=invalid_phone");
        exit();
    }

    // Cek kredensial di database
    $sql = "SELECT iddriver, uuid_driver,nama,akun_verifikasi, telepon, password, status_akun, kode_driver, nomor_unit 
            FROM ajdrivers 
            WHERE telepon = ? AND status_akun = 'Aktif'";
    log_message("SQL Query: " . str_replace('?', "'$telepon'", $sql));
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        log_message("Prepare query gagal: " . $conn->error);
        header("Location: login?error=query_error&detail=" . urlencode($conn->error));
        exit();
    }

    $stmt->bind_param("s", $telepon);
    if (!$stmt->execute()) {
        log_message("Eksekusi query gagal: " . $stmt->error);
        header("Location: login?error=query_error&detail=" . urlencode($stmt->error));
        exit();
    }

    $result = $stmt->get_result();
    $num_rows = $result->num_rows;
    log_message("Jumlah data ditemukan: " . $num_rows);

    if ($result && $num_rows > 0) {
        $driver = $result->fetch_assoc();
        
        // Verifikasi kata sandi
        if (password_verify($password, $driver['password'])) {
            log_message("Kata sandi valid untuk telepon: '$telepon'");
            
            // Set session
            $_SESSION['driver_id'] = $driver['iddriver'];
            $_SESSION['driver_uuid'] = $driver['uuid_driver'];
            $_SESSION['driver_telepon'] = $driver['telepon'];
            $_SESSION['driver_status'] = $driver['status_akun'];
            $_SESSION['driver_kode'] = $driver['kode_driver'] ?? '';
            $_SESSION['nomor_unit'] = $driver['nomor_unit'] ?? '';
            $_SESSION['nomor_unit'] = $driver['nomor_unit'] ?? '';
            $_SESSION['driver_nama'] = $driver['nama'] ?? '';
            $_SESSION['akun_verifikasi'] = $driver['akun_verifikasi'] ?? '';
            
             
            // Generate remember token otomatis setiap login
            $remember_token = bin2hex(random_bytes(32));
            $remember_expire = date('Y-m-d H:i:s', strtotime('+1 month'));
            
            // Update token remember di database
            $update_token_sql = "UPDATE ajdrivers SET remember_token = ?, remember_expire = ? WHERE telepon = ?";
            $update_token_stmt = $conn->prepare($update_token_sql);
            if (!$update_token_stmt) {
                log_message("Prepare query token gagal: " . $conn->error);
            } else {
                $update_token_stmt->bind_param("sss", $remember_token, $remember_expire, $telepon);
                if ($update_token_stmt->execute()) {
                    // Set cookie remember me (expire 30 hari)
                    setcookie('remember_token', $remember_token, time() + (30 * 24 * 60 * 60), "/", "antarjemput.id", true, true);
                    setcookie('driver_identifier', $telepon, time() + (30 * 24 * 60 * 60), "/", "antarjemput.id", true, true);
                    log_message("Remember token berhasil disimpan: " . substr($remember_token, 0, 10) . "...");
                } else {
                    log_message("Gagal menyimpan remember token: " . $update_token_stmt->error);
                }
                $update_token_stmt->close();
            }
            
            // Catat log login sukses
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $log_sql = "INSERT INTO ajlog_login (iddriver, uuid_driver, telepon, status, keterangan, ip_address, waktu_login) 
                       VALUES (?, ?, ?, 'success', 'Login berhasil dengan kata sandi', ?, NOW())";
            $log_stmt = $conn->prepare($log_sql);
            if ($log_stmt) {
                $log_stmt->bind_param("isss", $driver['iddriver'], $driver['uuid_driver'], $telepon, $ip_address);
                if ($log_stmt->execute()) {
                    log_message("Log login sukses dicatat untuk telepon: '$telepon'");
                } else {
                    log_message("Gagal mencatat log login sukses: " . $log_stmt->error);
                }
                $log_stmt->close();
            } else {
                log_message("Prepare query log sukses gagal: " . $conn->error);
            }
            
            log_message("Login berhasil, redirect ke dashboard");
            
            // Redirect ke dashboard
            header("Location: https://antarjemput.id/driver/dashboard");
            exit();
        } else {
            log_message("Kata sandi tidak valid untuk telepon: '$telepon'");
            
            // Catat log login gagal
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $log_sql = "INSERT INTO ajlog_login (telepon, status, keterangan, ip_address, waktu_login) 
                       VALUES (?, 'failed', 'Kata sandi tidak valid', ?, NOW())";
            $log_stmt = $conn->prepare($log_sql);
            if ($log_stmt) {
                $log_stmt->bind_param("ss", $telepon, $ip_address);
                if ($log_stmt->execute()) {
                    log_message("Log login gagal dicatat untuk telepon: '$telepon'");
                } else {
                    log_message("Gagal mencatat log login gagal: " . $log_stmt->error);
                }
                $log_stmt->close();
            } else {
                log_message("Prepare query log gagal: " . $conn->error);
            }
            
            header("Location: login?error=invalid_credentials");
            exit();
        }
    } else {
        log_message("Akun tidak ditemukan atau tidak aktif untuk telepon: '$telepon'");
        
        // Catat log login gagal
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $log_sql = "INSERT INTO ajlog_login (telepon, status, keterangan, ip_address, waktu_login) 
                   VALUES (?, 'failed', 'Akun tidak ditemukan atau tidak aktif', ?, NOW())";
        $log_stmt = $conn->prepare($log_sql);
        if ($log_stmt) {
            $log_stmt->bind_param("ss", $telepon, $ip_address);
            if ($log_stmt->execute()) {
                log_message("Log login gagal dicatat untuk telepon: '$telepon'");
            } else {
                log_message("Gagal mencatat log login gagal: " . $log_stmt->error);
            }
            $log_stmt->close();
        } else {
            log_message("Prepare query log gagal: " . $conn->error);
        }
        
        header("Location: login?error=invalid_credentials");
        exit();
    }

    $stmt->close();
} else {
    log_message("Bukan request POST");
    header("Location: login?error=invalid_request");
    exit();
}

$conn->close();
log_message("=== PROSES AUTENTIKASI SELESAI ===");
?>