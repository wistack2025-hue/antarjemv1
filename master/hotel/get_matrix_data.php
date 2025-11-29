<?php
include 'config.php';
header('Content-Type: application/json');

$matrix_sql = "SELECT kode_matrix, kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel 
               FROM ajmatrix_price WHERE is_active = 1";
$matrix_result = $conn->query($matrix_sql);

$matrixData = [];
if ($matrix_result && $matrix_result->num_rows > 0) {
    while($matrix = $matrix_result->fetch_assoc()) {
        $key = $matrix['kode_zona_asal'] . '-' . $matrix['kode_zona_tujuan'];
        $matrixData[$key] = $matrix;
    }
}

echo json_encode($matrixData);
?>