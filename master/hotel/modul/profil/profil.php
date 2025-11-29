<?php
session_start();

// Periksa apakah session kode_hotel ada
if (!isset($_SESSION['kode_hotel']) || empty($_SESSION['kode_hotel'])) {
    echo "<div class='alert error'>Session kode hotel tidak ditemukan. Silakan login kembali.</div>";
    exit;
}
$kode_hotel = $_SESSION['kode_hotel'];

// Koneksi ke database (assuming $conn is defined elsewhere)
require_once 'config.php'; // Replace with your actual database connection file
?>

    <div class="container">
        <div class="col-lg-6">
            <div class="form-container">
                <div class="form-title">
                    <i class="fas fa-hotel me-2"></i> Informasi Hotel
                </div>

                <?php
                // Query dengan prepared statement
                $query_hotel = "SELECT * FROM ajhotels WHERE kode_hotel = ? LIMIT 1";
                $stmt = mysqli_prepare($conn, $query_hotel);
                mysqli_stmt_bind_param($stmt, "s", $kode_hotel);
                mysqli_stmt_execute($stmt);
                $result_hotel = mysqli_stmt_get_result($stmt);

                if ($result_hotel && mysqli_num_rows($result_hotel) > 0) {
                    $data_hotel = mysqli_fetch_assoc($result_hotel);

                    // Cek apakah ada gambar hotel
                    $img_path = "https://antarjemput.id/hotel/uploads/" . $data_hotel['img'];
                    $has_image = !empty($data_hotel['img']) && @file_get_contents($img_path) !== false;
                ?>
                <!-- Gambar Hotel -->
                <div class="image-container">
                    <label>Foto Hotel</label>
                    <?php if ($has_image): ?>
                        <img src="<?php echo htmlspecialchars($img_path); ?>" alt="Foto Hotel">
                    <?php else: ?>
                        <div class="no-image">
                            <i class="fas fa-image"></i>
                            <div>Tidak ada gambar</div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Form Upload Gambar -->
                    <form action="upload_hotel_image.php" method="post" enctype="multipart/form-data" class="upload-form">
                        <input type="hidden" name="kode_hotel" value="<?php echo htmlspecialchars($data_hotel['kode_hotel']); ?>">
                        <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($data_hotel['img']); ?>">
                        <input type="file" name="hotel_image" accept="image/*">
                        <button type="submit"><i class="fas fa-upload"></i> Upload</button>
                    </form>
                </div>
                
                <div class="form-group">
                    <i class="fas fa-code"></i>
                    <div>
                        <label>Kode Hotel</label>
                        <div class="value"><?php echo htmlspecialchars($data_hotel['kode_hotel']); ?></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <i class="fas fa-hotel"></i>
                    <div>
                        <label>Nama Hotel</label>
                        <div class="value"><?php echo htmlspecialchars($data_hotel['nama_hotel']); ?></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <label>Alamat</label>
                        <div class="value"><?php echo htmlspecialchars($data_hotel['alamat']); ?></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <i class="fas fa-phone"></i>
                    <div>
                        <label>Telepon</label>
                        <div class="value"><?php echo htmlspecialchars($data_hotel['telepon']); ?></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <label>Email</label>
                        <div class="value"><?php echo htmlspecialchars($data_hotel['email']); ?></div>
                    </div>
                </div>
                <?php
                } else {
                    echo "<div class='alert error'>Data hotel dengan kode $kode_hotel tidak ditemukan</div>";
                }

                // Tutup statement dan koneksi
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                ?>
            </div>
        </div>
    </div>
