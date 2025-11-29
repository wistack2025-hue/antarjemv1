<style>


.orders-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
    border-left: 4px solid #3182ce;
    transition: all 0.3s ease;
    position: relative;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f0f0f0;
}

.order-id {
    font-weight: 700;
    color: #2d3748;
    font-size: 16px;
    letter-spacing: 0.5px;
}

.pickup-datetime {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.pickup-date, .pickup-time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #4a5568;
    font-size: 14px;
    background-color: #f7fafc;
    padding: 8px 12px;
    border-radius: 6px;
}

.pickup-date i, .pickup-time i {
    color: #4a6cf7;
}

.order-info-compact {
    margin-bottom: 15px;
}

.info-row {
    display: flex;
    margin-bottom: 12px;
    align-items: flex-start;
}

.info-label {
    width: 140px;
    color: #4a5568;
    font-size: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}

.info-label i {
    width: 16px;
    color: #4a6cf7;
}

.info-value {
    flex: 1;
    color: #2d3748;
    font-size: 14px;
    word-break: break-word;
}

.order-price {
    font-weight: 700;
    color: #2d3748;
    font-size: 16px;
    margin: 15px 0;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 0;
    border-top: 1px dashed #e2e8f0;
    border-bottom: 1px dashed #e2e8f0;
}

.order-price i {
    color: #38a169;
}

.special-notes {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px;
    margin: 15px 0;
    border-left: 3px solid #d69e2e;
}

.notes-label {
    font-weight: 600;
    color: #4a5568;
    font-size: 14px;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.notes-label:before {
    content: "•";
    color: #d69e2e;
    font-size: 18px;
}

.notes-value {
    color: #2d3748;
    font-size: 14px;
    line-height: 1.5;
    padding-left: 12px;
}

.status-and-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
}

.order-status {
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.order-status i {
    font-size: 14px;
}

.status-pending {
    background-color: #fffaf0;
    color: #d69e2e;
    border: 1px solid #faf089;
}

.status-confirmed {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

.status-in-progress {
    background-color: #ebf8ff;
    color: #3182ce;
    border: 1px solid #90cdf4;
}

.status-completed {
    background-color: #e6fffa;
    color: #319795;
    border: 1px solid #81e6d9;
}

.status-cancelled {
    background-color: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fc8181;
}

.status-unknown {
    background-color: #f7fafc;
    color: #a0aec0;
    border: 1px solid #cbd5e0;
}

.accept-form {
    margin: 0;
}

.accept-button {
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #38a169;
    color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.accept-button:hover {
    background-color: #2f855a;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.order-location {
    padding: 30px 0;
    text-align: center;
}

.location-value {
    color: #a0aec0;
    font-size: 16px;
    font-style: italic;
}

.empty-state-icon {
    font-size: 48px;
    color: #e2e8f0;
    margin-bottom: 10px;
}

.badge-primary, .badge-success {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-primary {
    background-color: #ebf4ff;
    color: #4a6cf7;
    border: 1px solid #c3dafe;
}

.badge-success {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

.cancel-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background-color: #fffaf0;
    border-radius: 8px;
    padding: 12px;
    margin-top: 15px;
    border-left: 3px solid #d69e2e;
}

.alert-icon {
    color: #d69e2e;
    font-size: 18px;
    margin-top: 2px;
}

.alert-content {
    flex: 1;
}

.alert-title {
    font-weight: 600;
    color: #d69e2e;
    font-size: 14px;
    margin-bottom: 4px;
}

.alert-message {
    color: #744210;
    font-size: 13px;
    line-height: 1.4;
}

@media (max-width: 768px) {
    .content {
        padding: 15px;
    }
    
    .orders-container {
        padding: 15px;
    }
    
    .order-card {
        padding: 15px;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .pickup-datetime {
        flex-direction: column;
        gap: 8px;
    }
    
    .info-row {
        flex-direction: column;
        gap: 4px;
    }
    
    .info-label {
        width: 100%;
    }
    
    .status-and-action {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .order-status {
        align-self: flex-start;
        text-align: center;
    }
    
    .accept-button {
        width: 100%;
        justify-content: center;
    }
}
</style>


    <div class="orders-container">
        <div class="orders-list">
            <?php
            // Include the database connection
            require_once 'config.php';

            // Pastikan session driver_kode sudah ada
            if (!isset($_SESSION['driver_kode'])) {
                die("Driver tidak terautentikasi");
            }
            $driver_kode = $_SESSION['driver_kode'];

            function getStatusClass($status) {
                switch($status) {
                    case 'Menunggu': return 'status-pending';
                    case 'Diterima': return 'status-confirmed';
                    case 'Dalam Perjalanan': return 'status-in-progress';
                    case 'Selesai': return 'status-completed';
                    case 'Dibatalkan': return 'status-cancelled';
                    default: return 'status-unknown';
                }
            }

            function getStatusIcon($status) {
                switch($status) {
                    case 'Menunggu': return 'fas fa-clock';
                    case 'Diterima': return 'fas fa-check-circle';
                    case 'Dalam Perjalanan': return 'fas fa-car';
                    case 'Selesai': return 'fas fa-check-double';
                    case 'Dibatalkan': return 'fas fa-times-circle';
                    default: return 'fas fa-question';
                }
            }

            function getStatusText($status) {
                switch($status) {
                    case 'Menunggu': return 'Pending';
                    case 'Diterima': return 'Confirmed';
                    case 'Dalam Perjalanan': return 'In Progress';
                    case 'Selesai': return 'Completed';
                    case 'Dibatalkan': return 'Cancelled';
                    default: return 'Unknown';
                }
            }

            // Query to fetch only orders that have been processed by this driver, including wilayah from ajzonas
            $query = "SELECT a.idorder, a.kode_booking, a.nama_customer AS guest_name, a.status_order, a.kode_hotel,
                             a.harga_driver, a.tanggal_pickup, a.waktu_pickup, a.jumlah_penumpang, a.catatan_khusus,
                             a.kode_zona_asal, a.kode_zona_tujuan,
                             l1.nama_lokasi AS pickup_location_name, l2.nama_lokasi AS dropoff_location_name,
                             z1.wilayah AS wilayah_asal, z2.wilayah AS wilayah_tujuan
                      FROM ajorders a
                      LEFT JOIN ajlocations l1 ON a.id_pickup_location = l1.idlocations
                      LEFT JOIN ajlocations l2 ON a.id_dropoff_location = l2.idlocations
                      LEFT JOIN ajzonas z1 ON a.kode_zona_asal = z1.kode_zona
                      LEFT JOIN ajzonas z2 ON a.kode_zona_tujuan = z2.kode_zona
                      INNER JOIN ajproses p ON a.kode_booking = p.kode_booking AND p.kode_driver = '$driver_kode'
                      WHERE a.status_order = 'Diterima' AND a.is_active=1 AND a.status_pesanan =2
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
            ?>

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
                                        echo htmlspecialchars($order['waktu_pickup']) . ' WITA';
                                    } else {
                                        echo 'Waktu tidak tersedia';
                                    }
                                ?>
                            </div>
                        </div>
                        
                        <!-- Informasi order -->
                        <div class="order-info-compact">
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Lokasi Jemput</span>
                                </div>
                                <div class="info-value">
                                    <?php if (!empty($order['wilayah_asal'])): ?>
                                      <span class="badge-primary"><?php echo htmlspecialchars($order['wilayah_asal']); ?></span>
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
                                    <?php if (!empty($order['wilayah_tujuan'])): ?>
                                      <span class="badge-success"><?php echo htmlspecialchars($order['wilayah_tujuan']); ?></span>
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
                            
                            <!-- Tombol Konfirmasi Perjalanan untuk pesanan dengan status Diterima -->
                            <form method="POST" class="accept-form" action="prosesdua" onsubmit="return confirmAccept()">
                                <input type="hidden" name="kode_booking" value="<?php echo $order['kode_booking']; ?>">
                                <input type="hidden" name="kode_hotel" value="<?php echo $order['kode_hotel']; ?>">
                                <input type="hidden" name="kode_driver" value="<?php echo $driver_kode; ?>">
                                <input type="hidden" name="status_order" value="<?php echo $order['status_order']; ?>">
                                <button type="submit" name="accept_order" class="accept-button">
                                    <i class="fas fa-check"></i> Konfirmasi Perjalanan
                                </button>
                            </form>
                        </div>

                        <!-- Catatan informasi pembatalan -->
                        <div class="cancel-alert">
                            <div class="alert-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="alert-content">
                                <div class="alert-title">Informasi Pembatalan</div>
                                <div class="alert-message">Untuk membatalkan pesanan, harap hubungi admin maksimal 6 jam sebelum jam penjemputan.</div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="order-card">
                    <div class="order-location">
                        <div class="location-value">Tidak ada pesanan yang tersedia untuk driver Anda.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>


<script>
function confirmAccept() {
    return confirm("Apakah Anda yakin ingin konfirmasi Perjalanan ini?");
}
</script>