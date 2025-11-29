<?php
include 'config.php';

echo "<h3>Data di tabel ajmatrix_price</h3>";

$sql = "SELECT kode_matrix, kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel, is_active 
        FROM ajmatrix_price 
        ORDER BY kode_zona_asal, kode_zona_tujuan";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Kode Matrix</th><th>Zona Asal</th><th>Zona Tujuan</th><th>Harga Driver</th><th>Harga Hotel</th><th>Aktif</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['kode_matrix'] . "</td>";
        echo "<td>" . $row['kode_zona_asal'] . "</td>";
        echo "<td>" . $row['kode_zona_tujuan'] . "</td>";
        echo "<td>" . $row['harga_driver'] . "</td>";
        echo "<td>" . $row['harga_hotel'] . "</td>";
        echo "<td>" . $row['is_active'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data di tabel matrix_price";
}

echo "<h3>Data di tabel ajlocations</h3>";

$sql2 = "SELECT idlocations, nama_lokasi, kode_zona, kategori, is_active 
         FROM ajlocations 
         WHERE is_active = 1 
         ORDER BY kode_zona, nama_lokasi";
$result2 = $conn->query($sql2);

if ($result2->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nama Lokasi</th><th>Kode Zona</th><th>Kategori</th><th>Aktif</th></tr>";
    while($row = $result2->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['idlocations'] . "</td>";
        echo "<td>" . $row['nama_lokasi'] . "</td>";
        echo "<td>" . $row['kode_zona'] . "</td>";
        echo "<td>" . $row['kategori'] . "</td>";
        echo "<td>" . $row['is_active'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data lokasi aktif";
}
?>