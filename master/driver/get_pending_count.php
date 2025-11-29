<?php
include 'config.php';
header('Content-Type: application/json');

// Ambil jumlah semua order dengan status 'Menunggu'
$pending_count = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as pending_count FROM ajorders WHERE status_order = 'Menunggu'");
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $pending_count = $row['pending_count'];
} else {
    // Log error jika query gagal
    error_log("[" . date('Y-m-d H:i:s') . "] Gagal mengambil pending_count untuk semua order Menunggu\n", 3, "debug.log");
}
$stmt->close();
$conn->close();

// Kembalikan data dalam format JSON
echo json_encode(['pending_count' => $pending_count]);
?>