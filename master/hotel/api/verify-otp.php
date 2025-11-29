<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

// Database connection
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Process request
$input = json_decode(file_get_contents('php://input'), true);
$telepon = $input['telepon'] ?? '';
$kode_otp = $input['kode_otp'] ?? '';

if (empty($telepon) || empty($kode_otp)) {
    echo json_encode(['success' => false, 'message' => 'Nomor telepon atau kode OTP tidak boleh kosong']);
    exit();
}

// Clean the phone number
$telepon = preg_replace('/[^0-9]/', '', $telepon);

// Normalize phone number: convert 0 or 62 to 628
if (substr($telepon, 0, 1) === '0') {
    $telepon = '628' . substr($telepon, 1);
} elseif (substr($telepon, 0, 2) === '62' && strlen($telepon) > 2) {
    $telepon = '628' . substr($telepon, 2);
}

// Validate phone number
if (!preg_match('/^628\d{8,13}$/', $telepon)) {
    echo json_encode(['success' => false, 'message' => 'Format nomor telepon tidak valid']);
    exit();
}

// Validate OTP format
if (!preg_match('/^\d{4}$/', $kode_otp)) {
    echo json_encode(['success' => false, 'message' => 'Kode OTP harus 4 digit angka']);
    exit();
}

// Check OTP in ajotp
$sql = "SELECT idotp FROM ajotp WHERE telepon = ? AND kode_otp = ? AND digunakan = 0 AND waktu_kadaluarsa > NOW() AND keterangan = 'lupa password hotel'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $telepon, $kode_otp);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Kode OTP tidak valid atau telah kedaluwarsa']);
    exit();
}

// Mark OTP as used
$otp_id = $result->fetch_assoc()['idotp'];
$sql = "UPDATE ajotp SET digunakan = 1 WHERE idotp = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $otp_id);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Gagal memverifikasi OTP']);
    exit();
}

echo json_encode(['success' => true]);
$stmt->close();
$conn->close();
?>