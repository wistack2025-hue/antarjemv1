<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_start();
session_start();
session_regenerate_id(true);

function log_message($message) {
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, 'debug.log');
}

// Fungsi untuk mencatat log login hotel
function log_hotel_login($conn, $idhotel, $uuid_hotel, $username, $status, $keterangan) {
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    $sql = "INSERT INTO ajlog_hotel (idhotel, uuid_hotel, username, status, keterangan, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("issssss", $idhotel, $uuid_hotel, $username, $status, $keterangan, $ip_address, $user_agent);
        $stmt->execute();
        $stmt->close();
        return true;
    }
    return false;
}

// Koneksi database
$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

log_message("Mencoba koneksi database");
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    log_message("Koneksi gagal: " . $conn->connect_error);
    header("Location: login?error=db_connection&message=" . urlencode("Gagal konek ke database: " . $conn->connect_error));
    exit();
}
log_message("Database terkoneksi");

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    log_message("Coba login: username='$username'");

    if (empty($username) || empty($password)) {
        log_message("Username atau password kosong");
        log_hotel_login($conn, 0, '', $username, 'failed', 'Username atau password kosong');
        header("Location: login?error=empty_fields");
        exit();
    }

    // Menggunakan tabel ajhotels dan field is_active = 1
    $sql = "SELECT * FROM ajhotels WHERE username = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        log_message("Prepare query gagal: " . $conn->error);
        log_hotel_login($conn, 0, '', $username, 'failed', 'Prepare query gagal: ' . $conn->error);
        header("Location: login?error=query_error&message=" . urlencode("Prepare query gagal: " . $conn->error));
        exit();
    }

    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        log_message("Eksekusi query gagal: " . $stmt->error);
        log_hotel_login($conn, 0, '', $username, 'failed', 'Eksekusi query gagal: ' . $stmt->error);
        header("Location: login?error=query_error&message=" . urlencode("Eksekusi query gagal: " . $stmt->error));
        exit();
    }

    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        log_message("User ditemukan: " . $row['username']);
        
        if (password_verify($password, $row['password'])) {
            // Set session
            $_SESSION['hotel_id'] = $row['idhotel'];
            $_SESSION['hotel_uuid'] = $row['uuid_hotel'];
            $_SESSION['hotel_username'] = $row['username'];
            $_SESSION['hotel_name'] = $row['nama_hotel'];
            $_SESSION['hotel_alamat'] = $row['alamat'];
            $_SESSION['kode_hotel'] = $row['kode_hotel'];
            
            // Catat log login sukses
            log_hotel_login($conn, $row['idhotel'], $row['uuid_hotel'], $username, 'success', 'Login berhasil');
            log_message("Login sukses untuk $username");
            
            // Bersihkan buffer sebelum redirect
            ob_end_clean();
            header("Location: dashboard");
            exit();
        } else {
            // Catat log login gagal
            log_hotel_login($conn, 0, '', $username, 'failed', 'Password salah');
            log_message("Verifikasi password gagal untuk username: $username");
            header("Location: login?error=invalid_credentials");
            exit();
        }
    } else {
        // Catat log login gagal
        log_hotel_login($conn, 0, '', $username, 'failed', 'User tidak ditemukan atau tidak aktif');
        log_message("User tidak ditemukan atau status tidak aktif untuk username: $username");
        header("Location: login?error=invalid_credentials");
        exit();
    }

    $stmt->close();
} else {
    log_message("Tidak ada data POST login");
    header("Location: login?error=invalid_request");
    exit();
}

$conn->close();
?>