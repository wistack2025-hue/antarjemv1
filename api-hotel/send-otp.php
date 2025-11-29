<?php
require_once 'config.php';

$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

function getWhatsAppCredentials($conn) {
    $sql = "SELECT apiwa FROM ajapi_wa WHERE status = 'aktif'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['apiwa'];
    }
    return false;
}

function sendWhatsAppMessage($conn, $telepon, $kode_otp, $nama_hotel) {
    $apiKey = getWhatsAppCredentials($conn);
    if (!$apiKey) {
        return false;
    }

    $telepon = preg_replace('/[^0-9]/', '', $telepon);
    if (substr($telepon, 0, 1) === '0') {
        $telepon = '62' . substr($telepon, 1);
    }

    $message = "Halo $nama_hotel!\nKode OTP untuk reset password sistem manajemen Hotel Elite: *$kode_otp*\n\nKode ini berlaku selama 5 menit. Jangan bagikan kode ini kepada siapapun.";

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
    return $response !== false;
}

$input = json_decode(file_get_contents('php://input'), true);
$telepon = $input['telepon'] ?? '';
$is_resend = $input['is_resend'] ?? false;

if (empty($telepon)) {
    echo json_encode(['success' => false, 'message' => 'Nomor telepon tidak boleh kosong']);
    exit();
}

$telepon = preg_replace('/[^0-9]/', '', $telepon);
if (!preg_match('/^(08|628)\d{8,13}$/', $telepon)) {
    echo json_encode(['success' => false, 'message' => 'Format nomor telepon tidak valid']);
    exit();
}

if (substr($telepon, 0, 1) === '0') {
    $telepon = '62' . substr($telepon, 1);
}

$sql = "SELECT idhotel, nama_hotel FROM ajhotels WHERE telepon = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $telepon);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Nomor telepon tidak terdaftar']);
    exit();
}

$hotel = $result->fetch_assoc();
$hotel_id = $hotel['idhotel'];
$nama_hotel = $hotel['nama_hotel'];

if ($is_resend) {
    $sql = "SELECT idotp FROM ajotp WHERE telepon = ? AND digunakan = 0 AND waktu_kadaluarsa > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $telepon);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Kode OTP masih berlaku, silakan gunakan kode tersebut']);
        exit();
    }
}

$kode_otp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
$waktu_dibuat = date('Y-m-d H:i:s');
$waktu_kadaluarsa = date('Y-m-d H:i:s', strtotime('+5 minutes'));
$keterangan = 'lupa password hotel';

$sql = "INSERT INTO ajotp (telepon, kode_otp, waktu_dibuat, waktu_kadaluarsa, digunakan, keterangan) VALUES (?, ?, ?, ?, 0, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sssss', $telepon, $kode_otp, $waktu_dibuat, $waktu_kadaluarsa, $keterangan);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan OTP']);
    exit();
}

$otp_id = $conn->insert_id;

if (sendWhatsAppMessage($conn, $telepon, $kode_otp, $nama_hotel)) {
    echo json_encode(['success' => true, 'otp_id' => $otp_id, 'hotel_id' => $hotel_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengirim OTP melalui WhatsApp']);
}

$stmt->close();
$conn->close();
?>







