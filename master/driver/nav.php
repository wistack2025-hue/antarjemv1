<?php
include'config.php';
$profil = null;
$stmt = $conn->prepare("SELECT * FROM ajprofil WHERE kode_driver = ?");
$stmt->bind_param("s", $driver_kode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $profil = $result->fetch_assoc();
}

$stmt->close();
$conn->close();
?>
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="logo-text">
                        <h2>AntarJemput.id</h2>
                        <small><?=$driver_kode?></small>
                    </div>
                </div>
                <button class="close-sidebar" id="closeSidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <ul class="nav-menu">
                <li><a href="dashboard" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="orders"><i class="fas fa-1"></i> Terima Pesanan</a></li>
<li><a href="ordersdua"><i class="fas fa-2"></i> Dalam Perjalanan</a></li>
<li><a href="orderstiga"><i class="fas fa-3"></i> Selesai</a></li>
<li><a href="riwayat"><i class="fas fa-4"></i> Riwayat</a></li>
<li><a href="rekening"><i class="fas fa-4"></i> Rekening Bank</a></li>
                <li><a href="verifikasi"><i class="fas fa-cog"></i> Verifikasi</a></li>
                                <li><a href="bantuan"><i class="fas fa-cog"></i> Bantuan</a></li>
            </ul>
            
            <div class="driver-profile">
                 <?php if (!empty($profil['img'])): ?>
                <img src="uploads/profil/<?php echo htmlspecialchars($profil['img']); ?>" alt="Driver" class="driver-avatar">
                 <?php else: ?>
        <div class="header-default-avatar">
            <i class="fas fa-user"></i>
        </div>
    <?php endif; ?>
                <div class="driver-name"><?php echo htmlspecialchars($driver_nama); ?></div>
                <div class="driver-vehicle"><?= $nomor_unit; ?></div>
            </div>
        </div>