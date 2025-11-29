<?php

// Ambil parameter kode_hotel jika ada
$kode_hotel = isset($_GET['kode_hotel']) ? $_GET['kode_hotel'] : '';

// Query untuk mengambil data statistik
$query = "
    SELECT 
        COUNT(*) AS total_pemesanan,
        SUM(CASE WHEN status_order = 'Selesai' THEN harga_hotel ELSE 0 END) AS total_pendapatan,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS antar_jemput_aktif,
        SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) AS antar_jemput_selesai
    FROM ajorders
";

// Tambahkan WHERE clause jika kode_hotel dipilih
if (!empty($kode_hotel)) {
    $query .= " WHERE kode_hotel = '" . $conn->real_escape_string($kode_hotel) . "'";
}

$result = $conn->query($query);
$stats = $result->fetch_assoc();


?>


<div class="header-section">
                    <div class="floating-elements">
                        <div class="floating-icon" style="top: 20%; left: 80%;"><i class="fas fa-bed"></i></div>
                        <div class="floating-icon" style="top: 60%; left: 10%;"><i class="fas fa-utensils"></i></div>
                        <div class="floating-icon" style="top: 40%; left: 65%;"><i class="fas fa-swimming-pool"></i></div>
                        <div class="floating-icon" style="top: 70%; left: 85%;"><i class="fas fa-wifi"></i></div>
                        <div class="floating-icon" style="top: 30%; left: 15%;"><i class="fas fa-spa"></i></div>
                    </div>
                    <h1 class="hotel-title"><?=  $hotel_name ?></h1>
                    <p class="welcome-text">Selamat datang di sistem manajemen Hotel <b><?=  $hotel_name ?></b>. Pantau aktivitas pemesanan antar jemput</p>
                    <div class="address">
                        <i class="fas fa-map-marker-alt"></i> <?= $alamat ?>
                    </div>
                </div>
                
             <!-- Stats Cards -->
<div class="stats-cards">
    <div class="stat-card">
        <h3>Pemesanan</h3>
        <h2><?php echo $stats['total_pemesanan']; ?></h2>
    </div>
    <div class="stat-card">
        <h3>Total Pendapatan</h3>
        <h2>Rp <?php echo number_format($stats['total_pendapatan'], 0, ',', '.'); ?></h2>
    </div>
    <div class="stat-card">
        <h3>Antar-Jemput Aktif</h3>
        <h2><?php echo $stats['antar_jemput_aktif']; ?></h2>
    </div>
    <div class="stat-card">
        <h3>Antar-Jemput Selesai</h3>
        <h2><?php echo $stats['antar_jemput_selesai']; ?></h2>
    </div>
</div>
                
                
                <!-- Form Input dengan Select2 -->
    <div class="action-btns">
    <a href="pemesanan-add" class="btn">
        <i class="fas fa-plus"></i> Pemesanan Baru
    </a>
</div>
<br>
                <div class="order-management">
                    <div class="section-header">
                        <h2>Data Pemesanan Antar Jemput</h2>

                    </div>
                    <table id="ordersTable" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                        <th>Kode Booking</th>
                        <th>Customer</th>

                        <th>Tanggal Pickup</th>
                        <th>Rute</th>
                        <th>Penumpang</th>
                        <th>Harga Hotel</th>
                        <th>Status Order</th>
                        <th>Status Bayar</th>
                      
                     <th>Status Aktif</th>
                                <th>Perjalanan</th>
                        <!--<th>Aksi</th> -->
                            </tr>
                        </thead>
                        <tbody><?php
// Query untuk mengambil data dari tabel ajorders dengan join ke tabel hotel, lokasi, dan zona, filtered by hotel_id
$sql = "SELECT o.*, 
               h.nama_hotel,
               h.kode_hotel,
               pickup.nama_lokasi as pickup_location,
               dropoff.nama_lokasi as dropoff_location,
               zona_asal.wilayah as wilayah_asal,
               zona_tujuan.wilayah as wilayah_tujuan
        FROM ajorders o
        LEFT JOIN ajhotels h ON o.idhotel = h.idhotel
        LEFT JOIN ajlocations pickup ON o.id_pickup_location = pickup.idlocations
        LEFT JOIN ajlocations dropoff ON o.id_dropoff_location = dropoff.idlocations
        LEFT JOIN ajzonas zona_asal ON o.kode_zona_asal = zona_asal.kode_zona
        LEFT JOIN ajzonas zona_tujuan ON o.kode_zona_tujuan = zona_tujuan.kode_zona
        WHERE o.idhotel = ? AND o.is_active = 1
        ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hotel_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Output data setiap baris
    while ($row = $result->fetch_assoc()) {
        $total_harga = $row['harga_hotel'];
?>
        <tr>
            <td data-label="ID Reservasi"><?php echo htmlspecialchars($row['idorder']); ?></td>
            <td data-label="Nama Tamu">
                <strong><?php echo htmlspecialchars($row['kode_booking']); ?></strong>
                <br>
                <small class="text-muted"><?php echo htmlspecialchars($row['created_at']); ?></small>
            </td>
            <td data-label="Nama Customer">
                <?php echo htmlspecialchars($row['nama_customer']); ?><br>
                <small class="text-muted"><?php echo htmlspecialchars($row['telepon_customer']); ?></small>
            </td>
            <td data-label="Check-out">
                <?php echo date('d/m/Y', strtotime($row['tanggal_pickup'])); ?><br>
                <small class="text-muted"><?php echo htmlspecialchars($row['waktu_pickup']); ?></small>
            </td>
            <td data-label="Status">
                <small>
                    <strong>Dari:</strong> <?php echo htmlspecialchars($row['wilayah_asal'] . '->' . $row['pickup_location']); ?><br>
                    <strong>Ke:</strong> <?php echo htmlspecialchars($row['wilayah_tujuan'] . '->' . $row['dropoff_location']); ?>
                </small>
            </td>
            <td data-label="ID Reservasi">
                <?php echo htmlspecialchars($row['jumlah_penumpang']); ?> orang
            </td>
            <td data-label="Nama Tamu">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></td>
            <td data-label="Tipe Kamar">
                <?php
                $status_class = '';
                switch ($row['status_order']) {
                    case 'Menunggu': $status_class = 'status status-pending'; break;
                    case 'Diterima': $status_class = 'status status-accept'; break;
                    case 'Dalam Perjalanan': $status_class = 'status status-processing'; break;
                    case 'Selesai': $status_class = 'status status-completed'; break;
                    case 'Dibatalkan': $status_class = 'status status-cancelled'; break;
                    default: $status_class = 'bg-secondary';
                }
                ?>
                <span class="badge <?php echo $status_class; ?>">
                    <?php echo htmlspecialchars($row['status_order']); ?>
                </span>
            </td>
            <td data-label="Check-in">
                <?php
                $payment_class = '';
                switch ($row['status_pembayaran']) {
                    case 'Pending': $payment_class = 'status status-pending'; break;
                    case 'Lunas': $payment_class = 'status status-completed'; break;
                    case 'Dibatalkan': $payment_class = 'bg-danger'; break;
                    default: $payment_class = 'bg-secondary';
                }
                ?>
                <span class="badge <?php echo $payment_class; ?>">
                    <?php echo htmlspecialchars($row['status_pembayaran']); ?>
                </span>
            </td>
            <td data-label="Check-out">
                <?php
                $active_class = $row['is_active'] == 1 ? 'bg-success' : 'bg-danger';
                $active_text = $row['is_active'] == 1 ? 'Aktif' : 'Nonaktif';
                ?>
                <span class="badge <?php echo $active_class; ?>">
                    <?php echo $active_text; ?>
                </span>
            </td>
            <td data-label="Check-out">
                <a href="pemesanan-laporan?kode_booking=<?php echo $row['kode_booking']; ?>" class="action-btn btn-view" title="View">
                    <i class="fas fa-eye"></i> Laporan
                </a>
            </td>
            <!-- <td data-label="Check-out">
                <a href="pemesanan-edit?id=<?php echo $row['idorder']; ?>" class="action-btn btn-edit" title="Edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </td> -->
        </tr>
<?php
    }
} else {
?>
    <tr>
        <td colspan="12" class="text-center">Tidak ada data order untuk hotel ini</td>
    </tr>
<?php
}

// Tutup statement dan koneksi
$stmt->close();
$conn->close();
?>
                        </tbody>
                    </table>
                </div>
                
                
            