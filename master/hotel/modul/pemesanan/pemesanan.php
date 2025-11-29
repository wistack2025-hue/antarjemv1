
<?php
session_start();
include 'config.php';

// Validate session variables
if (!isset($_SESSION['hotel_id']) || !isset($_SESSION['hotel_name']) || !isset($_SESSION['kode_hotel'])) {
    echo '<div class="alert alert-danger">Error: Data hotel tidak tersedia. Silakan login kembali.</div>';
    exit;
}

$hotel_id = $_SESSION['hotel_id'];
$hotel_name = $_SESSION['hotel_name'];
$kode_hotel = $_SESSION['kode_hotel'];
?>

<div class="action-btns">
    <a href="pemesanan-add" class="btn btn-primary">
        <i class="fas fa-plus"></i> Pemesanan Baru
    </a>
</div>
<br>
<div class="card shadow-sm">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Orders Antarjemput - <?php echo htmlspecialchars($hotel_name); ?> (<?php echo htmlspecialchars($kode_hotel); ?>)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="ordersTable" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Booking</th>
                        <th>Customer</th>
                        <th>Hotel</th>
                        <th>Tanggal Pickup</th>
                        <th>Rute</th>
                        <th>Penumpang</th>
                        <th>Harga Hotel</th>
                        <th>Status Order</th>
                        <th>Status Bayar</th>
                       
                            <th>Status Aktif</th>
                                <th>Perjalanan</th>
                
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query untuk mengambil data dari tabel ajorders dengan join ke tabel hotel dan lokasi, filtered by hotel_id
                    $sql = "SELECT o.*, 
       h.nama_hotel,
       h.kode_hotel,
       pickup.nama_lokasi as pickup_location,
       dropoff.nama_lokasi as dropoff_location
FROM ajorders o
LEFT JOIN ajhotels h ON o.idhotel = h.idhotel
LEFT JOIN ajlocations pickup ON o.id_pickup_location = pickup.idlocations
LEFT JOIN ajlocations dropoff ON o.id_dropoff_location = dropoff.idlocations
WHERE o.idhotel = ? AND o.is_active = 0
ORDER BY o.idorder DESC
LIMIT 1;";
                    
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
                        <td data-label="ID"><?php echo htmlspecialchars($row['idorder']); ?></td>
                        <td data-label="Kode Booking">
                            <strong><?php echo htmlspecialchars($row['kode_booking']); ?></strong>         <br>     <small class="text-muted"><?php echo htmlspecialchars($row['created_at']); ?></small>
                        </td>
                        <td data-label="Customer">
                            <?php echo htmlspecialchars($row['nama_customer']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['telepon_customer']); ?></small>
                        </td>
                        <td data-label="Hotel">
                            <?php echo htmlspecialchars($row['nama_hotel']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['kode_hotel']); ?></small>
                        </td>
                        <td data-label="Tanggal Pickup">
                            <?php echo date('d/m/Y', strtotime($row['tanggal_pickup'])); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['waktu_pickup']); ?></small>
                        </td>
                        <td data-label="Rute">
                            <small>
                                <strong>Dari:</strong> <?php echo htmlspecialchars($row['pickup_location']); ?><br>
                                <strong>Ke:</strong> <?php echo htmlspecialchars($row['dropoff_location']); ?>
                            </small>
                        </td>
                        <td data-label="Penumpang" class="text-center">
                            <?php echo htmlspecialchars($row['jumlah_penumpang']); ?> orang
                        </td>
                        <td data-label="Total Harga">
                            Rp <?php echo number_format($total_harga, 0, ',', '.'); ?>
                        </td>
                        <td data-label="Status Order">
                            <?php
                            $status_class = '';
                            switch ($row['status_order']) {
                                case 'Menunggu': $status_class = 'bg-warning'; break;
                                case 'Diterima': $status_class = 'bg-info'; break;
                                case 'Dalam Perjalanan': $status_class = 'bg-primary'; break;
                                case 'Selesai': $status_class = 'bg-success'; break;
                                case 'Dibatalkan': $status_class = 'bg-danger'; break;
                                default: $status_class = 'bg-secondary';
                            }
                            ?>
                            <span class="badge <?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($row['status_order']); ?>
                            </span>
                        </td>
                        <td data-label="Status Bayar">
                            <?php
                            $payment_class = '';
                            switch ($row['status_pembayaran']) {
                                case 'Pending': $payment_class = 'bg-warning'; break;
                                case 'Lunas': $payment_class = 'bg-info'; break;
                                case 'Dibatalkan': $payment_class = 'bg-danger'; break;
                                default: $payment_class = 'bg-secondary';
                            }
                            ?>
                            <span class="badge <?php echo $payment_class; ?>">
                                <?php echo htmlspecialchars($row['status_pembayaran']); ?>
                            </span>
                        </td>
                        <td data-label="Status Aktif">
                            <?php
                            $active_class = $row['is_active'] == 1 ? 'bg-success' : 'bg-danger';
                            $active_text = $row['is_active'] == 1 ? 'Aktif' : 'Nonaktif';
                            ?>
                            <span class="badge <?php echo $active_class; ?>">
                                <?php echo $active_text; ?>
                            </span>
                        </td>
                  
                        <td>   <a href="pemesanan-laporan?kode_booking=<?php echo $row['kode_booking']; ?>" class="btn btn-info btn-sm" title="View">
                                    <i class="fas fa-eye"></i>
                                </a></td>
                       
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
    </div>
</div>
