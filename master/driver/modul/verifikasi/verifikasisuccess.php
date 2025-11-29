<style>

.content {
    padding: 10px;
    background-color: #f8f9fa;
}

.form-note {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border-left: 4px solid #2196f3;
    border-radius: 8px;
    padding: 15px;
    display: flex;
    align-items: center;
    color: #0d47a1;
    font-size: 15px;
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}

.form-note:hover {
    transform: translateY(-2px);
}

.form-note i {
    color: #2196f3;
    margin-right: 12px;
    font-size: 20px;
}

h2 {
    color: #1a237e;
    font-size: 24px;
    margin-bottom: 20px;
    font-weight: 600;
}

.driver-table {
    width: 100%;
    border-collapse: collapse;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.driver-table th,
.driver-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

.driver-table th {
    background-color: #2196f3;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 14px;
}

.driver-table td {
    color: #333;
    font-size: 15px;
}

.driver-table tr:nth-child(even) {
    background-color: #f8f9fa;
}

.driver-table tr:hover {
    background-color: #e3f2fd;
    transition: background-color 0.3s ease;
}

@media (max-width: 600px) {
    .content {
        padding: 15px;
    }

    .driver-table th,
    .driver-table td {
        padding: 10px;
        font-size: 14px;
    }

    h2 {
        font-size: 20px;
    }
}
</style>

<?php
// Koneksi ke database
include 'config.php';

// Ambil kode driver dari parameter URL


// Query untuk mengambil data driver
$query = "SELECT jenis_kendaraan, nama, telepon, kode_driver, tanggal_daftar, nomor_unit FROM ajdrivers WHERE kode_driver = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $driver_kode);
$stmt->execute();
$result = $stmt->get_result();

// Periksa apakah data ditemukan
if ($result->num_rows === 0) {
    die("Data driver tidak ditemukan");
}

$driver = $result->fetch_assoc();
?>

<div class="content">
    <div class="form-note">
        <i class="fas fa-info-circle"></i>
        Akun anda sudah terverifikasi.
    </div>
    
    <h2>Data Driver</h2>
    
    <table class="driver-table">
    
        <tr>
            <td><strong>Kode Driver</strong></td>
            <td><?php echo htmlspecialchars($driver['kode_driver']); ?></td>
        </tr>
        <tr>
            <td><strong>Nama</strong></td>
            <td><?php echo htmlspecialchars($driver['nama']); ?></td>
        </tr>
        <tr>
            <td><strong>Telepon</strong></td>
            <td><?php echo htmlspecialchars($driver['telepon']); ?></td>
        </tr>
        <tr>
            <td><strong>Jenis Kendaraan</strong></td>
            <td><?php echo htmlspecialchars($driver['jenis_kendaraan']); ?></td>
        </tr>
        <tr>
            <td><strong>Nomor Unit</strong></td>
            <td><?php echo htmlspecialchars($driver['nomor_unit']); ?></td>
        </tr>
        <tr>
            <td><strong>Tanggal Daftar</strong></td>
            <td><?php echo htmlspecialchars($driver['tanggal_daftar']); ?></td>
        </tr>
    </table>
</div>

<?php
// Tutup koneksi
$stmt->close();
$conn->close();
?>