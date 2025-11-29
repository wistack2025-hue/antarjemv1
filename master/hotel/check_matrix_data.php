<?php
include 'config.php';

echo "<h3>🔍 CHECK DATA MATRIX PRICE</h3>";

// Cek struktur tabel
echo "<h4>Struktur Tabel ajmatrix_price:</h4>";
$structure_sql = "DESCRIBE ajmatrix_price";
$structure_result = $conn->query($structure_sql);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while($row = $structure_result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Cek data matrix
echo "<h4>Data di ajmatrix_price:</h4>";
$data_sql = "SELECT kode_matrix, kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel, is_active 
             FROM ajmatrix_price 
             ORDER BY kode_zona_asal, kode_zona_tujuan";
$data_result = $conn->query($data_sql);

if ($data_result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Kode Matrix</th><th>Zona Asal</th><th>Zona Tujuan</th><th>Harga Driver</th><th>Harga Hotel</th><th>Aktif</th></tr>";
    while($row = $data_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['kode_matrix'] . "</td>";
        echo "<td>" . $row['kode_zona_asal'] . "</td>";
        echo "<td>" . $row['kode_zona_tujuan'] . "</td>";
        echo "<td>Rp " . number_format($row['harga_driver'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['harga_hotel'], 0, ',', '.') . "</td>";
        echo "<td>" . ($row['is_active'] ? '✅' : '❌') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Tidak ada data di tabel matrix_price!</p>";
}

// Cek data locations
echo "<h4>Data Lokasi Aktif (ajlocations):</h4>";
$loc_sql = "SELECT idlocations, nama_lokasi, kode_zona, kategori 
            FROM ajlocations 
            WHERE is_active = 1 
            ORDER BY kode_zona, nama_lokasi";
$loc_result = $conn->query($loc_sql);

if ($loc_result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Nama Lokasi</th><th>Kode Zona</th><th>Kategori</th></tr>";
    while($row = $loc_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['idlocations'] . "</td>";
        echo "<td>" . $row['nama_lokasi'] . "</td>";
        echo "<td>" . $row['kode_zona'] . "</td>";
        echo "<td>" . $row['kategori'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Tidak ada lokasi aktif!</p>";
}

echo "<hr>";
echo "<h4>💡 REKOMENDASI:</h4>";
echo "<p>Pastikan:</p>";
echo "<ol>";
echo "<li>Ada data di tabel <code>ajmatrix_price</code></li>";
echo "<li>Kolom <code>kode_zona_asal</code> dan <code>kode_zona_tujuan</code> ada</li>";
echo "<li>Data matrix memiliki <code>is_active = 1</code></li>";
echo "<li>Kode zona di matrix match dengan kode zona di locations</li>";
echo "</ol>";
?>