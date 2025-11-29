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
    echo json_encode(['success' => false, 'message' => 'Nomor telepon dan kode OTP tidak boleh kosong']);
    exit();
}

// Format phone number
$telepon = preg_replace('/[^0-9]/', '', $telepon);
if (substr($telepon, 0, 1) === '0') {
    $telepon = '62' . substr($telepon, 1);
}

// Verify OTP
$sql = "SELECT idotp, waktu_kadaluarsa 
        FROM ajotpdriver 
        WHERE telepon = ? 
        AND kode_otp = ? 
        AND digunakan = 0 
        AND waktu_kadaluarsa > NOW()";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $telepon, $kode_otp);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Kode OTP tidak valid, sudah digunakan, atau telah kedaluwarsa']);
    exit();
}

// Mark OTP as used
$otp_data = $result->fetch_assoc();
$otp_id = $otp_data['idotp'];

$sql_update = "UPDATE ajotpdriver SET digunakan = 1 WHERE idotp = ?";
$stmt_update = $conn->prepare($sql_update);
$stmt_update->bind_param('i', $otp_id);
$stmt_update->execute();

echo json_encode(['success' => true, 'message' => 'Kode OTP berhasil diverifikasi']);

$stmt->close();
$stmt_update->close();
$conn->close();
?>