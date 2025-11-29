<style>
.rekening-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.rekening-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f0f0f0;
}

.rekening-header h1 {
    font-size: 24px;
    color: #333;
    margin: 0;
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    font-size: 16px;
}

.alert-success {
    background-color: #e6ffed;
    color: #2e7d32;
}

.alert-warning {
    background-color: #fff3e0;
    color: #f57c00;
}

.alert-error {
    background-color: #ffebee;
    color: #d32f2f;
}

.alert i {
    margin-right: 10px;
}

.rekening-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.rekening-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
    border-left: 4px solid #3182ce;
    transition: all 0.3s ease;
    position: relative;
}

.rekening-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

.account-item {
    display: flex;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #e0e0e0;
}

.account-item:last-child {
    border-bottom: none;
}

.account-icon {
    font-size: 24px;
    color: #1976d2;
    margin-right: 15px;
}

.account-detail {
    flex-grow: 1;
}

.account-label {
    font-size: 14px;
    color: #666;
}

.account-value {
    font-size: 16px;
    color: #333;
    font-weight: 500;
}

.support-box {
    background-color: #e3f2fd;
    border-radius: 8px;
    padding: 20px;
    display: flex;
    align-items: center;
    font-size: 14px;
    color: #1976d2;
    margin-top: 20px;
}

.support-box i {
    margin-right: 12px;
    font-size: 20px;
}

.support-box p {
    margin: 0;
    line-height: 1.4;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: flex;
    align-items: center;
    font-size: 14px;
    color: #333;
    margin-bottom: 8px;
}

.form-label i {
    margin-right: 8px;
    color: #1976d2;
}

.form-control {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: #1976d2;
    box-shadow: 0 0 5px rgba(25, 118, 210, 0.3);
}

.btn-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 12px;
    background-color: #1976d2;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-submit i {
    margin-right: 8px;
}

.btn-submit:hover {
    background-color: #1565c0;
}
</style>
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

// Proses input data rekening jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

// Ambil data rekening driver dari tabel ajrekeningdriver
$query = "SELECT * FROM ajrekeningdriver WHERE kode_driver = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("s", $driver_kode);
$stmt->execute();
$rekening_result = $stmt->get_result();
$rekening_data = $rekening_result->fetch_assoc();
$stmt->close();
?>


    <div class="rekening-container">
        <div class="rekening-header">
            <h2 class="section-title">Data Rekening Bank</h2>
        </div>
        
        <div class="content">
            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : ($message_type === 'warning' ? 'warning' : 'error'); ?>">
                    <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : ($message_type === 'warning' ? 'exclamation-triangle' : 'exclamation-circle'); ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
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
        </div>
    </div>
