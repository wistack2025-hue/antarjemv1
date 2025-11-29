
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <div class="content">
                <div class="welcome-container">
                    <div class="welcome-title">Selamat datang, <?php echo htmlspecialchars($driver_nama); ?>!</div>
                    <div class="welcome-subtitle">Status akun: <?php echo htmlspecialchars($driver_status); ?></div>
                </div>
                
                <div class="promo-slider">
                    <div class="promo-slides" id="promoSlides">
                        <div class="promo-slide">
                            <img src="https://rancangrinakit.online/antarjemput/p1.jpg" alt="Promo 1" class="promo-image">
                        </div>
                        <div class="promo-slide">
                            <img src="https://rancangrinakit.online/antarjemput/p2.jpg" alt="Promo 2" class="promo-image">
                        </div>
                        <div class="promo-slide">
                            <img src="https://rancangrinakit.online/antarjemput/p3.jpg" alt="Promo 3" class="promo-image">
                        </div>
                    </div>
                </div>
                
                <div class="stats-container">
                    <div class="stats-slider" id="statsSlider">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="stat-icon icon-orders">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <div>
                                    <div class="stat-title">Pesanan Hari Ini</div>
                                    <div class="stat-value">
                                        
                                        <?php
                                       


// Query untuk menghitung total pesanan hari ini
$sql2 = "SELECT COUNT(*) as total_pesanan_hari_ini
        FROM ajorders 
        WHERE DATE(created_at) = CURDATE()";

$result2 = $conn->query($sql2);
$data2 = $result2->fetch_assoc();

// Tampilkan total pesanan hari ini
echo $data2['total_pesanan_hari_ini'];

// Tutup koneksi

?>
                                        
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="stat-icon icon-earnings">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div>
 
                                    <div class="stat-title">Order Diterima</div>
                                    <div class="stat-value">                                   <?php
                                    
                                    $driver_kode;

// Query untuk menghitung total order dan pendapatan dengan JOIN menggunakan kode_booking
$sql1 = "SELECT 
            COUNT(*) as total_order,
            COALESCE(SUM(o.harga_driver), 0) as total_pendapatan
        FROM ajorders o
        INNER JOIN ajprosestiga p ON o.kode_booking = p.kode_booking
        WHERE o.status_order = 'Selesai' 
        AND p.kode_driver = ?";

// Persiapkan statement
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("s", $driver_kode);
$stmt1->execute();
$result1 = $stmt1->get_result();
$data1 = $result1->fetch_assoc();

// Tampilkan langsung dengan pemisah
echo  $data1['total_order'] ;
$total_pendapatan =  $data1['total_pendapatan'];

// Tutup koneksi
$stmt1->close();


?>
</div>
                                    
                                </div>
                            </div>
                        </div>
                        
                               <div class="stat-card">
                            <div class="stat-header">
                                <div class="stat-icon icon-rating">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div>
                                    <div class="stat-title">Total Pendapatan</div>
                                    <div class="stat-value">Rp <?=  number_format($total_pendapatan, 0, ',', '.') ?></div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="orders-container">
                    <?php
                    // Include the database connection
                  

                    function getStatusClass($status) {
                        switch($status) {
                            case 'Menunggu': return 'pending';
                            case 'Diterima': return 'confirmed';
                            case 'Selesai': return 'completed';
                            case 'Dibatalkan': return 'cancelled';
                            default: return 'unknown';
                        }
                    }

                    function getStatusIcon($status) {
                        switch($status) {
                            case 'Menunggu': return 'fas fa-clock';
                            case 'Diterima': return 'fas fa-check-circle';
                            case 'Selesai': return 'fas fa-check-double';
                            case 'Dibatalkan': return 'fas fa-times-circle';
                            default: return 'fas fa-question';
                        }
                    }

                    function getStatusText($status) {
                        switch($status) {
                            case 'Menunggu': return 'Pending';
                            case 'Diterima': return 'Confirmed';
                            case 'Selesai': return 'Completed';
                            case 'Dibatalkan': return 'Cancelled';
                            default: return 'Unknown';
                        }
                    }

                    // Query to fetch only orders with status_order = 1 (Pending)
                  $query = "SELECT a.idorder, a.kode_booking, a.nama_customer AS guest_name, a.status_order, a.kode_hotel,
                 a.harga_driver, a.tanggal_pickup, a.waktu_pickup, a.jumlah_penumpang, a.catatan_khusus,
                 a.kode_zona_asal, a.kode_zona_tujuan,
                 l1.nama_lokasi AS pickup_location_name, l2.nama_lokasi AS dropoff_location_name
          FROM ajorders a
          LEFT JOIN ajlocations l1 ON a.id_pickup_location = l1.idlocations
          LEFT JOIN ajlocations l2 ON a.id_dropoff_location = l2.idlocations
          WHERE a.status_order = 'Menunggu' AND a.is_active='1' AND a.status_pesanan ='1'
          ORDER BY a.idorder DESC";
                    $result = mysqli_query($conn, $query);

                    if (!$result) {
                        die("Query failed: " . mysqli_error($conn));
                    }

                    // Fetch all orders
                    $orders = [];
                    while ($row = mysqli_fetch_assoc($result)) {
                        $orders[] = $row;
                    }

                    // Free the result
                    mysqli_free_result($result);

                    // Handle accept action
                    if (isset($_POST['accept_order'])) {
                        $order_id = intval($_POST['order_id']);
                        
                        // Update status to 2 (Confirmed)
                        $update_query = "UPDATE ajorders SET status_order = 2 WHERE idorder = $order_id";
                        if (mysqli_query($conn, $update_query)) {
                            // Refresh the page to show updated status
                            echo "<script>window.location.href = window.location.href;</script>";
                        } else {
                            echo "Error updating record: " . mysqli_error($conn);
                        }
                    }
                    ?>

                    <!-- HTML/PHP Template -->
                    <div class="orders-list">
                        <?php if (count($orders) > 0): ?>
                            <?php foreach ($orders as $order): ?>
                                <div class="order-card">
                                    <div class="order-header">
                                        <div class="order-id">#<?php echo htmlspecialchars($order['kode_booking']); ?></div>
                                    </div>
                                    
                                    <!-- Menampilkan tanggal dan waktu pickup dari database -->
                                    <div class="pickup-datetime">
                                        <div class="pickup-date">
                                            <i class="fas fa-calendar-alt"></i>
                                            <?php 
                                                if (!empty($order['tanggal_pickup'])) {
                                                    // Format tanggal menjadi format Indonesia
                                                    $date = DateTime::createFromFormat('Y-m-d', $order['tanggal_pickup']);
                                                    if ($date) {
                                                        $monthNames = [
                                                            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                                                            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
                                                        ];
                                                        $monthIndex = (int)$date->format('n') - 1;
                                                        echo $date->format('d') . ' ' . $monthNames[$monthIndex] . ' ' . $date->format('Y');
                                                    } else {
                                                        echo htmlspecialchars($order['tanggal_pickup']);
                                                    }
                                                } else {
                                                    echo 'Tanggal tidak tersedia';
                                                }
                                            ?>
                                        </div>
                                        <div class="pickup-time">
                                            <i class="fas fa-clock"></i>
                                            <?php 
                                                if (!empty($order['waktu_pickup'])) {
                                                    echo htmlspecialchars($order['waktu_pickup']) . ' WIB';
                                                } else {
                                                    echo 'Waktu tidak tersedia';
                                                }
                                            ?>
                                        </div>
                                    </div>
                                    
                     <!-- Ganti bagian informasi order dengan ini -->
<div class="order-info-compact">
<div class="info-row">
    <div class="info-label">
        <i class="fas fa-map-marker-alt"></i>
        <span>Lokasi Jemput</span>
    </div>
    <div class="info-value">
        <?php if (!empty($order['kode_zona_asal'])): ?>
            <span class="badge bg-primary me-2"><?php echo htmlspecialchars($order['kode_zona_asal']); ?></span>
        <?php endif; ?>
        <?php echo htmlspecialchars($order['pickup_location_name'] ?? 'Tidak diketahui'); ?>
    </div>
</div>

<div class="info-row">
    <div class="info-label">
        <i class="fas fa-flag-checkered"></i>
        <span>Tujuan</span>
    </div>
    <div class="info-value">
        <?php if (!empty($order['kode_zona_tujuan'])): ?>
            <span class="badge bg-success me-2"><?php echo htmlspecialchars($order['kode_zona_tujuan']); ?></span>
        <?php endif; ?>
        <?php echo htmlspecialchars($order['dropoff_location_name'] ?? 'Tidak diketahui'); ?>
    </div>
</div>
    
    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-user"></i>
            <span>Nama Tamu</span>
        </div>
        <div class="info-value"><?php echo htmlspecialchars($order['guest_name']); ?></div>
    </div>
    
    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-users"></i>
            <span>Jumlah Penumpang</span>
        </div>
        <div class="info-value">
            <?php 
                if (!empty($order['jumlah_penumpang'])) {
                    echo htmlspecialchars($order['jumlah_penumpang']) . ' orang';
                } else {
                    echo 'Tidak ditentukan';
                }
            ?>
        </div>
    </div>
</div>
                                    
                                       <div class="order-price">
        <i class="fas fa-money-bill-wave"></i> Rp <?php echo number_format($order['harga_driver'] ?? 0, 0, ',', '.'); ?>
    </div>
    
    <!-- Menampilkan catatan khusus jika ada -->
    <?php if (!empty($order['catatan_khusus'])): ?>
    <div class="special-notes">
        <div class="notes-label">Catatan Khusus</div>
        <div class="notes-value"><?php echo htmlspecialchars($order['catatan_khusus']); ?></div>
    </div>
    <?php endif; ?>
    
    <div class="status-and-action">
        <div class="order-status <?php echo getStatusClass($order['status_order']); ?>">
            <i class="<?php echo getStatusIcon($order['status_order']); ?>"></i> <?php echo getStatusText($order['status_order']); ?>
        </div>
        
        <!-- Tombol Terima untuk pesanan dengan status 1 (Pending) -->
  <form method="POST" class="accept-form" action="proses" onsubmit="return confirmAccept()">
    <input type="hidden" name="kode_booking" value="<?php echo $order['kode_booking']; ?>">
    <input type="hidden" name="kode_hotel" value="<?php echo $order['kode_hotel']; ?>">
    <input type="hidden" name="kode_driver" value="<?php echo $driver_kode ?>">
    <input type="hidden" name="status_order" value="<?php echo $order['status_order']; ?>">
    <button type="submit" name="accept_order" class="accept-button">
        <i class="fas fa-check"></i> Terima Pesanan
    </button>
</form>

<script>
function confirmAccept() {
    return confirm("Apakah Anda yakin ingin menerima pesanan ini?");
}
</script>
    </div>
</div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="order-card">
                               <!-- <div class="order-header">
                                    <div class="order-id">Tidak ada pesanan pending</div>
                                </div> -->
                               <div class="order-location">
                                    <div class="location-value">Tidak ada pesanan yang tersedia saat ini.</div> 
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
        
            </div>