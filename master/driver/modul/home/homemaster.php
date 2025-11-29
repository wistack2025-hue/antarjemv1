 <div class="top-bar">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-bar">
                   
                </div>
                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    <div class="user-avatar-container">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User Profile" class="user-avatar" id="userAvatar">
                        <div class="user-dropdown" id="userDropdown">
                            <a href="profile" class="dropdown-item"><i class="fas fa-user"></i> Profil</a>
                            <a href="settings" class="dropdown-item"><i class="fas fa-cog"></i> Pengaturan</a>
                            <a href="logout" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
            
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
                                    <div class="stat-value">8</div>
                                    <div class="stat-change">
                                        <i class="fas fa-arrow-up"></i> 2 dari kemarin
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
                                    <div class="stat-title">Pendapatan Hari Ini</div>
                                    <div class="stat-value">Rp 320.000</div>
                                    <div class="stat-change">
                                        <i class="fas fa-arrow-up"></i> 15% dari kemarin
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="orders-container">
                    <?php
                    // Include the database connection
                    require_once 'config.php';

                    function getStatusClass($status) {
                        switch($status) {
                            case 'Menunggu': return 'pending';
                            case 'Dikonfirmasi': return 'confirmed';
                            case 'Selesai': return 'completed';
                            case 'Dibatalkan': return 'cancelled';
                            default: return 'unknown';
                        }
                    }

                    function getStatusIcon($status) {
                        switch($status) {
                            case 'Menunggu': return 'fas fa-clock';
                            case 'Dikonfirmasi': return 'fas fa-check-circle';
                            case 'Selesai': return 'fas fa-check-double';
                            case 'Dibatalkan': return 'fas fa-times-circle';
                            default: return 'fas fa-question';
                        }
                    }

                    function getStatusText($status) {
                        switch($status) {
                            case 'Menunggu': return 'Pending';
                            case 'Dikonfirmasi': return 'Confirmed';
                            case 'Selesai': return 'Completed';
                            case 'Dibatalkan': return 'Cancelled';
                            default: return 'Unknown';
                        }
                    }

                    // Query to fetch only orders with status_order = 1 (Pending)
                    $query = "SELECT a.idorder, a.kode_booking, a.nama_customer AS guest_name, a.status_order, 
                                     a.harga_driver, a.tanggal_pickup, a.waktu_pickup, a.jumlah_penumpang, a.catatan_khusus,
                                     l1.nama_lokasi AS pickup_location_name, l2.nama_lokasi AS dropoff_location_name
                              FROM ajorders a
                              LEFT JOIN ajlocations l1 ON a.id_pickup_location = l1.idlocations
                              LEFT JOIN ajlocations l2 ON a.id_dropoff_location = l2.idlocations
                              WHERE a.status_order = 'Menunggu' AND a.is_active=1 AND a.status_pesanan = 1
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
        <div class="info-value"><?php echo htmlspecialchars($order['pickup_location_name'] ?? 'Tidak diketahui'); ?></div>
    </div>
    
    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-flag-checkered"></i>
            <span>Tujuan</span>
        </div>
        <div class="info-value"><?php echo htmlspecialchars($order['dropoff_location_name'] ?? 'Tidak diketahui'); ?></div>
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
        <form method="POST" class="accept-form">
            <input type="hidden" name="order_id" value="<?php echo $order['idorder']; ?>">
            <button type="submit" name="accept_order" class="accept-button">
                <i class="fas fa-check"></i> Terima Pesanan
            </button>
        </form>
    </div>
</div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div class="order-id">Tidak ada pesanan pending</div>
                                </div>
                                <div class="order-location">
                                    <div class="location-value">Tidak ada pesanan pending yang tersedia saat ini.</div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Form Input Data Tambahan -->
<div class="form-section">
    <h3 class="form-title"><i class="fas fa-clipboard-list"></i> Form Data Tambahan</h3>
    
    <form id="additionalDataForm">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="customerPhone">
                    <i class="fas fa-phone"></i> Nomor Telepon <span class="form-required"></span>
                </label>
                <input type="text" class="form-control" id="customerPhone" placeholder="Contoh: 081234567890" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="vehicleType">
                    <i class="fas fa-car"></i> Jenis Kendaraan <span class="form-required"></span>
                </label>
                <select class="form-select" id="vehicleType" required>
                    <option value="">Pilih Jenis Kendaraan</option>
                    <option value="avanza">Toyota Avanza</option>
                    <option value="innova">Toyota Innova</option>
                    <option value="xenia">Daihatsu Xenia</option>
                    <option value="ertiga">Suzuki Ertiga</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="specialNotes">
                <i class="fas fa-sticky-note"></i> Catatan Khusus
            </label>
            <textarea class="form-control" id="specialNotes" placeholder="Tambahkan catatan khusus mengenai order ini..."></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-camera"></i> Upload Foto Kendaraan <span class="form-required"></span>
            </label>
            <div class="form-file-upload">
                <input type="file" class="form-file-input" id="vehiclePhoto" accept="image/*" required>
                <label for="vehiclePhoto" class="form-file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Klik atau tarik file ke sini untuk mengupload</span>
                </label>
                <p class="form-file-hint">Maksimal ukuran file: 5MB (Format: JPG, PNG)</p>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="paymentMethod">
                    <i class="fas fa-credit-card"></i> Metode Pembayaran <span class="form-required"></span>
                </label>
                <select class="form-select" id="paymentMethod" required>
                    <option value="">Pilih Metode Pembayaran</option>
                    <option value="cash">Tunai (Cash)</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="ewallet">E-Wallet (OVO, Gopay, etc.)</option>
                    <option value="card">Kartu Kredit/Debit</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="estimatedTime">
                    <i class="fas fa-hourglass-half"></i> Perkiraan Waktu Tiba <span class="form-required"></span>
                </label>
                <input type="time" class="form-control" id="estimatedTime" required>
            </div>
        </div>
        
        <button type="submit" class="form-btn-submit">
            <i class="fas fa-paper-plane"></i> Simpan Data
        </button>
    </form>
</div>
            </div>