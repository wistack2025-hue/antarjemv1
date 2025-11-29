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
log_message("=== PROSES KIRIM ULANG OTP DIMULAI ===");

// Koneksi database
$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

log_message("Mencoba koneksi database");
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    log_message("Koneksi gagal: " . $conn->connect_error);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}
log_message("Database terkoneksi");

// Fungsi untuk menghasilkan OTP
function generateOTP($length = 6) {
    return str_pad(rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
}

// Fungsi untuk mengirim OTP via WhatsApp
function sendOTP($conn, $telepon, $nama, $otp) {
    // Dapatkan kredensial API dari database
    $apiKey = getWhatsAppCredentials($conn);
    
    if (!$apiKey) {
        return false; // Gagal mendapatkan kredensial API
    }
    
    $message = "Halo $nama! Kode OTP Anda untuk login ke AntarJemputKu adalah: *$otp*\n\nKode ini berlaku selama 10 menit. Jangan berikan kode ini kepada siapapun.\n\nTerima kasih!";
    
    $curl = curl_init();
    
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://app.saungwa.com/api/create-message',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'appkey' => $apiKey,
            'authkey' => 's7HfEDAzPRIKMsuR5dHO2Gl7ijoXAERDjQlA10HjYBzBcsayGW',
            'to' => $telepon,
            'message' => $message,
            'sandbox' => 'false'
        ),
    ));
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    return $response;
}

// Fungsi untuk mendapatkan kredensial WhatsApp
function getWhatsAppCredentials($conn) {
    $sql = "SELECT apiwa FROM ajapi_wa WHERE status = 'aktif'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['apiwa'];
    }
    
    return false;
}

// Proses kirim ulang OTP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pastikan session tersedia
    if (!isset($_SESSION['otp_phone']) || !isset($_SESSION['driver_nama'])) {
        log_message("Session tidak ditemukan untuk kirim ulang OTP");
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Session expired']);
        exit();
    }
    
    $telepon = $_SESSION['otp_phone'];
    $nama = $_SESSION['driver_nama'];
    
    log_message("Kirim ulang OTP untuk: '$telepon'");

    // Generate OTP baru
    $otp = generateOTP();
    $waktu_kadaluarsa = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    
    // Simpan OTP ke database
    $sql_otp = "INSERT INTO ajotp (telepon, kode_otp, waktu_kadaluarsa) VALUES (?, ?, ?)";
    $stmt_otp = $conn->prepare($sql_otp);
    
    if ($stmt_otp) {
        $stmt_otp->bind_param("sss", $telepon, $otp, $waktu_kadaluarsa);
        if ($stmt_otp->execute()) {
            log_message("OTP baru berhasil disimpan: $otp untuk $telepon");
            
            // Kirim OTP via WhatsApp
            $sendResult = sendOTP($conn, $telepon, $nama, $otp);
            log_message("Hasil pengiriman OTP: " . $sendResult);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'OTP sent successfully']);
            exit();
        } else {
            log_message("Gagal menyimpan OTP: " . $stmt_otp->error);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Failed to save OTP']);
            exit();
        }
        $stmt_otp->close();
    } else {
        log_message("Prepare query OTP gagal: " . $conn->error);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit();
    }
} else {
    log_message("Bukan request POST");
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$conn->close();
log_message("=== PROSES KIRIM ULANG OTP SELESAI ===");
?>