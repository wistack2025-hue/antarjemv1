<?php
include 'config.php';

header('Content-Type: application/json');

if (isset($_GET['idlocation'])) {
    $idlocation = intval($_GET['idlocation']);
    
    $sql = "SELECT kode_zona FROM ajlocations WHERE idlocations = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idlocation);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(['success' => true, 'kode_zona' => $data['kode_zona']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lokasi tidak ditemukan atau tidak aktif']);
    }
    
    $stmt->close();
} elseif (isset($_GET['id_pickup']) && isset($_GET['id_dropoff'])) {
    $id_pickup = intval($_GET['id_pickup']);
    $id_dropoff = intval($_GET['id_dropoff']);
    
    $sql = "SELECT harga_driver, harga_hotel FROM ajmatrix_price WHERE idlocations_asal = ? AND idlocations_tujuan = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id_pickup, $id_dropoff);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(['success' => true, 'harga_driver' => $data['harga_driver'], 'harga_hotel' => $data['harga_hotel']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Harga tidak ditemukan untuk rute ini']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Parameter tidak lengkap']);
}

$conn->close();
?>