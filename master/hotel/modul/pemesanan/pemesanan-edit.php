<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'config.php';

// Fungsi untuk membersihkan input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk memformat angka
function format_angka($angka) {
    return number_format($angka, 0, ',', '.');
}

// Fungsi untuk menghapus format angka
function unformat_angka($angka) {
    return str_replace('.', '', $angka);
}

// Ambil data hotel dari session
$hotel_id = $_SESSION['hotel_id'];
$hotel_name = $_SESSION['hotel_name'];
$kode_hotel = $_SESSION['kode_hotel'];

// Ambil ID order dari parameter URL
$idorder = isset($_GET['id']) ? clean_input($_GET['id']) : '';

// Ambil data order yang akan diedit
$order_data = null;
if (!empty($idorder)) {
    $sql = "SELECT * FROM ajorders WHERE idorder = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idorder);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $order_data = $result->fetch_assoc();
    } else {
        $error = "Data order tidak ditemukan!";
    }
    $stmt->close();
} else {
    $error = "ID Order tidak valid!";
}

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($order_data)) {
    // Membersihkan dan mengambil data dari form
    $kode_booking = strtoupper(clean_input($_POST['kode_booking']));
    $idhotel = clean_input($_POST['idhotel']);
    $kode_hotel = clean_input($_POST['kode_hotel']);
    $nama_customer = clean_input($_POST['nama_customer']);
    $telepon_customer = clean_input($_POST['telepon_customer']);
    $jumlah_penumpang = clean_input($_POST['jumlah_penumpang']);
    $catatan_khusus = clean_input($_POST['catatan_khusus']);
    $kode_zona_asal = clean_input($_POST['kode_zona_asal']);
    $id_pickup_location = clean_input($_POST['id_pickup_location']);
    $kode_zona_tujuan = clean_input($_POST['kode_zona_tujuan']);
    $id_dropoff_location = clean_input($_POST['id_dropoff_location']);
    $kode_matrix = clean_input($_POST['kode_matrix']);
    $tanggal_pickup = clean_input($_POST['tanggal_pickup']);
    $waktu_pickup = clean_input($_POST['waktu_pickup']);
    $harga_driver = unformat_angka(clean_input($_POST['harga_driver']));
    $harga_hotel = unformat_angka(clean_input($_POST['harga_hotel']));
    $metode_pembayaran = clean_input($_POST['metode_pembayaran']);
    $status_pembayaran = clean_input($_POST['status_pembayaran']);
    $status_order = clean_input($_POST['status_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Validasi
    $errors = [];
    
    if (empty($kode_booking)) {
        $errors[] = "Kode booking harus diisi!";
    }
    
    if (empty($idhotel)) {
        $errors[] = "Hotel harus diisi!";
    }
    
    if (empty($nama_customer)) {
        $errors[] = "Nama customer harus diisi!";
    }
    
    // Telepon sekarang optional, hanya validasi jika diisi
    if (!empty($telepon_customer) && !preg_match('/^[0-9]{10,15}$/', $telepon_customer)) {
        $errors[] = "Format telepon customer tidak valid!";
    }
    
    if (empty($kode_zona_asal)) {
        $errors[] = "Zona asal harus dipilih!";
    }
    
    if (empty($id_pickup_location)) {
        $errors[] = "Lokasi penjemputan harus dipilih!";
    }
    
    if (empty($kode_zona_tujuan)) {
        $errors[] = "Zona tujuan harus dipilih!";
    }
    
    if (empty($id_dropoff_location)) {
        $errors[] = "Lokasi pengantaran harus dipilih!";
    }
    
    if (empty($tanggal_pickup)) {
        $errors[] = "Tanggal pickup harus diisi!";
    }
    
    if (empty($waktu_pickup)) {
        $errors[] = "Waktu pickup harus diisi!";
    }
    
    if (empty($harga_driver) || !is_numeric($harga_driver)) {
        $errors[] = "Harga driver harus diisi dan berupa angka!";
    }
    
    if (empty($harga_hotel) || !is_numeric($harga_hotel)) {
        $errors[] = "Harga hotel harus diisi dan berupa angka!";
    }
    
    // Jika tidak ada error, lanjutkan proses
    if (empty($errors)) {
        // Cek duplikasi kode booking (kecuali untuk data yang sedang diedit)
        $check_sql = "SELECT idorder FROM ajorders WHERE kode_booking = ? AND idorder != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $kode_booking, $idorder);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $errors[] = "Kode booking sudah digunakan!";
        } else {
            // Update data menggunakan prepared statement
            $sql = "UPDATE ajorders SET 
                    kode_booking = ?, idhotel = ?, kode_hotel = ?, nama_hotel = ?, 
                    nama_customer = ?, telepon_customer = ?, jumlah_penumpang = ?, 
                    catatan_khusus = ?, kode_zona_asal = ?, id_pickup_location = ?, 
                    kode_zona_tujuan = ?, id_dropoff_location = ?, kode_matrix = ?, 
                    tanggal_pickup = ?, waktu_pickup = ?, harga_driver = ?, 
                    harga_hotel = ?, metode_pembayaran = ?, status_pembayaran = ?, 
                    status_order = ?, is_active = ? 
                    WHERE idorder = ?";
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                $errors[] = "Error preparing statement: " . $conn->error;
            } else {
                // Bind parameters
                $stmt->bind_param("sissssissssisssiisssii", 
                    $kode_booking, $idhotel, $kode_hotel, $hotel_name,
                    $nama_customer, $telepon_customer, $jumlah_penumpang, $catatan_khusus,
                    $kode_zona_asal, $id_pickup_location, $kode_zona_tujuan, $id_dropoff_location,
                    $kode_matrix, $tanggal_pickup, $waktu_pickup, $harga_driver, $harga_hotel,
                    $metode_pembayaran, $status_pembayaran, $status_order, $is_active, $idorder
                );
                
                if ($stmt->execute()) {
                    $success = "Order berhasil diperbarui!";
                    // Ambil data terbaru
                    $sql = "SELECT * FROM ajorders WHERE idorder = ?";
                    $stmt2 = $conn->prepare($sql);
                    $stmt2->bind_param("i", $idorder);
                    $stmt2->execute();
                    $result = $stmt2->get_result();
                    $order_data = $result->fetch_assoc();
                    $stmt2->close();
                } else {
                    $errors[] = "Error: " . $stmt->error;
                }
                
                $stmt->close();
            }
        }
        $check_stmt->close();
    }
    
    // Jika ada error, tampilkan semua
    if (!empty($errors)) {
        $error = implode("<br>", $errors);
    }
}

// Ambil data zona untuk dropdown
$zona_sql = "SELECT kode_zona, wilayah, area FROM ajzonas ORDER BY kode_zona ASC";
$zona_result = $conn->query($zona_sql);

// Ambil data lokasi untuk dropdown
$lokasi_sql = "SELECT idlocations, nama_lokasi, kode_zona, kategori FROM ajlocations WHERE is_active = 1 ORDER BY nama_lokasi ASC";
$lokasi_result = $conn->query($lokasi_sql);

// Ambil data matrix price untuk dropdown
$matrix_sql = "SELECT kode_matrix, kode_zona_asal, kode_zona_tujuan, harga_driver, harga_hotel 
               FROM ajmatrix_price WHERE is_active = 1 ORDER BY kode_matrix ASC";
$matrix_result = $conn->query($matrix_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemesanan Transportasi</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .form-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        
        .form-col-4 {
            flex: 0 0 32%;
            max-width: 32%;
            margin-right: 2%;
        }
        
        .form-col-4:last-child {
            margin-right: 0;
        }
        
        .form-col-6 {
            flex: 0 0 48%;
            max-width: 48%;
            margin-right: 4%;
        }
        
        .form-col-6:last-child {
            margin-right: 0;
        }
        
        .form-col-12 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        
        .form-label {
            font-weight: 600;
            color: #34495e;
            margin-bottom: 8px;
            display: block;
        }
        
        .form-control, .form-select {
            border: 1px solid #dce4ec;
            border-radius: 5px;
            padding: 12px 15px;
            width: 100%;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .input-group-icon {
            background-color: #f8f9fa;
            border-right: none;
        }
        
        .btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-light {
            background-color: #ecf0f1;
            color: #7f8c8d;
        }
        
        .btn-light:hover {
            background-color: #dde4e6;
            color: #34495e;
        }
        
        .alert {
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        
        .alert-info {
            background-color: #e3f2fd;
            color: #1565c0;
            border: 1px solid #90caf9;
        }
        
        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }
        
        .form-check-input:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
        
        .input-group-text {
            background-color: #f8f9fa;
        }
        
        @media (max-width: 992px) {
            .form-col-4 {
                flex: 0 0 48%;
                max-width: 48%;
                margin-right: 4%;
                margin-bottom: 20px;
            }
            
            .form-col-4:nth-child(2n) {
                margin-right: 0;
            }
        }
        
        @media (max-width: 768px) {
            .form-col-4, .form-col-6 {
                flex: 0 0 100%;
                max-width: 100%;
                margin-right: 0;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h3 class="form-title"><i class="fas fa-edit me-2"></i> Edit Pemesanan Transportasi</h3>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div><?php echo $error; ?></div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <div><?php echo $success; ?></div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($order_data)): ?>
        <form method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="idorder" value="<?php echo $idorder; ?>">
            
            <div class="form-row">
                <div class="form-col-4">
                    <label for="kode_booking" class="form-label">Kode Booking <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-ticket-alt"></i></span>
                        <input type="text" class="form-control" id="kode_booking" name="kode_booking" 
                               value="<?php echo htmlspecialchars($order_data['kode_booking']); ?>" required 
                               placeholder="Kode booking" style="text-transform:uppercase">
                    </div>
                </div>
                
                <div class="form-col-4">
                    <label class="form-label">Hotel <span class="text-danger">*</span></label>
                    <input type="hidden" name="idhotel" value="<?php echo htmlspecialchars($hotel_id); ?>">
                    <input type="hidden" name="kode_hotel" value="<?php echo htmlspecialchars($kode_hotel); ?>">
                    <div class="form-control" readonly><?php echo htmlspecialchars($hotel_name) . ' (' . htmlspecialchars($kode_hotel) . ')'; ?></div>
                </div>
                
                <div class="form-col-4">
                    <label for="nama_customer" class="form-label">Nama Customer <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="nama_customer" name="nama_customer" 
                               value="<?php echo htmlspecialchars($order_data['nama_customer']); ?>" required 
                               placeholder="Nama lengkap customer">
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col-4">
                    <label for="telepon_customer" class="form-label">Telepon Customer</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-phone"></i></span>
                        <input type="text" class="form-control" id="telepon_customer" name="telepon_customer" 
                               value="<?php echo htmlspecialchars($order_data['telepon_customer']); ?>" 
                               placeholder="081234567890 (opsional)">
                    </div>
                </div>
                
                <div class="form-col-4">
                    <label for="jumlah_penumpang" class="form-label">Jumlah Penumpang</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-users"></i></span>
                        <input type="number" class="form-control" id="jumlah_penumpang" name="jumlah_penumpang" 
                               value="<?php echo htmlspecialchars($order_data['jumlah_penumpang']); ?>" min="1" 
                               placeholder="Jumlah penumpang">
                    </div>
                </div>
                
                <div class="form-col-4">
                    <label for="catatan_khusus" class="form-label">Catatan Khusus</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-sticky-note"></i></span>
                        <input type="text" class="form-control" id="catatan_khusus" name="catatan_khusus" 
                               value="<?php echo htmlspecialchars($order_data['catatan_khusus']); ?>" 
                               placeholder="Contoh: Ada bayi, Banyak bagasi, dll. (opsional)">
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col-6">
                    <label for="kode_zona_asal" class="form-label">Zona Asal <span class="text-danger">*</span></label>
                    <select class="form-select" id="kode_zona_asal" name="kode_zona_asal" required>
                        <option value="">Pilih Zona Asal</option>
                        <?php 
                        $zona_result->data_seek(0);
                        while($zona = $zona_result->fetch_assoc()): ?>
                            <option value="<?php echo $zona['kode_zona']; ?>" 
                                <?php echo ($order_data['kode_zona_asal'] == $zona['kode_zona']) ? 'selected' : ''; ?>>
                                <?php echo $zona['kode_zona'] . ' - ' . $zona['wilayah']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-col-6">
                    <label for="id_pickup_location" class="form-label">Lokasi Penjemputan <span class="text-danger">*</span></label>
                    <select class="form-select select2-lokasi" id="id_pickup_location" name="id_pickup_location" required>
                        <option value="">Pilih Lokasi Penjemputan</option>
                        <?php 
                        $lokasi_result->data_seek(0);
                        while($lokasi = $lokasi_result->fetch_assoc()): ?>
                            <option value="<?php echo $lokasi['idlocations']; ?>" 
                                data-zona="<?php echo $lokasi['kode_zona']; ?>"
                                <?php echo ($order_data['id_pickup_location'] == $lokasi['idlocations']) ? 'selected' : ''; ?>>
                                <?php echo $lokasi['nama_lokasi'] . ' (' . $lokasi['kategori'] . ')'; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col-6">
                    <label for="kode_zona_tujuan" class="form-label">Zona Tujuan <span class="text-danger">*</span></label>
                    <select class="form-select" id="kode_zona_tujuan" name="kode_zona_tujuan" required>
                        <option value="">Pilih Zona Tujuan</option>
                        <?php 
                        $zona_result->data_seek(0);
                        while($zona = $zona_result->fetch_assoc()): ?>
                            <option value="<?php echo $zona['kode_zona']; ?>" 
                                <?php echo ($order_data['kode_zona_tujuan'] == $zona['kode_zona']) ? 'selected' : ''; ?>>
                                <?php echo $zona['kode_zona'] . ' - ' . $zona['wilayah']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-col-6">
                    <label for="id_dropoff_location" class="form-label">Lokasi Pengantaran <span class="text-danger">*</span></label>
                    <select class="form-select select2-lokasi" id="id_dropoff_location" name="id_dropoff_location" required>
                        <option value="">Pilih Lokasi Pengantaran</option>
                        <?php 
                        $lokasi_result->data_seek(0);
                        while($lokasi = $lokasi_result->fetch_assoc()): ?>
                            <option value="<?php echo $lokasi['idlocations']; ?>" 
                                data-zona="<?php echo $lokasi['kode_zona']; ?>"
                                <?php echo ($order_data['id_dropoff_location'] == $lokasi['idlocations']) ? 'selected' : ''; ?>>
                                <?php echo $lokasi['nama_lokasi'] . ' (' . $lokasi['kategori'] . ')'; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col-4">
                    <label for="kode_matrix" class="form-label">Kode Matrix</label>
                    <select class="form-select" id="kode_matrix" name="kode_matrix">
                        <option value="">Pilih Kode Matrix (Opsional)</option>
                        <?php 
                        $matrix_result->data_seek(0);
                        while($matrix = $matrix_result->fetch_assoc()): ?>
                            <option value="<?php echo $matrix['kode_matrix']; ?>" 
                                data-harga-driver="<?php echo $matrix['harga_driver']; ?>"
                                data-harga-hotel="<?php echo $matrix['harga_hotel']; ?>"
                                <?php echo ($order_data['kode_matrix'] == $matrix['kode_matrix']) ? 'selected' : ''; ?>>
                                <?php echo $matrix['kode_matrix'] . ' - ' . $matrix['kode_zona_asal'] . ' to ' . $matrix['kode_zona_tujuan']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <div class="form-text">Pilih matrix untuk auto-fill harga</div>
                </div>
                
                <div class="form-col-4">
                    <label for="tanggal_pickup" class="form-label">Tanggal Pickup <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-calendar"></i></span>
                        <input type="date" class="form-control" id="tanggal_pickup" name="tanggal_pickup" 
                               value="<?php echo htmlspecialchars($order_data['tanggal_pickup']); ?>" required>
                    </div>
                </div>
                
                <div class="form-col-4">
                    <label for="waktu_pickup" class="form-label">Waktu Pickup <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-clock"></i></span>
                        <input type="time" class="form-control" id="waktu_pickup" name="waktu_pickup" 
                               value="<?php echo htmlspecialchars($order_data['waktu_pickup']); ?>" required>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col-4">
                    <label for="harga_driver" class="form-label">Harga Driver <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-car"></i></span>
                        <input type="text" class="form-control harga-input" id="harga_driver" name="harga_driver" 
                               value="<?php echo format_angka($order_data['harga_driver']); ?>" required 
                               placeholder="250.000">
                        <span class="input-group-text">Rp</span>
                    </div>
                </div>
                
                <div class="form-col-4">
                    <label for="harga_hotel" class="form-label">Harga Hotel <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text input-group-icon"><i class="fas fa-hotel"></i></span>
                        <input type="text" class="form-control harga-input" id="harga_hotel" name="harga_hotel" 
                               value="<?php echo format_angka($order_data['harga_hotel']); ?>" required 
                               placeholder="150.000">
                        <span class="input-group-text">Rp</span>
                    </div>
                </div>

                <div class="form-col-4">
                    <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                    <select class="form-select" id="metode_pembayaran" name="metode_pembayaran">
                        <option value="Tunai" <?php echo ($order_data['metode_pembayaran'] == 'Tunai') ? 'selected' : ''; ?>>Tunai</option>
                        <option value="Transfer" <?php echo ($order_data['metode_pembayaran'] == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                        <option value="Kartu Kredit" <?php echo ($order_data['metode_pembayaran'] == 'Kartu Kredit') ? 'selected' : ''; ?>>Kartu Kredit</option>
                        <option value="Debit" <?php echo ($order_data['metode_pembayaran'] == 'Debit') ? 'selected' : ''; ?>>Debit</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-col-4">
                    <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
                    <select class="form-select" id="status_pembayaran" name="status_pembayaran">
                        <option value="Pending" <?php echo ($order_data['status_pembayaran'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Lunas" <?php echo ($order_data['status_pembayaran'] == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
                        <option value="Dibatalkan" <?php echo ($order_data['status_pembayaran'] == 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>
                </div>
                
                <div class="form-col-4">
                    <label for="status_order" class="form-label">Status Order</label>
                    <select class="form-select" id="status_order" name="status_order">
                        <option value="Menunggu" <?php echo ($order_data['status_order'] == 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="Diterima" <?php echo ($order_data['status_order'] == 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                        <option value="Dalam Perjalanan" <?php echo ($order_data['status_order'] == 'Dalam Perjalanan') ? 'selected' : ''; ?>>Dalam Perjalanan</option>
                        <option value="Selesai" <?php echo ($order_data['status_order'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                        <option value="Dibatalkan" <?php echo ($order_data['status_order'] == 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>
                </div>
                
                <div class="form-col-4">
                    <label class="form-label d-block">Status Aktif</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                               <?php echo ($order_data['is_active'] == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active" id="is_active_label">
                            <?php echo ($order_data['is_active'] == 1) ? 'Aktif' : 'Non-Aktif'; ?>
                        </label>
                    </div>
                    <div class="form-text">Order akan aktif jika dicentang</div>
                </div>
            </div>
            
            <div class="alert alert-info d-flex align-items-center">
                <i class="fas fa-info-circle me-2 fs-5"></i>
                <div><strong>Informasi:</strong> UUID: <?php echo htmlspecialchars($order_data['uuid_order']); ?></div>
            </div>
            
            <div class="form-row">
                <div class="form-col-12">
                    <button type="submit" class="btn"><i class="fas fa-save me-1"></i> Perbarui Order</button>
                    <a href="list_orders.php" class="btn btn-light" style="margin-left: 10px;"><i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar</a>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle untuk status aktif
        document.getElementById('is_active').addEventListener('change', function() {
            document.getElementById('is_active_label').textContent = this.checked ? 'Aktif' : 'Non-Aktif';
        });
        
        // Inisialisasi Select2 hanya untuk lokasi
        $('.select2-lokasi').select2({
            placeholder: "Pilih lokasi",
            allowClear: true,
            width: '100%'
        });
        
        const forms = document.querySelector('.needs-validation');
        
        forms.addEventListener('submit', function(e) {
            const kodeBooking = document.getElementById('kode_booking').value.trim();
            const idhotel = document.querySelector('input[name="idhotel"]').value;
            const namaCustomer = document.getElementById('nama_customer').value.trim();
            const teleponCustomer = document.getElementById('telepon_customer').value.trim();
            const kodeZonaAsal = document.getElementById('kode_zona_asal').value;
            const pickupLocation = document.getElementById('id_pickup_location').value;
            const kodeZonaTujuan = document.getElementById('kode_zona_tujuan').value;
            const dropoffLocation = document.getElementById('id_dropoff_location').value;
            const tanggalPickup = document.getElementById('tanggal_pickup').value;
            const waktuPickup = document.getElementById('waktu_pickup').value;
            const hargaDriver = document.getElementById('harga_driver').value;
            const hargaHotel = document.getElementById('harga_hotel').value;
            
            if (kodeBooking === '' || idhotel === '' || namaCustomer === '' || 
                kodeZonaAsal === '' || pickupLocation === '' || kodeZonaTujuan === '' || 
                dropoffLocation === '' || tanggalPickup === '' || waktuPickup === '' || 
                hargaDriver === '' || hargaHotel === '') {
                e.preventDefault();
                e.stopPropagation();
                forms.classList.add('was-validated');
                return false;
            }
            
            // Validasi format telepon (jika diisi)
            if (teleponCustomer !== '') {
                const teleponRegex = /^[0-9]{10,15}$/;
                if (!teleponRegex.test(teleponCustomer.replace(/\D/g, ''))) {
                    e.preventDefault();
                    alert('Format telepon tidak valid! Harus 10-15 digit angka.');
                    return false;
                }
            }
            
            // Format harga sebelum submit (hapus titik)
            document.getElementById('harga_driver').value = hargaDriver.replace(/\./g, '');
            document.getElementById('harga_hotel').value = hargaHotel.replace(/\./g, '');
            
            return true;
        });
        
        // Filter lokasi berdasarkan zona yang dipilih
        function filterLokasi(selectZonaId, selectLokasiId) {
            const zonaSelect = document.getElementById(selectZonaId);
            const lokasiSelect = $(`#${selectLokasiId}`);
            
            // Terapkan filter saat halaman dimuat
            const selectedZona = zonaSelect.value;
            if (selectedZona) {
                lokasiSelect.find('option').each(function() {
                    const optionZona = $(this).data('zona');
                    if (optionZona && optionZona !== selectedZona) {
                        $(this).prop('disabled', true).hide();
                    } else {
                        $(this).prop('disabled', false).show();
                    }
                });
                
                // Refresh Select2
                lokasiSelect.select2({
                    placeholder: "Pilih lokasi",
                    allowClear: true,
                    width: '100%'
                });
            }
            
            $(`#${selectZonaId}`).on('change', function() {
                const selectedZona = this.value;
                
                // Enable semua opsi terlebih dahulu
                lokasiSelect.find('option').prop('disabled', false).show();
                
                if (selectedZona) {
                    // Disable opsi yang tidak sesuai dengan zona yang dipilih
                    lokasiSelect.find('option').each(function() {
                        const optionZona = $(this).data('zona');
                        if (optionZona && optionZona !== selectedZona) {
                            $(this).prop('disabled', true).hide();
                        }
                    });
                }
                
                // Reset pilihan lokasi jika tidak sesuai
                const selectedOption = lokasiSelect.find('option:selected');
                if (selectedOption.length && selectedOption.data('zona') !== selectedZona) {
                    lokasiSelect.val(null).trigger('change');
                }
                
                // Refresh Select2
                lokasiSelect.select2({
                    placeholder: "Pilih lokasi",
                    allowClear: true,
                    width: '100%'
                });
            });
        }
        
        // Terapkan filter untuk pickup dan dropoff location
        filterLokasi('kode_zona_asal', 'id_pickup_location');
        filterLokasi('kode_zona_tujuan', 'id_dropoff_location');
        
        // Auto-fill harga ketika memilih kode matrix
        $('#kode_matrix').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const hargaDriver = selectedOption.data('harga-driver');
            const hargaHotel = selectedOption.data('harga-hotel');
            
            if (hargaDriver) {
                $('#harga_driver').val(parseInt(hargaDriver).toLocaleString('id-ID'));
            }
            if (hargaHotel) {
                $('#harga_hotel').val(parseInt(hargaHotel).toLocaleString('id-ID'));
            }
        });
        
        // Format input harga
        document.querySelectorAll('.harga-input').forEach(input => {
            input.addEventListener('input', function(e) {
                // Hapus karakter selain angka
                let value = this.value.replace(/[^\d]/g, '');
                
                // Format dengan titik
                if (value) {
                    value = parseInt(value).toLocaleString('id-ID');
                }
                
                this.value = value;
            });
        });
        
        // Validasi telepon (hanya angka)
        document.getElementById('telepon_customer').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });
    });
    </script>
</body>
</html>