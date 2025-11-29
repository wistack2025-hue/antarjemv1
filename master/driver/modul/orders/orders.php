<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Orders</title>
    <!-- Include Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .orders-container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .orders-container h2 {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3182ce;
            position: relative;
            display: inline-block;
        }

        .orders-container h2::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50%;
            height: 2px;
            background-color: #4a6cf7;
        }

        .orders-list.diterima {
            display: flex;
            flex-direction: column;
            gap: 20px;
            background-color: #f0fff4; /* Matches Konfirmasi Perjalanan button */
            padding: 15px;
            border-radius: 8px;
        }

        .orders-list.dalam-perjalanan {
            display: flex;
            flex-direction: column;
            gap: 20px;
            background-color: #e6fffa; /* Matches Selesai button */
            padding: 15px;
            border-radius: 8px;
        }

        .order-card.diterima {
            background-color: #ffffff; /* Reverted to original white */
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            border-left: 4px solid #38a169; /* Matches Konfirmasi Perjalanan button */
            transition: all 0.3s ease;
            position: relative;
        }

        .order-card.dalam-perjalanan {
            background-color: #ffffff; /* Reverted to original white */
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            border-left: 4px solid #319795; /* Matches Selesai button */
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
            border-bottom: 1px solid #e2e8f0;
            background-color: #ffffff; /* White background for data */
            padding: 10px;
            border-radius: 6px;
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
            background-color: #ffffff; /* White background for data */
            padding: 10px;
            border-radius: 6px;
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
            background-color: #ffffff; /* White background for data */
            padding: 10px;
            border-radius: 6px;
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

        .address-detail {
            font-size: 13px;
            color: #718096;
            margin-top: 4px;
            font-style: italic;
            line-height: 1.4;
            background-color: #f7fafc;
            padding: 6px 8px;
            border-radius: 4px;
            border-left: 2px solid #cbd5e0;
        }

        .order-price {
            font-weight: 700;
            color: #2d3748;
            font-size: 16px;
            margin: 15px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px;
            border-top: 1px dashed #e2e8f0;
            border-bottom: 1px dashed #e2e8f0;
            background-color: #ffffff; /* White background for data */
            border-radius: 6px;
        }

        .order-price i {
            color: #38a169;
        }

        .special-notes {
            background-color: #ffffff; /* White background for data */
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
            border-top: 1px solid #e2e8f0;
            background-color: #ffffff; /* White background for data */
            padding: 10px;
            border-radius: 6px;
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

        .accept-button.diterima {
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
            background-color: #38a169; /* Green for Konfirmasi Perjalanan */
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .accept-button.diterima:hover {
            background-color: #2f855a;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .accept-button.dalam-perjalanan {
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
            background-color: #319795; /* Teal for Selesai */
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .accept-button.dalam-perjalanan:hover {
            background-color: #2c7a7b;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .order-location {
            padding: 30px 0;
            text-align: center;
            background-color: #ffffff; /* White background for data */
            padding: 10px;
            border-radius: 6px;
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
            background-color: #ffffff; /* White background for data */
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
</head>
<body>
    <div class="orders-container">
        <h2>Orders Diterima</h2>
        <div class="orders-list diterima">
            <?php
            // Include the database connection
            require_once 'config.php';

            // Ensure session driver_kode exists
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

            // Query for "Diterima" orders - TAMBAHKAN alamat_detail
$query_diterima = "SELECT a.idorder, a.kode_booking, a.nama_customer AS guest_name, a.status_order, a.kode_hotel,
                  a.harga_driver, a.tanggal_pickup, a.waktu_pickup, a.jumlah_penumpang, a.catatan_khusus,
                  a.kode_zona_asal, a.kode_zona_tujuan, a.lokasi_asal, a.lokasi_tujuan,
                  a.alamat_asal, a.alamat_tujuan
           FROM ajorders a
           INNER JOIN ajproses p ON a.kode_booking = p.kode_booking AND p.kode_driver = '$driver_kode'
           WHERE a.status_order = 'Diterima' AND a.is_active=1 AND a.status_pesanan =2
           ORDER BY a.idorder DESC";
            $result_diterima = mysqli_query($conn, $query_diterima);

            if (!$result_diterima) {
                die("Query failed: " . mysqli_error($conn));
            }

            // Fetch all "Diterima" orders
            $orders_diterima = [];
            while ($row = mysqli_fetch_assoc($result_diterima)) {
                $orders_diterima[] = $row;
            }

            // Free the result
            mysqli_free_result($result_diterima);
            ?>

            <?php if (count($orders_diterima) > 0): ?>
                <?php foreach ($orders_diterima as $order): ?>
                    <div class="order-card diterima">
                        <div class="order-header">
                            <div class="order-id">#<?php echo htmlspecialchars($order['kode_booking']); ?></div>
                        </div>
                        
                        <!-- Display pickup date and time from database -->
                        <div class="pickup-datetime">
                            <div class="pickup-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php 
                                    if (!empty($order['tanggal_pickup'])) {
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
                        
                        <!-- Order information -->
                        <div class="order-info-compact">
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Lokasi Jemput</span>
                                </div>
                                <div class="info-value">
                                    <?php if (!empty($order['kode_zona_asal'])): ?>
                                      <span class="badge-primary"><?php echo htmlspecialchars($order['kode_zona_asal']); ?></span>
                                    <?php endif; ?>
                                     <?php echo htmlspecialchars($order['lokasi_asal'] ?? 'Tidak diketahui'); ?>
                                        <?php if (!empty($order['alamat_asal'])): ?>
                                        <div class="address-detail">
                                            <?php echo htmlspecialchars($order['alamat_asal']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-flag-checkered"></i>
                                    <span>Tujuan</span>
                                </div>
                                <div class="info-value">
                                    <?php if (!empty($order['kode_zona_tujuan'])): ?>
                                      <span class="badge-success"><?php echo htmlspecialchars($order['kode_zona_tujuan']); ?></span>
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($order['lokasi_tujuan'] ?? 'Tidak diketahui'); ?>
                                    <?php if (!empty($order['lokasi_tujuan'])): ?>
                                        <div class="address-detail">
                                            <?php echo htmlspecialchars($order['lokasi_tujuan']); ?>
                                        </div>
                                    <?php endif; ?>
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
                        
                        <!-- Display special notes if available -->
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
                            
                            <!-- Confirmation button for "Diterima" orders -->
                            <form method="POST" class="accept-form" action="prosesdua" onsubmit="return confirmAccept('Konfirmasi Perjalanan')">
                                <input type="hidden" name="kode_booking" value="<?php echo $order['kode_booking']; ?>">
                                <input type="hidden" name="kode_hotel" value="<?php echo $order['kode_hotel']; ?>">
                                <input type="hidden" name="kode_driver" value="<?php echo $driver_kode; ?>">
                                <input type="hidden" name="status_order" value="<?php echo $order['status_order']; ?>">
                                <button type="submit" name="accept_order" class="accept-button diterima">
                                    <i class="fas fa-check"></i> Konfirmasi Perjalanan
                                </button>
                            </form>
                        </div>

                        <!-- Cancellation information note -->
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
                <div class="order-card diterima">
                    <div class="order-location">
                        <div class="location-value">Tidak ada pesanan Diterima yang tersedia untuk driver Anda.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <h2>Orders Dalam Perjalanan</h2>
        <div class="orders-list dalam-perjalanan">
            <?php
            // Query for "Dalam Perjalanan" orders - TAMBAHKAN alamat_detail
$stmt = $conn->prepare("SELECT a.idorder, a.kode_booking, a.nama_customer AS guest_name, a.status_order, a.kode_hotel,
                       a.harga_driver, a.tanggal_pickup, a.waktu_pickup, a.jumlah_penumpang, a.catatan_khusus,
                       a.kode_zona_asal, a.kode_zona_tujuan, a.lokasi_asal, a.lokasi_tujuan,
                       a.alamat_asal, a.alamat_tujuan
                FROM ajorders a
                INNER JOIN ajprosesdua p ON a.kode_booking = p.kode_booking AND p.kode_driver = ?
                WHERE a.status_order = 'Dalam Perjalanan' AND a.is_active=1 AND a.status_pesanan =3
                ORDER BY a.idorder DESC");
            $stmt->bind_param("s", $driver_kode);
            $stmt->execute();
            $result_dalam_perjalanan = $stmt->get_result();

            if (!$result_dalam_perjalanan) {
                die("Query failed: " . $conn->error);
            }

            // Fetch all "Dalam Perjalanan" orders
            $orders_dalam_perjalanan = [];
            while ($row = $result_dalam_perjalanan->fetch_assoc()) {
                $orders_dalam_perjalanan[] = $row;
            }

            // Free the result
            $result_dalam_perjalanan->free();
            $stmt->close();
            ?>

            <?php if (count($orders_dalam_perjalanan) > 0): ?>
                <?php foreach ($orders_dalam_perjalanan as $order): ?>
                    <div class="order-card dalam-perjalanan">
                        <div class="order-header">
                            <div class="order-id">#<?php echo htmlspecialchars($order['kode_booking']); ?></div>
                        </div>
                        
                        <!-- Display pickup date and time from database -->
                        <div class="pickup-datetime">
                            <div class="pickup-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php 
                                    if (!empty($order['tanggal_pickup'])) {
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
                        
                        <!-- Order information -->
                        <div class="order-info-compact">
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Lokasi Jemput</span>
                                </div>
                                <div class="info-value">
                                    <?php if (!empty($order['kode_zona_asal'])): ?>
                                      <span class="badge-primary"><?php echo htmlspecialchars($order['kode_zona_asal']); ?></span>
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($order['lokasi_asal'] ?? 'Tidak diketahui'); ?>
                                    <?php if (!empty($order['alamat_asal'])): ?>
                                        <div class="address-detail">
                                            <?php echo htmlspecialchars($order['alamat_asal']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">
                                    <i class="fas fa-flag-checkered"></i>
                                    <span>Tujuan</span>
                                </div>
                                <div class="info-value">
                                    <?php if (!empty($order['kode_zona_tujuan'])): ?>
                                      <span class="badge-success"><?php echo htmlspecialchars($order['kode_zona_tujuan']); ?></span>
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($order['lokasi_tujuan'] ?? 'Tidak diketahui'); ?>
                                    <?php if (!empty($order['alamat_tujuan'])): ?>
                                        <div class="address-detail">
                                            <?php echo htmlspecialchars($order['alamat_tujuan']); ?>
                                        </div>
                                    <?php endif; ?>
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
                        
                        <!-- Display special notes if available -->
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
                            
                            <!-- Completion button for "Dalam Perjalanan" orders -->
                            <form method="POST" class="accept-form" action="prosestiga" onsubmit="return confirmAccept('Selesai')">
                                <input type="hidden" name="kode_booking" value="<?php echo $order['kode_booking']; ?>">
                                <input type="hidden" name="kode_hotel" value="<?php echo $order['kode_hotel']; ?>">
                                <input type="hidden" name="kode_driver" value="<?php echo $driver_kode; ?>">
                                <input type="hidden" name="status_order" value="<?php echo $order['status_order']; ?>">
                                <button type="submit" name="accept_order" class="accept-button dalam-perjalanan">
                                    <i class="fas fa-check"></i> Selesai
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="order-card dalam-perjalanan">
                    <div class="order-location">
                        <div class="location-value">Tidak ada pesanan Dalam Perjalanan yang tersedia untuk driver Anda.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function confirmAccept(action) {
        return confirm(`Apakah Anda yakin ingin konfirmasi ${action} ini?`);
    }
    </script>
</body>
</html>