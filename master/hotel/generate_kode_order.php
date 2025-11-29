<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'config.php';

header('Content-Type: application/json');

function generateKodeOrder($conn) {
    $prefix = "AJORD";
    $date_part = date('Ymd');
    
    $sql = "SELECT kode_booking FROM ajorders WHERE kode_booking LIKE '$prefix$date_part%' ORDER BY idorder DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $last_code = $result->fetch_assoc()['kode_booking'];
        $last_number = intval(substr($last_code, -3));
        $new_number = str_pad($last_number + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $new_number = '001';
    }
    
    return $prefix . $date_part . $new_number;
}

$kode_booking = generateKodeOrder($conn);

echo json_encode([
    'success' => true,
    'kode_booking' => $kode_booking
]);
?>