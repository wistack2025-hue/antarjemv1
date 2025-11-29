<?php
// register.php

// Header untuk mengizinkan CORS (jika diperlukan)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Siapkan response
$response = ['success' => false, 'message' => ''];

try {
    // Include config.php
    include 'config.php';
    
    // Pastikan koneksi database berhasil
    if (!$conn) {
        throw new Exception("Koneksi database gagal: " . mysqli_connect_error());
    }

    function generateKodeHotel($conn) {
        // Format: AJH + tahun + bulan + tanggal + nomor urut (3 digit)
        $prefix = "AJH" . date("Ymd");
        
        // Hitung jumlah hotel yang dibuat hari ini
        $today = date("Y-m-d");
        $count_sql = "SELECT COUNT(*) as total FROM ajhotels WHERE DATE(created_at) = '$today' OR kode_hotel LIKE '$prefix%'";
        $count_result = $conn->query($count_sql);
        
        if (!$count_result) {
            throw new Exception("Error dalam query: " . $conn->error);
        }
        
        $count_data = $count_result->fetch_assoc();
        $next_number = $count_data['total'] + 1;
        
        // Format kode hotel: AJH20250902001
        return $prefix . str_pad($next_number, 3, '0', STR_PAD_LEFT);
    }

    // Fungsi untuk mendapatkan kredensial WhatsApp API
    function getWhatsAppCredentials($conn) {
        $sql = "SELECT apiwa FROM ajapi_wa WHERE status = 'aktif'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc()['apiwa'];
        }
        
        return false;
    }

    // Fungsi untuk mengirim pesan WhatsApp
    function sendWhatsAppMessage($conn, $telepon, $kode_hotel, $nama_hotel) {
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
        
       $message = "Halo $nama_hotel!\n\nPendaftaran anda berhasil.\n\nKode Hotel Anda: $kode_hotel\n\nSimpan kode hotel Anda. Saat ini status akun Anda menunggu verifikasi. Tim kami akan segera menghubungi pihak hotel untuk konfirmasi data dan mengaktifkan akun Anda sepenuhnya.\n\nTerima kasih telah bergabung!\nantarjemput.id";
        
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

    // Tangani permintaan POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Ambil data dari form
        $nama_hotel = $conn->real_escape_string($_POST['nama_hotel'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $telepon = $conn->real_escape_string($_POST['telepon'] ?? '');
        $alamat = $conn->real_escape_string($_POST['alamat'] ?? '');
        
        // Validasi data
        if (empty($nama_hotel) || empty($email) || empty($telepon) || empty($alamat)) {
            $response['message'] = 'Semua field harus diisi';
            echo json_encode($response);
            exit;
        }
        
        // Validasi duplikat email
        $email_check_sql = "SELECT idhotel FROM ajhotels WHERE email = '$email'";
        $email_check_result = $conn->query($email_check_sql);
        
        if ($email_check_result && $email_check_result->num_rows > 0) {
            $response['message'] = 'Email sudah terdaftar. Silakan gunakan email lain.';
            echo json_encode($response);
            exit;
        }
        
        // Validasi duplikat telepon
        $telepon_check_sql = "SELECT idhotel FROM ajhotels WHERE telepon = '$telepon'";
        $telepon_check_result = $conn->query($telepon_check_sql);
        
        if ($telepon_check_result && $telepon_check_result->num_rows > 0) {
            $response['message'] = 'Nomor telepon sudah terdaftar. Silakan gunakan nomor telepon lain.';
            echo json_encode($response);
            exit;
        }
        
        // Validasi duplikat nama hotel
        $nama_check_sql = "SELECT idhotel FROM ajhotels WHERE nama_hotel = '$nama_hotel'";
        $nama_check_result = $conn->query($nama_check_sql);
        
        if ($nama_check_result && $nama_check_result->num_rows > 0) {
            $response['message'] = 'Nama hotel sudah terdaftar. Silakan gunakan nama hotel lain.';
            echo json_encode($response);
            exit;
        }
        
        // Generate kode hotel
        $kode_hotel = generateKodeHotel($conn);
        $uuid_hotel = uniqid();
        
        // Simpan ke database
        $sql = "INSERT INTO ajhotels (uuid_hotel, kode_hotel, nama_hotel, alamat, telepon, email, is_active) 
                VALUES ('$uuid_hotel', '$kode_hotel', '$nama_hotel', '$alamat', '$telepon', '$email', 0)";
        
        if ($conn->query($sql)) {
            // Kirim notifikasi WhatsApp
            $whatsappResult = sendWhatsAppMessage($conn, $telepon, $kode_hotel, $nama_hotel);
            
            $response['success'] = true;
            $response['message'] = 'Registrasi berhasil';
            $response['kode_hotel'] = $kode_hotel;
            $response['nama_hotel'] = $nama_hotel;
            $response['email'] = $email;
            $response['telepon'] = $telepon;
            $response['whatsapp_sent'] = ($whatsappResult !== false);
        } else {
            throw new Exception('Terjadi kesalahan: ' . $conn->error);
        }
    } else {
        $response['message'] = 'Metode request tidak valid';
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
} finally {
    // Tutup koneksi database jika ada
    if (isset($conn)) {
        $conn->close();
    }
    
    // Keluarkan response
    echo json_encode($response);
    exit;
}
?>