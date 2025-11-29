<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'config.php';

// Validate session variables
if (!isset($_SESSION['hotel_id']) || !isset($_SESSION['hotel_name']) || !isset($_SESSION['kode_hotel'])) {
    echo '<div class="alert alert-danger">Error: Data hotel tidak tersedia. Silakan login kembali.</div>';
    exit;
}

$hotel_id = $_SESSION['hotel_id'];
$hotel_name = $_SESSION['hotel_name'];
$kode_hotel = $_SESSION['kode_hotel'];

// Ambil kode booking dari parameter URL
$kode_booking = isset($_GET['kode_booking']) ? $_GET['kode_booking'] : '';

// Inisialisasi variabel
$error = $success = '';
$order_data = null;
$proses_data = null;
$proses_dua_data = null;
$proses_tiga_data = null;

// Periksa koneksi database
if (!$conn) {
    $error = "Koneksi database gagal: " . mysqli_connect_error();
} elseif (!empty($kode_booking)) {
    // Escape input untuk keamanan
    $kode_booking_clean = $conn->real_escape_string($kode_booking);
    
    // QUERY YANG DIPERBAIKI - gunakan field yang sesuai
    $sql = "SELECT o.*, 
                   h.nama_hotel,
                   za.kabupaten as kabupaten_asal,
                   za.kecamatan as kecamatan_asal,
                   za.desa as desa_asal,
                   zt.kabupaten as kabupaten_tujuan, 
                   zt.kecamatan as kecamatan_tujuan,
                   zt.desa as desa_tujuan,
                   d.nama as nama_driver,
                   d.telepon as telepon_driver,
                   v.foto_kendaraan,
                   v.foto_wajah
            FROM ajorders o
            LEFT JOIN ajhotels h ON o.idhotel = h.idhotel
            LEFT JOIN ajzonas za ON o.kode_zona_asal = za.kode_zona
            LEFT JOIN ajzonas zt ON o.kode_zona_tujuan = zt.kode_zona
            LEFT JOIN ajdrivers d ON o.kode_driver = d.kode_driver
            LEFT JOIN ajverifikasi v ON o.kode_driver = v.kode_driver
            WHERE o.kode_booking = '$kode_booking_clean' AND o.idhotel = '$hotel_id'";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $order_data = $result->fetch_assoc();
        
        // Cek status berdasarkan tabel proses
        $sql_proses = "SELECT * FROM ajproses WHERE kode_booking = '$kode_booking_clean'";
        $result_proses = $conn->query($sql_proses);
        if ($result_proses && $result_proses->num_rows > 0) {
            $proses_data = $result_proses->fetch_assoc();
        }
        
        $sql_proses_dua = "SELECT * FROM ajprosesdua WHERE kode_booking = '$kode_booking_clean'";
        $result_proses_dua = $conn->query($sql_proses_dua);
        if ($result_proses_dua && $result_proses_dua->num_rows > 0) {
            $proses_dua_data = $result_proses_dua->fetch_assoc();
        }
        
        $sql_proses_tiga = "SELECT * FROM ajprosestiga WHERE kode_booking = '$kode_booking_clean'";
        $result_proses_tiga = $conn->query($sql_proses_tiga);
        if ($result_proses_tiga && $result_proses_tiga->num_rows > 0) {
            $proses_tiga_data = $result_proses_tiga->fetch_assoc();
        }
        
        // Tentukan status berdasarkan tabel proses
        $status_class = 'bg-warning';
        $status_text = 'Menunggu';
        
        if ($proses_tiga_data) {
            $status_class = 'bg-success';
            $status_text = 'Selesai';
        } elseif ($proses_dua_data) {
            $status_class = 'bg-primary';
            $status_text = 'Dalam Perjalanan';
        } elseif ($proses_data) {
            $status_class = 'bg-info';
            $status_text = 'Diterima';
        }
    } else {
        $error = "Data order dengan kode booking '$kode_booking' tidak ditemukan atau tidak memiliki akses!";
        
        // Debug: Tampilkan error jika ada
        if (!$result) {
            $error .= " Error: " . $conn->error;
        }
    }
} else {
    $error = "Kode booking tidak valid!";
}
?>



        <div class="form-container">
            <h3 class="form-title"><i class="fas fa-file-alt me-2"></i> Laporan Perjalanan - Hotel <?php echo htmlspecialchars($hotel_name); ?></h3>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div><?php echo $error; ?></div>
                </div>
            <?php elseif ($order_data): ?>
                <div class="form-row">
                    <div class="form-col-8">
                        <h5 class="text-primary">Kode Booking: <?php echo htmlspecialchars($order_data['kode_booking']); ?></h5>
                        <p class="text-muted mb-0">Detail perjalanan untuk order ini</p>
                    </div>
                    <div class="form-col-4 text-end">
                        <span class="badge <?php echo $status_class; ?> fs-6 p-2">
                            Status: <?php echo $status_text; ?>
                        </span>
                    </div>
                </div>
                
                <?php if ($status_text === 'Menunggu'): ?>
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle me-2"></i>Informasi Status</h6>
                    <p class="mb-0">Order Anda masih dalam proses menunggu konfirmasi. Silakan tunggu hingga driver menerima orderan ini.</p>
                </div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-col-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i> Informasi Order</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <th width="40%">Customer</th>
                                        <td><?php echo htmlspecialchars($order_data['nama_customer']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Telepon</th>
                                        <td><?php echo htmlspecialchars($order_data['telepon_customer']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Hotel</th>
                                        <td><?php echo htmlspecialchars($order_data['nama_hotel']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Pickup</th>
                                        <td><?php echo date('d/m/Y', strtotime($order_data['tanggal_pickup'])); ?> <?php echo htmlspecialchars($order_data['waktu_pickup']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Jumlah Penumpang</th>
                                        <td><?php echo htmlspecialchars($order_data['jumlah_penumpang']); ?> orang</td>
                                    </tr>
                                    <tr>
                                        <th>Catatan Khusus</th>
                                        <td><?php echo !empty($order_data['catatan_khusus']) ? htmlspecialchars($order_data['catatan_khusus']) : '-'; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-col-6">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0"><i class="fas fa-route me-2"></i> Rute Perjalanan</h6>
        </div>
        <div class="card-body">
            <table class="table table-sm">
                <tr>
                    <th width="40%">Dari</th>
                    <td>
                        <div class="rute-asal">
                            <div class="fw-bold mb-1">🟢 PENJEMPUTAN</div>
                            <div><strong>Zona:</strong> 
                                <?php 
                                $zona_asal_text = $order_data['kode_zona_asal'];
                                if (!empty($order_data['kabupaten_asal'])) $zona_asal_text .= " → " . $order_data['kabupaten_asal'];
                                if (!empty($order_data['kecamatan_asal'])) $zona_asal_text .= " → " . $order_data['kecamatan_asal'];
                                if (!empty($order_data['desa_asal'])) $zona_asal_text .= " → " . $order_data['desa_asal'];
                                echo htmlspecialchars($zona_asal_text);
                                ?>
                            </div>
                            <div><strong>Lokasi:</strong> <?php echo htmlspecialchars($order_data['lokasi_asal']); ?></div>
                            <?php if (!empty($order_data['alamat_asal'])): ?>
                                <div><strong>Alamat:</strong> <?php echo htmlspecialchars($order_data['alamat_asal']); ?></div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Ke</th>
                    <td>
                        <div class="rute-tujuan">
                            <div class="fw-bold mb-1">🔴 PENGANTARAN</div>
                            <div><strong>Zona:</strong> 
                                <?php 
                                $zona_tujuan_text = $order_data['kode_zona_tujuan'];
                                if (!empty($order_data['kabupaten_tujuan'])) $zona_tujuan_text .= " → " . $order_data['kabupaten_tujuan'];
                                if (!empty($order_data['kecamatan_tujuan'])) $zona_tujuan_text .= " → " . $order_data['kecamatan_tujuan'];
                                if (!empty($order_data['desa_tujuan'])) $zona_tujuan_text .= " → " . $order_data['desa_tujuan'];
                                echo htmlspecialchars($zona_tujuan_text);
                                ?>
                            </div>
                            <div><strong>Lokasi:</strong> <?php echo htmlspecialchars($order_data['lokasi_tujuan']); ?></div>
                            <?php if (!empty($order_data['alamat_tujuan'])): ?>
                                <div><strong>Alamat:</strong> <?php echo htmlspecialchars($order_data['alamat_tujuan']); ?></div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Driver</th>
                    <td>
                        <?php if (!empty($order_data['kode_driver']) && !empty($order_data['nama_driver'])): ?>
                            <div class="driver-info">
                                <div class="driver-name"><?php echo htmlspecialchars($order_data['nama_driver']); ?></div>
                                <div class="driver-phone"><?php echo htmlspecialchars($order_data['telepon_driver']); ?></div>
                                
                                <!-- Tampilkan foto kecil di sini -->
                                <div class="small-photos">
                                    <?php if (!empty($order_data['foto_wajah'])): ?>
                                    <div class="photo-container">
                                        <img src="https://antarjemput.id/driver/uploads/verifikasi/<?php echo htmlspecialchars($order_data['foto_wajah']); ?>" 
                                             alt="Foto Wajah Driver" 
                                             class="small-photo"
                                             onclick="showPhotoModal(this.src, 'Foto Wajah Driver')"
                                             onerror="this.src='https://via.placeholder.com/80x80?text=Foto+Tidak+Tersedia'">
                                        <div class="photo-caption">Wajah Driver</div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($order_data['foto_kendaraan'])): ?>
                                    <div class="photo-container">
                                        <img src="https://antarjemput.id/driver/uploads/verifikasi/<?php echo htmlspecialchars($order_data['foto_kendaraan']); ?>" 
                                             alt="Foto Kendaraan" 
                                             class="small-photo"
                                             onclick="showPhotoModal(this.src, 'Foto Kendaraan')"
                                             onerror="this.src='https://via.placeholder.com/80x80?text=Foto+Tidak+Tersedia'">
                                        <div class="photo-caption">Kendaraan</div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">Informasi driver akan tersedia setelah order diterima</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Metode Pembayaran</th>
                    <td>
                        <?php
                        $metode_pembayaran = isset($order_data['metode_pembayaran']) ? $order_data['metode_pembayaran'] : 'Belum dipilih';
                        echo htmlspecialchars($metode_pembayaran);
                        ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
                </div>
                
                <!-- Informasi Harga (Hanya Harga Hotel) -->
                <div class="form-row">
                    <div class="form-col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i> Detail Harga</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-sm">
                                            <tr class="table-primary">
                                                <th width="60%"><strong>Harga Hotel</strong></th>
                                                <td><strong>Rp <?php echo number_format($order_data['harga_hotel'], 0, ',', '.'); ?></strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Timeline Perjalanan -->
                <div class="form-row">
                    <div class="form-col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-history me-2"></i> Timeline Perjalanan</h6>
                            </div>
                            <div class="card-body">
                                <div class="timeline">
                                    <div class="timeline-item <?php echo $proses_data ? 'completed' : ''; ?>">
                                        <div class="timeline-marker">
                                            <?php if ($proses_data): ?>
                                                <i class="fas fa-check"></i>
                                            <?php else: ?>
                                                <i class="fas fa-clock"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Order Diterima</h6>
                                            <p class="text-muted mb-0">
                                                <?php if ($proses_data): ?>
                                                    Order diterima pada <?php echo date('d/m/Y H:i', strtotime($proses_data['created_at'])); ?>
                                                    <?php if (isset($proses_data['status_order'])): ?>
                                                        <div class="status-detail">
                                                            Status: <?php echo htmlspecialchars($proses_data['status_order']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    Menunggu konfirmasi
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="timeline-item <?php echo $proses_dua_data ? 'completed' : ''; ?>">
                                        <div class="timeline-marker">
                                            <?php if ($proses_dua_data): ?>
                                                <i class="fas fa-check"></i>
                                            <?php else: ?>
                                                <i class="fas fa-clock"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Dalam Perjalanan</h6>
                                            <p class="text-muted mb-0">
                                                <?php if ($proses_dua_data): ?>
                                                    Perjalanan dimulai pada <?php echo date('d/m/Y H:i', strtotime($proses_dua_data['created_at'])); ?>
                                                    <?php if (isset($proses_dua_data['status_order'])): ?>
                                                        <div class="status-detail">
                                                            Status: <?php echo htmlspecialchars($proses_dua_data['status_order']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    Menunggu dimulainya perjalanan
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="timeline-item <?php echo $proses_tiga_data ? 'completed' : ''; ?>">
                                        <div class="timeline-marker">
                                            <?php if ($proses_tiga_data): ?>
                                                <i class="fas fa-check"></i>
                                            <?php else: ?>
                                                <i class="fas fa-clock"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Perjalanan Selesai</h6>
                                            <p class="text-muted mb-0">
                                                <?php if ($proses_tiga_data): ?>
                                                    Perjalanan selesai pada <?php echo date('d/m/Y H:i', strtotime($proses_tiga_data['created_at'])); ?>
                                                    <?php if (isset($proses_tiga_data['status_order'])): ?>
                                                        <div class="status-detail">
                                                            Status: <?php echo htmlspecialchars($proses_tiga_data['status_order']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    Perjalanan belum selesai
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Informasi Pembayaran -->
                <div class="form-row">
                    <div class="form-col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-credit-card me-2"></i> Status Pembayaran</h6>
                            </div>
                            <div class="card-body">
                                <?php
                                $payment_class = '';
                                switch($order_data['status_pembayaran']) {
                                    case 'Pending': $payment_class = 'bg-warning'; break;
                                    case 'Lunas': $payment_class = 'bg-success'; break;
                                    case 'Dibatalkan': $payment_class = 'bg-danger'; break;
                                    default: $payment_class = 'bg-secondary';
                                }
                                ?>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-1">Status: <span class="badge <?php echo $payment_class; ?>"><?php echo htmlspecialchars($order_data['status_pembayaran']); ?></span></h5>
                                        <p class="text-muted mb-0">Metode: <?php echo htmlspecialchars($order_data['metode_pembayaran']); ?></p>
                                        <p class="text-muted mb-0">Total: Rp <?php echo number_format($order_data['harga_hotel'], 0, ',', '.'); ?></p>
                                    </div>
                                    <?php if ($order_data['status_pembayaran'] === 'Pending'): ?>
                                      <!--  <button class="btn btn-primary no-print">Konfirmasi Pembayaran</button> -->
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="form-row no-print">
                    <div class="form-col-12">
                        <div class="d-flex justify-content-between">
                            <a href="riwayat" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                            </a>
                           
                        </div>
                    </div>
                </div>
                
            <?php endif; ?>
        </div>


    <!-- Modal untuk menampilkan foto besar -->
    <div id="photoModal" class="photo-modal">
        <span class="close-modal" onclick="closePhotoModal()">&times;</span>
        <img class="modal-content" id="modalImage">
        <div id="modalCaption" class="modal-caption"></div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Fungsi untuk menampilkan foto dalam modal
    function showPhotoModal(src, caption) {
        const modal = document.getElementById('photoModal');
        const modalImg = document.getElementById('modalImage');
        const captionText = document.getElementById('modalCaption');
        
        modal.style.display = "block";
        modalImg.src = src;
        captionText.innerHTML = caption;
    }
    
    // Fungsi untuk menutup modal
    function closePhotoModal() {
        document.getElementById('photoModal').style.display = "none";
    }
    
    // Tutup modal jika diklik di luar gambar
    window.onclick = function(event) {
        const modal = document.getElementById('photoModal');
        if (event.target == modal) {
            closePhotoModal();
        }
    }
    
    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closePhotoModal();
        }
    });
    </script>
