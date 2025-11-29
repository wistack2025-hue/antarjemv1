<?php
// proses.php - VERSION FINAL YANG DIPERBAIKI
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set header untuk response JSON
header('Content-Type: application/json');

// Koneksi database
$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]);
    exit();
}

// Fungsi untuk menghasilkan UUID
function generateUUID() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

// Fungsi untuk menghasilkan kode driver
function generateKodeDriver($conn) {
    $prefix = "AJD";
    $date_part = date("Ymd");
    
    $sql = "SELECT kode_driver FROM ajdrivers WHERE kode_driver LIKE '$prefix$date_part%' ORDER BY kode_driver DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $last_code = $result->fetch_assoc()['kode_driver'];
        $last_sequence = intval(substr($last_code, -3));
        $new_sequence = $last_sequence + 1;
    } else {
        $new_sequence = 1;
    }
    
    $sequence_part = str_pad($new_sequence, 3, "0", STR_PAD_LEFT);
    return $prefix . $date_part . $sequence_part;
}

// Fungsi untuk mendapatkan kredensial WhatsApp API dari database
function getWhatsAppCredentials($conn) {
    $sql = "SELECT apiwa FROM ajapi_wa WHERE status = 'aktif'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['apiwa'];
    }
    
    return false;
}

// Fungsi untuk mengirim pesan WhatsApp
function sendWhatsAppMessage($conn, $telepon, $kode_driver, $nama) {
    // Dapatkan kredensial API dari database
    $apiKey = getWhatsAppCredentials($conn);
    
    if (!$apiKey) {
        return false; // Gagal mendapatkan kredensial API
    }
    
    // Format nomor telepon (hapus karakter selain angka, pastikan format 62)
    $telepon = preg_replace('/[^0-9]/', '', $telepon);
    if (substr($telepon, 0, 1) === '0') {
        $telepon = '62' . substr($telepon, 1);
    }
    
    $message = "Halo $nama!\nPendaftaran Anda sebagai Driver Antar Jemput berhasil.\n\nKode Driver Anda: *$kode_driver*\n\nSimpan kode driver Anda. Klik link berikut untuk login:\nhttps://antarjemput.id/driver/login\n\nTerima kasih telah bergabung!";
    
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

// Proses form jika data dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan sanitasi data input
    $nama = $conn->real_escape_string($_POST['nama']);
    $telepon = $conn->real_escape_string($_POST['telepon']);
    $password = $conn->real_escape_string($_POST['password']);
    $jenis_kendaraan = $conn->real_escape_string($_POST['jenis_kendaraan']);
    $nomor_unit = $conn->real_escape_string($_POST['nomor_unit']);
    $kode_referral = isset($_POST['kode_referral']) ? $conn->real_escape_string($_POST['kode_referral']) : '';
    
    // Validasi data
    $errors = [];
    
    if (empty($nama)) {
        $errors[] = "Nama lengkap harus diisi";
    }
    
if (empty($telepon)) {
    $errors[] = "Nomor WhatsApp harus diisi";
} elseif (!preg_match('/^[0-9]+$/', $telepon) || strlen($telepon) < 9 || strlen($telepon) > 15) {
    $errors[] = "Nomor WhatsApp harus 9-15 digit dan hanya berisi angka";
} else {
    // Cek apakah nomor telepon sudah terdaftar
    $check_telepon = $conn->query("SELECT telepon FROM ajdrivers WHERE telepon = '$telepon'");
    if ($check_telepon && $check_telepon->num_rows > 0) {
        $errors[] = "Nomor telepon sudah terdaftar. Gunakan nomor telepon lain.";
    }
}
    if (empty($password)) {
        $errors[] = "Kata sandi harus diisi";
    } elseif (strlen($password) < 6) {
        $errors[] = "Kata sandi harus minimal 6 karakter";
    }
    
    if (empty($jenis_kendaraan)) {
        $errors[] = "Jenis kendaraan harus diisi";
    }
    
    if (empty($nomor_unit)) {
        $errors[] = "Nomor unit harus diisi";
    } else {
        // Cek apakah nomor unit sudah terdaftar
        $check_unit = $conn->query("SELECT nomor_unit FROM ajdrivers WHERE nomor_unit = '$nomor_unit'");
        if ($check_unit && $check_unit->num_rows > 0) {
            $errors[] = "Nomor unit sudah terdaftar. Gunakan nomor unit lain.";
        }
    }
    
    // Jika tidak ada error, proses pendaftaran
    if (empty($errors)) {
        // Hash password menggunakan Bcrypt
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Generate UUID dan kode driver
        $uuid_driver = generateUUID();
        $kode_driver = generateKodeDriver($conn);
        
        // Set status default
        $status_akun = "Aktif";
        $akun_verifikasi = "Belum Terverifikasi";
        $tanggal_daftar = date("Y-m-d");
        
        // Query untuk memasukkan data driver baru
        $sql = "INSERT INTO ajdrivers (
            uuid_driver, 
            jenis_kendaraan, 
            nama, 
            telepon, 
            password, 
            kode_driver, 
            tanggal_daftar, 
            nomor_unit, 
            status_akun, 
            akun_verifikasi, 
            kode_referral
        ) VALUES (
            '$uuid_driver', 
            '$jenis_kendaraan', 
            '$nama', 
            '$telepon', 
            '$hashed_password', 
            '$kode_driver', 
            '$tanggal_daftar', 
            '$nomor_unit', 
            '$status_akun', 
            '$akun_verifikasi', 
            '$kode_referral'
        )";
        
        if ($conn->query($sql)) {
            // Pendaftaran berhasil, kirim pesan WhatsApp
            $waResponse = sendWhatsAppMessage($conn, $telepon, $kode_driver, $nama);
            
            // Simpan kode driver dan UUID di session
            $_SESSION['kode_driver'] = $kode_driver;
            $_SESSION['uuid_driver'] = $uuid_driver;
            
            // Kirim response JSON sukses
            echo json_encode([
                'success' => true,
                'kode_driver' => $kode_driver,
                'message' => 'Pendaftaran berhasil! Kode driver: ' . $kode_driver
            ]);
            exit();
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan database: ' . $conn->error
            ]);
            exit();
        }
    } else {
        // Jika ada error
        echo json_encode([
            'success' => false,
            'message' => implode('\n', $errors)
        ]);
        exit();
    }
} else {
    // Jika bukan metode POST
    echo json_encode([
        'success' => false,
        'message' => 'Metode request tidak valid'
    ]);
    exit();
}

// Tutup koneksi
$conn->close();
?>