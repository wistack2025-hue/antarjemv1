<?php
// Assume $driver_nama, $driver_status, $driver_kode, $conn, and session are defined elsewhere
$driver_nama = isset($driver_nama) ? $driver_nama : "Driver"; // Fallback for testing
$driver_status = isset($driver_status) ? $driver_status : "Aktif"; // Fallback for testing

// Determine status class for styling
$status_class = ($driver_status === "Aktif") ? "status-aktif" : "";

// Include the database connection
require_once 'config.php';


$driver_kode = $_SESSION['driver_kode'];

// Query to check driver verification status using prepared statement
$stmt = $conn->prepare("SELECT akun_verifikasi FROM ajdrivers WHERE kode_driver = ?");
$stmt->bind_param("s", $driver_kode);
$stmt->execute();
$verify_result = $stmt->get_result();
$driver_data = $verify_result->fetch_assoc();
$verification_status = $driver_data['akun_verifikasi'] ?? 'Belum Terverifikasi';
$stmt->close();
?>

<style>
.orders-container.welcome-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    flex-wrap: nowrap;
}

.welcome-title {
    font-size: 24px;
    font-weight: 700;
    color: #2d3748;
    text-align: left;
    white-space: nowrap;
    margin-right: 15px;
}

.welcome-subtitle {
    font-size: 16px;
    color: #4a5568;
    font-weight: 500;
    text-align: left;
    white-space: nowrap;
}

.welcome-subtitle.status-aktif {
    color: #38a169;
}

.earnings-card {
    padding: 16px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fff;
}

.earnings-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.earnings-content h4 {
    margin: 0;
    font-size: 16px;
    color: #333;
}

.earnings-card h4 {
    font-size: 18px;
    font-weight: 600;
    color: #2d3748;
    margin: 0;
}

.earnings-value {
    font-size: 20px;
    font-weight: bold;
    color: #2ecc71;
    text-align: left;
}

.order-badge {
    background-color: #eafaf1;
    color: #27ae60;
    padding: 2px 6px;         /* Lebih tipis dan sempit */
    border-radius: 12px;      /* Disesuaikan agar tetap proporsional */
    font-size: 10px;          /* Lebih kecil dari sebelumnya */
    display: flex;
    align-items: center;
    gap: 3px;                 /* Lebih rapat */
}

.order-badge i {
    font-size: 10px;          /* Ikon juga dikecilkan */
}

.promo-slider {
    width: 100%;
    margin-bottom: 20px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.promo-slides {
    display: flex;
    transition: transform 0.5s ease;
}

.promo-slide {
    min-width: 100%;
}

.promo-image {
    width: 100%;
    height: auto;
    display: block;
}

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

@media (max-width: 768px) {
    .content {
        padding: 15px;
    }
    
    .orders-container.welcome-section {
        padding: 16px;
        margin-bottom: 16px;
        gap: 10px;
        flex-wrap: nowrap;
    }
    
    .welcome-title {
        font-size: 18px;
        margin-right: 10px;
    }
    
    .welcome-subtitle {
        font-size: 13px;
    }
    
    .earnings-card {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        padding: 15px;
    }
    
    .earnings-content {
        flex: 1;
    }
    
    .earnings-value {
        font-size: 20px;
    }
    
    .order-badge {
        font-size: 13px;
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

@media (max-width: 480px) {
    .orders-container.welcome-section {
        padding: 12px;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }

    .welcome-title {
        font-size: 16px;
    }

    .welcome-subtitle {
        font-size: 12px;
    }
    
    .earnings-card {
        padding: 12px;
    }
    
    .earnings-value {
        font-size: 18px;
    }
    
    .order-badge {
        font-size: 12px;
    }
}

@media (max-width: 360px) {
    .orders-container.welcome-section {
        padding: 10px;
    }

    .welcome-title {
        font-size: 15px;
    }

    .welcome-subtitle {
        font-size: 11px;
    }
}
</style>

<div class="orders-container welcome-section">
    <div class="welcome-title">Hi <?php echo htmlspecialchars($driver_nama); ?>,</div>
    <div class="welcome-subtitle <?php echo $status_class; ?>">Status: <?php echo htmlspecialchars($driver_status); ?></div>
</div>

<?php
// Query untuk menghitung total pendapatan dan jumlah order selesai
$query = "SELECT 
            SUM(harga_driver) as total_pendapatan,
            COUNT(*) as total_order_selesai
          FROM ajorders 
          WHERE kode_driver = '$driver_kode' AND status_order = 'Selesai'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
$total_pendapatan = $data['total_pendapatan'] ? number_format($data['total_pendapatan'], 0, ',', '.') : 0;
$total_order_selesai = $data['total_order_selesai'] ? $data['total_order_selesai'] : 0;
?>

<div class="promo-slider">
    <div class="promo-slides" id="promoSlides">
        <div class="promo-slide">
            <img src="https://antarjemput.id/driver/aj1.jpg" alt="Promo 1" class="promo-image">
        </div>
        <div class="promo-slide">
            <img src="https://antarjemput.id/driver/aj2.jpg" alt="Promo 2" class="promo-image">
        </div>
        <div class="promo-slide">
            <img src="https://antarjemput.id/driver/aj3.jpg" alt="Promo 3" class="promo-image">
        </div>
        <div class="promo-slide">
            <img src="https://antarjemput.id/driver/aj4.jpg" alt="Promo 4" class="promo-image">
        </div>
    </div>
</div>

<div class="earnings-card">
    <div class="earnings-header">
        <div class="earnings-content">
            <h4 align="left">Pendapatan</h4>
            <div class="earnings-value">
                Rp <?php echo $total_pendapatan; ?>
            </div>
        </div>
        <span class="order-badge">
            <i class="fas fa-check-circle"></i>
            <?php echo $total_order_selesai; ?> Order
        </span>
    </div>
</div>

<div class="orders-container">
    <div class="orders-list">
        <?php if ($verification_status !== 'Terverifikasi'): ?>
            <div class="order-card">
                <div class="order-location">
                    <div class="location-value">
                        Akun Anda belum terverifikasi. Silakan hubungi admin untuk verifikasi akun agar dapat melihat daftar pesanan.
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php
            // Query untuk ambil pesanan dengan status Menunggu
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
                      WHERE a.status_order = 'Menunggu' AND a.is_active='1' AND a.status_pesanan ='1'
                      ORDER BY a.idorder DESC";
            $result = mysqli_query($conn, $query);

            if (!$result) {
                die("Query failed: " . mysqli_error($conn));
            }

            $orders = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $orders[] = $row;
            }
            mysqli_free_result($result);
            ?>

            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-id">#<?php echo htmlspecialchars($order['kode_booking']); ?></div>
                        </div>
                        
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
                            
                            <form method="POST" class="accept-form" action="prosessatu" onsubmit="return confirmAccept()">
                                <input type="hidden" name="kode_booking" value="<?php echo $order['kode_booking']; ?>">
                                <input type="hidden" name="kode_hotel" value="<?php echo $order['kode_hotel']; ?>">
                                <input type="hidden" name="kode_driver" value="<?php echo $driver_kode; ?>">
                                <input type="hidden" name="status_order" value="<?php echo $order['status_order']; ?>">
                                <button type="submit" name="accept_order" class="accept-button">
                                    <i class="fas fa-check"></i> Terima
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="order-card">
                    <div class="order-location">
                        <div class="location-value">Tidak ada pesanan yang menunggu untuk driver Anda.</div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmAccept() {
    return confirm("Apakah Anda yakin ingin menerima pesanan ini?");
}

let currentSlide = 0;
const slides = document.querySelectorAll('.promo-slide');
const totalSlides = slides.length;

function showSlide(index) {
    const slidesContainer = document.getElementById('promoSlides');
    slidesContainer.style.transform = `translateX(-${index * 100}%)`;
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
}

setInterval(nextSlide, 5000);
</script>