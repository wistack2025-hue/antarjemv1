<?php
header('Content-Type: application/json');
include 'config.php';

$kode_zona_asal = isset($_GET['zona_asal']) ? clean_input($_GET['zona_asal']) : '';
$kode_zona_tujuan = isset($_GET['zona_tujuan']) ? clean_input($_GET['zona_tujuan']) : '';

if (empty($kode_zona_asal) || empty($kode_zona_tujuan)) {
    echo json_encode(['success' => false, 'message' => 'Zona asal atau tujuan tidak valid']);
    exit;
}

function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$sql = "SELECT harga_driver FROM ajmatrix_price WHERE kode_zona_asal = ? AND kode_zona_tujuan = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Error preparing statement']);
    exit;
}
$stmt->bind_param("ss", $kode_zona_asal, $kode_zona_tujuan);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    echo json_encode(['success' => true, 'harga' => $data['harga_driver']]);
} else {
    echo json_encode(['success' => false, 'message' => 'Harga tidak ditemukan untuk zona ini']);
}

$stmt->close();
$conn->close();
?>