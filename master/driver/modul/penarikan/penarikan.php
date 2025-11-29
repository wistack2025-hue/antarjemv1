<?php
session_start();

// Koneksi ke database
$host = 'localhost';
$dbname = 'ranj7473_antarjemput';
$username = 'ranj7473_antarjemput';
$password = 'ranj7473_antarjemput';

// Buat koneksi
$mysqli = new mysqli($host, $username, $password, $dbname);

// Periksa koneksi
if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

if (!isset($_SESSION['driver_kode'])) {
    die("Anda harus login terlebih dahulu.");
}

$driver_kode = $_SESSION['driver_kode'];

// Minimum withdrawal amount
$min_withdrawal = 25000;

// Calculate total commission (hanya komisi yang belum ditarik)
$total_komisi_query = "SELECT 
                        (SELECT COALESCE(SUM(jumlah), 0) FROM ajkomisi WHERE kode_referral = ?) 
                        - 
                        (SELECT COALESCE(SUM(jumlah), 0) FROM ajpenarikan WHERE kode_driver = ? AND status IN ('Menunggu', 'Selesai')) 
                        AS total_komisi";
$total_komisi_stmt = $mysqli->prepare($total_komisi_query);
$total_komisi_stmt->bind_param("ss", $driver_kode, $driver_kode);
$total_komisi_stmt->execute();
$total_komisi_result = $total_komisi_stmt->get_result();
$total_komisi = $total_komisi_result->fetch_assoc()['total_komisi'] ?? 0;
$total_komisi_stmt->close();

// Proses input data rekening jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_rekening'])) {
    $nama_rekening = $_POST['nama_rekening'];
    $nomor_rekening = $_POST['nomor_rekening'];
    $bank_rekening = $_POST['bank_rekening'];
    
    // Validasi input
    if (!empty($nama_rekening) && !empty($nomor_rekening) && !empty($bank_rekening)) {
        // Cek apakah driver sudah punya rekening
        $check_query = "SELECT * FROM ajrekeningdriver WHERE kode_driver = ?";
        $check_stmt = $mysqli->prepare($check_query);
        $check_stmt->bind_param("s", $driver_kode);
        $check_stmt->execute();
        $existing_data = $check_stmt->get_result()->fetch_assoc();
        $check_stmt->close();
        
        if ($existing_data) {
            $message = "Anda sudah memiliki rekening terdaftar. Untuk perubahan hubungi admin.";
            $message_type = "warning";
        } else {
            // Insert data rekening baru
            $uuid = uniqid();
            $insert_query = "INSERT INTO ajrekeningdriver (uuid_rekening, kode_driver, nama_rekening, nomor_rekening, bank_rekening) 
                             VALUES (?, ?, ?, ?, ?)";
            $insert_stmt = $mysqli->prepare($insert_query);
            $insert_stmt->bind_param("sssss", $uuid, $driver_kode, $nama_rekening, $nomor_rekening, $bank_rekening);
            
            if ($insert_stmt->execute()) {
                $message = "Data rekening berhasil disimpan!";
                $message_type = "success";
                // Refresh data
                header("Refresh: 2");
            } else {
                $message = "Error: " . $insert_stmt->error;
                $message_type = "error";
            }
            $insert_stmt->close();
        }
    } else {
        $message = "Semua field harus diisi!";
        $message_type = "error";
    }
}

// Proses penarikan jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_penarikan'])) {
    $jumlah_penarikan = (int)$_POST['jumlah'] ?? 0;
    
    // Validasi input
    if ($jumlah_penarikan < $min_withdrawal) {
        $message = "Jumlah penarikan minimal Rp " . number_format($min_withdrawal, 0, ',', '.') . "!";
        $message_type = "error";
    } elseif ($jumlah_penarikan > $total_komisi) {
        $message = "Jumlah penarikan melebihi total komisi Anda!";
        $message_type = "error";
    } else {
        // Cek apakah driver punya rekening
        $check_rekening_query = "SELECT * FROM ajrekeningdriver WHERE kode_driver = ?";
        $check_rekening_stmt = $mysqli->prepare($check_rekening_query);
        $check_rekening_stmt->bind_param("s", $driver_kode);
        $check_rekening_stmt->execute();
        $rekening_data = $check_rekening_stmt->get_result()->fetch_assoc();
        $check_rekening_stmt->close();
        
        if (!$rekening_data) {
            $message = "Silakan isi data rekening terlebih dahulu sebelum melakukan penarikan!";
            $message_type = "error";
        } else {
            // Generate kode_penarikan (AJWD + YYYYMMDD + NNN)
            $date = date('Ymd');
            $prefix = "AJWD{$date}";
            $sequence_query = "SELECT COUNT(*) as count FROM ajpenarikan WHERE kode_penarikan LIKE '$prefix%'";
            $sequence_result = $mysqli->query($sequence_query);
            $sequence = $sequence_result->fetch_assoc()['count'] + 1;
            $kode_penarikan = sprintf("%s%03d", $prefix, $sequence);
            
            // Mulai transaksi
            $mysqli->begin_transaction();
            
            try {
                // Insert penarikan
                $insert_penarikan_query = "INSERT INTO ajpenarikan (kode_penarikan, kode_driver, jumlah, status, tanggal_penarikan) 
                                           VALUES (?, ?, ?, 'Menunggu', NOW())";
                $insert_penarikan_stmt = $mysqli->prepare($insert_penarikan_query);
                $insert_penarikan_stmt->bind_param("ssi", $kode_penarikan, $driver_kode, $jumlah_penarikan);
                
                if ($insert_penarikan_stmt->execute()) {
                    // Komisi otomatis berkurang karena kita menghitung selisih antara komisi dan penarikan
                    $message = "Permintaan penarikan berhasil diajukan! Saldo komisi Anda telah dikurangi.";
                    $message_type = "success";
                    
                    // Commit transaksi
                    $mysqli->commit();
                    
                    header("Refresh: 2");
                } else {
                    throw new Exception("Error: " . $insert_penarikan_stmt->error);
                }
                $insert_penarikan_stmt->close();
            } catch (Exception $e) {
                // Rollback transaksi jika ada error
                $mysqli->rollback();
                $message = $e->getMessage();
                $message_type = "error";
            }
        }
    }
}

// Ambil data rekening driver
$rekening_query = "SELECT * FROM ajrekeningdriver WHERE kode_driver = ?";
$rekening_stmt = $mysqli->prepare($rekening_query);
$rekening_stmt->bind_param("s", $driver_kode);
$rekening_stmt->execute();
$rekening_result = $rekening_stmt->get_result();
$rekening_data = $rekening_result->fetch_assoc();
$rekening_stmt->close();

// Ambil data penarikan
$penarikan_query = "SELECT * FROM ajpenarikan WHERE kode_driver = ? ORDER BY tanggal_penarikan DESC";
$penarikan_stmt = $mysqli->prepare($penarikan_query);
$penarikan_stmt->bind_param("s", $driver_kode);
$penarikan_stmt->execute();
$penarikan_result = $penarikan_stmt->get_result();
$penarikan_data = $penarikan_result->fetch_all(MYSQLI_ASSOC);
$penarikan_stmt->close();
?>
<style>
/* Parent container to ensure consistent width across all sections */
.content {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    box-sizing: border-box;
}

/* Orders Container (reverted to gray border) */
.orders-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
    transition: all 0.3s ease;
}

.orders-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Section Title */
.section-title {
    color: #2d3748;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    color: #e53e3e; /* Red icon */
}

/* Rekening Card (reverted to gray border) */
.rekening-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
    transition: all 0.3s ease;
}

.rekening-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Account Item */
.account-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.account-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.account-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #fff5f5; /* Light red background */
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
}

.account-icon i {
    color: #e53e3e; /* Red icon */
    font-size: 20px;
}

.account-detail {
    flex: 1;
}

.account-label {
    font-size: 14px;
    font-weight: 500;
    color: #4a5568;
    margin-bottom: 5px;
}

.account-value {
    font-size: 16px;
    font-weight: 600;
    color: #2d3748;
}

/* Form Group */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.form-label i {
    color: #e53e3e; /* Red icon */
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    color: #2d3748;
    background-color: #fff;
    transition: border-color 0.2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #e53e3e; /* Red border on focus */
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1); /* Light red shadow */
}

.form-control[readonly] {
    background-color: #f7fafc;
    cursor: not-allowed;
}

.form-control::placeholder {
    color: #a0aec0;
}

/* Submit Button */
.btn-submit, .form-btn-submit {
    background-color: #e53e3e; /* Red background */
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.btn-submit:hover, .form-btn-submit:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btn-submit:active, .form-btn-submit:active {
    transform: translateY(0);
}

/* Alert Styling */
.alert {
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
}

.alert-success {
    background-color: #f0fff4;
    color: #38a169;
    border-color: #9ae6b4;
}

.alert-error {
    background-color: #fff5f5;
    color: #e53e3e;
    border-color: #fc8181;
}

.alert-warning {
    background-color: #fffaf0;
    color: #d69e2e;
    border-color: #faf089;
}

.alert i {
    font-size: 16px;
}

/* Support Box */
.support-box {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px 15px;
    margin: 15px 0;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #444;
}

.support-box i {
    color: #e53e3e; /* Red icon */
}

/* Withdrawal Table */
.withdrawal-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
}

.withdrawal-table th,
.withdrawal-table td {
    padding: 12px 15px;
    text-align: left;
    font-size: 14px;
    border-bottom: 1px solid #e2e8f0;
}

.withdrawal-table th {
    background-color: #fff5f5; /* Light red background */
    color: #2d3748;
    font-weight: 600;
}

.withdrawal-table td {
    color: #2d3748;
}

.withdrawal-table .status-menunggu {
    background-color: #fffaf0;
    color: #d69e2e;
    border: 1px solid #faf089;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.withdrawal-table .status-selesai {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Profile Form Containers (reverted to gray border) */
.form-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
    transition: all 0.3s ease;
}

.form-section:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Earnings Card (reverted to gray border) */
.earnings-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
}

.earnings-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Order Card (reverted to gray border) */
.order-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
    transition: all 0.3s ease;
    position: relative;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

/* Form Note (reverted to gray border) */
.form-note {
    background-color: #fff8f8;
    border-radius: 4px;
    padding: 12px 15px;
    margin: 20px 0;
    font-size: 13px;
    color: #444;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
}

.form-note i {
    color: #e53e3e; /* Red icon */
    margin-right: 8px;
}

/* Special Notes (reverted to gray border) */
.special-notes {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px;
    margin: 15px 0;
    border: 1px solid #e2e8f0; /* Reverted to gray border */
}

/* Profile Preview Image (red border) */
.profile-preview img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e53e3e; /* Red border */
}

/* Form File Upload (red theme) */
.form-file-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 25px;
    border: 2px dashed #e53e3e; /* Red dashed border */
    border-radius: 8px;
    background-color: #fff8f8;
    color: #e53e3e; /* Red text */
    cursor: pointer;
    transition: all 0.3s;
}

.form-file-label:hover {
    background-color: #ffe6e6;
    border-color: #c0392b; /* Darker red on hover */
}

/* Remove File Button (red theme) */
.remove-file-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #e53e3e; /* Red background */
    color: white;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    transition: all 0.2s;
}

.remove-file-btn:hover {
    background: #c0392b; /* Darker red on hover */
    transform: scale(1.1);
}

/* Pickup Date/Time (red theme) */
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
    color: #e53e3e; /* Red icon */
}

/* Info Label (red theme) */
.info-label i {
    width: 16px;
    color: #e53e3e; /* Red icon */
}

/* Accept Button (red theme) */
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
    background-color: #e53e3e; /* Red background */
    color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.accept-button:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

/* Media Queries */
@media (max-width: 768px) {
    .content {
        padding: 15px;
    }

    .orders-container, .rekening-card, .form-section, .earnings-card, .order-card {
        padding: 15px;
        margin-bottom: 16px;
    }

    .section-title {
        font-size: 20px;
    }

    .form-control {
        font-size: 13px;
        padding: 8px 10px;
    }

    .btn-submit, .form-btn-submit {
        font-size: 14px;
        padding: 10px 18px;
    }

    .withdrawal-table th,
    .withdrawal-table td {
        padding: 10px;
        font-size: 13px;
    }

    .profile-preview img {
        width: 120px;
        height: 120px;
    }

    .default-profile {
        width: 120px;
        height: 120px;
    }

    .default-profile i {
        font-size: 60px;
    }

    .form-file-label {
        padding: 20px;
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
    .orders-container, .rekening-card, .form-section, .earnings-card {
        padding: 12px;
        margin-bottom: 12px;
    }

    .section-title {
        font-size: 18px;
    }

    .account-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .account-icon {
        margin-right: 0;
        margin-bottom: 8px;
    }

    .withdrawal-table {
        display: block;
        overflow-x: auto;
    }

    .withdrawal-table th,
    .withdrawal-table td {
        font-size: 12px;
        padding: 8px;
    }

    .welcome-title {
        font-size: 18px;
    }

    .welcome-subtitle {
        font-size: 13px;
    }
}
</style>

<div class="orders-container">
    <div class="rekening-header">
        <h2 class="section-title">Total Komisi</h2>
    </div>
    
    <div class="content">
        <!-- Display Total Commission -->
        <div class="rekening-card">
            <div class="account-item">
                <div class="account-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="account-detail">
                    <div class="account-label">Total Komisi Tersedia</div>
                    <div class="account-value">Rp <?php echo number_format($total_komisi, 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="orders-container">
    <div class="rekening-header">
        <h2 class="section-title">Data Rekening Bank</h2>
    </div>
    
    <div class="content">
        <!-- Display Message -->
        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : ($message_type === 'warning' ? 'warning' : 'error'); ?>">
                <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : ($message_type === 'warning' ? 'exclamation-triangle' : 'exclamation-circle'); ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Display Rekening Data or Form -->
        <?php if ($rekening_data): ?>
            <div class="rekening-list">
                <div class="rekening-card">
                    <div class="account-item">
                        <div class="account-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="account-detail">
                            <div class="account-label">Nama Pemilik Rekening</div>
                            <div class="account-value"><?php echo htmlspecialchars($rekening_data['nama_rekening']); ?></div>
                        </div>
                    </div>
                    
                    <div class="account-item">
                        <div class="account-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="account-detail">
                            <div class="account-label">Nomor Rekening</div>
                            <div class="account-value"><?php echo htmlspecialchars($rekening_data['nomor_rekening']); ?></div>
                        </div>
                    </div>
                    
                    <div class="account-item">
                        <div class="account-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="account-detail">
                            <div class="account-label">Nama Bank</div>
                            <div class="account-value"><?php echo htmlspecialchars($rekening_data['bank_rekening']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="support-box">
                <i class="fas fa-headset"></i>
                <p>Untuk mengubah data rekening, silakan hubungi admin.</p>
            </div>
        <?php else: ?>
            <form id="rekeningForm" method="POST">
                <input type="hidden" name="submit_rekening" value="1">
                <div class="form-group">
                    <label class="form-label" for="nama_rekening">
                        <i class="fas fa-user"></i> Nama Pemilik Rekening
                    </label>
                    <input type="text" class="form-control" id="nama_rekening" name="nama_rekening" placeholder="Masukkan nama sesuai rekening" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="nomor_rekening">
                        <i class="fas fa-credit-card"></i> Nomor Rekening
                    </label>
                    <input type="text" class="form-control" id="nomor_rekening" name="nomor_rekening" placeholder="Masukkan nomor rekening" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="bank_rekening">
                        <i class="fas fa-building"></i> Nama Bank
                    </label>
                    <input type="text" class="form-control" id="bank_rekening" name="bank_rekening" placeholder="Contoh: BCA, Mandiri, BNI, dll" required>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Simpan Data Rekening
                </button>
            </form>
        <?php endif; ?>
        
        <!-- Withdrawal Form -->
        <div class="rekening-container">
            <div class="rekening-header">
                <h2 class="section-title">Form Penarikan Komisi</h2>
            </div>
            <?php if ($rekening_data): ?>
                <form id="penarikanForm" method="POST">
                    <input type="hidden" name="submit_penarikan" value="1">
                    <input type="hidden" name="kode_driver" value="<?php echo htmlspecialchars($driver_kode); ?>">
                    <div class="form-group">
                        <label class="form-label" for="nama_rekening">
                            <i class="fas fa-user"></i> Nama Pemilik Rekening
                        </label>
                        <input type="text" class="form-control" id="nama_rekening" name="nama_rekening" value="<?php echo htmlspecialchars($rekening_data['nama_rekening']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="nomor_rekening">
                            <i class="fas fa-credit-card"></i> Nomor Rekening
                        </label>
                        <input type="text" class="form-control" id="nomor_rekening" name="nomor_rekening" value="<?php echo htmlspecialchars($rekening_data['nomor_rekening']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="bank_rekening">
                            <i class="fas fa-building"></i> Nama Bank
                        </label>
                        <input type="text" class="form-control" id="bank_rekening" name="bank_rekening" value="<?php echo htmlspecialchars($rekening_data['bank_rekening']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="jumlah">
                            <i class="fas fa-money-bill-wave"></i> Jumlah Penarikan (Rp)
                        </label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Minimal Rp <?php echo number_format($min_withdrawal, 0, ',', '.'); ?>" min="<?php echo $min_withdrawal; ?>" max="<?php echo $total_komisi; ?>" required>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Ajukan Penarikan
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    Silakan isi data rekening terlebih dahulu sebelum melakukan penarikan!
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Withdrawal History -->
        <div class="rekening-container">
            <div class="rekening-header">
                <h2 class="section-title">Riwayat Penarikan</h2>
            </div>
            <?php if ($penarikan_data): ?>
                <table class="withdrawal-table">
                    <thead>
                        <tr>
                            <th>Kode Penarikan</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($penarikan_data as $penarikan): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($penarikan['kode_penarikan']); ?></td>
                                <td>Rp <?php echo number_format($penarikan['jumlah'], 0, ',', '.'); ?></td>
                                <td class="status-<?php echo strtolower(str_replace(' ', '-', $penarikan['status'])); ?>">
                                    <?php echo htmlspecialchars($penarikan['status']); ?>
                                </td>
                                <td><?php echo date('d-m-Y H:i', strtotime($penarikan['tanggal_penarikan'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Belum ada riwayat penarikan.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>