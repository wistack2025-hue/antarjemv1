<?php
session_start();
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

// Generate UUID
function generateUUID() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

// Fungsi untuk generate kode order otomatis
function generateKodeOrder($conn) {
    $prefix = "AJORD";
    $date_part = date('Ymd');
    
    $sql = "SELECT kode_booking FROM ajorders WHERE kode_booking LIKE '$prefix$date_part%' ORDER BY idorder DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $last_code = $result->fetch_assoc()['kode_booking'];
        $last_number = intval(substr($last_code, -3));
        $new_number = str_pad($last_number + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $new_number = '001';
    }
    
    return $prefix . $date_part . $new_number;
}

// Fungsi untuk mendapatkan data zona lengkap berdasarkan kode_zona
function getZonaDetail($conn, $kode_zona) {
    $sql = "SELECT kode_zona, kabupaten, kecamatan, desa FROM ajzonas WHERE kode_zona = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        error_log("Error preparing statement in getZonaDetail: " . $conn->error);
        return false;
    }
    
    $stmt->bind_param("s", $kode_zona);
    
    if (!$stmt->execute()) {
        error_log("Error executing statement in getZonaDetail: " . $stmt->error);
        $stmt->close();
        return false;
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }
    
    $stmt->close();
    return false;
}

// Fungsi untuk mendapatkan harga dengan prioritas + komisi
function getHargaFromZona($conn, $kode_zona_asal, $kode_zona_tujuan) {
    $zona_asal_detail = getZonaDetail($conn, $kode_zona_asal);
    $zona_tujuan_detail = getZonaDetail($conn, $kode_zona_tujuan);
    
    if (!$zona_asal_detail || !$zona_tujuan_detail) {
        error_log("Zona detail not found for asal: $kode_zona_asal or tujuan: $kode_zona_tujuan");
        return false;
    }
    
    $desa_asal = !empty($zona_asal_detail['desa']) ? $zona_asal_detail['desa'] : null;
    $kecamatan_asal = !empty($zona_asal_detail['kecamatan']) ? $zona_asal_detail['kecamatan'] : null;
    $kabupaten_asal = !empty($zona_asal_detail['kabupaten']) ? $zona_asal_detail['kabupaten'] : null;
    
    $desa_tujuan = !empty($zona_tujuan_detail['desa']) ? $zona_tujuan_detail['desa'] : null;
    $kecamatan_tujuan = !empty($zona_tujuan_detail['kecamatan']) ? $zona_tujuan_detail['kecamatan'] : null;
    $kabupaten_tujuan = !empty($zona_tujuan_detail['kabupaten']) ? $zona_tujuan_detail['kabupaten'] : null;
    
    $queries = [];
    
    if ($desa_asal && $desa_tujuan) {
        $queries[] = [
            'sql' => "SELECT harga_driver, komisi FROM ajmatrix_price 
                     WHERE desa_asal = ? AND desa_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$desa_asal, $desa_tujuan],
            'type' => 'DESA'
        ];
    }
    
    if ($kecamatan_asal && $kecamatan_tujuan) {
        $queries[] = [
            'sql' => "SELECT harga_driver, komisi FROM ajmatrix_price 
                     WHERE kecamatan_asal = ? AND kecamatan_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$kecamatan_asal, $kecamatan_tujuan],
            'type' => 'KECAMATAN'
        ];
    }
    
    if ($kabupaten_asal && $kabupaten_tujuan) {
        $queries[] = [
            'sql' => "SELECT harga_driver, komisi FROM ajmatrix_price 
                     WHERE kabupaten_asal = ? AND kabupaten_tujuan = ? 
                     AND is_active = 1 
                     ORDER BY created_at DESC LIMIT 1",
            'params' => [$kabupaten_asal, $kabupaten_tujuan],
            'type' => 'KABUPATEN'
        ];
    }
    
    $queries[] = [
        'sql' => "SELECT harga_driver, komisi FROM ajmatrix_price 
                 WHERE kode_zona_asal = ? AND kode_zona_tujuan = ? 
                 AND is_active = 1 
                 ORDER BY created_at DESC LIMIT 1",
        'params' => [$kode_zona_asal, $kode_zona_tujuan],
        'type' => 'KODE_ZONA'
    ];
    
    foreach ($queries as $query) {
        $stmt = $conn->prepare($query['sql']);
        if ($stmt) {
            $stmt->bind_param(str_repeat('s', count($query['params'])), ...$query['params']);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $data = $result->fetch_assoc();
                    $result_data = [
                        'harga_driver' => $data['harga_driver'],
                        'komisi' => $data['komisi']
                    ];
                    $stmt->close();
                    return $result_data;
                }
            }
            $stmt->close();
        }
    }
    
    return false;
}

// WhatsApp Notification Functions
function getWhatsAppCredentials($conn) {
    $sql = "SELECT apiwa FROM ajapi_wa WHERE status = 'aktif' LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['apiwa'];
    }
    
    return false;
}

function sendWhatsAppToAllDrivers($conn, $order_data) {
    $apiKey = getWhatsAppCredentials($conn);
    
    if (!$apiKey) {
        return ['success' => 0, 'error' => 1, 'message' => 'API key tidak ditemukan'];
    }
    
    // Get active drivers
    $sql = "SELECT telepon, nama FROM ajdrivers WHERE status_akun = 'Aktif'";
    $result = $conn->query($sql);
    
    if (!$result || $result->num_rows === 0) {
        return ['success' => 0, 'error' => 1, 'message' => 'Tidak ada driver aktif'];
    }
    
    $success_count = 0;
    $error_count = 0;
    
    while ($driver = $result->fetch_assoc()) {
        $telepon = preg_replace('/[^0-9]/', '', $driver['telepon']);
        $nama_driver = $driver['nama'];
        
        if (!preg_match('/^(0|62)[0-9]{8,13}$/', $telepon)) {
            $error_count++;
            continue;
        }
        
        // Format message
        $message = "📱 *ORDER BARU ANTARJEMPUT.ID*\n\n";
        $message .= "Hai $nama_driver,\n\n";
        $message .= "📋 *Detail Order:*\n";
        $message .= "• Kode: *{$order_data['kode_booking']}*\n";
        $message .= "• Nama: {$order_data['nama_customer']}\n";
        $message .= "• Tanggal: " . date('d/m/Y', strtotime($order_data['tanggal_pickup'])) . "\n";
        $message .= "• Jam: {$order_data['waktu_pickup']}\n";
        $message .= "• Penumpang: {$order_data['jumlah_penumpang']} orang\n\n";
        
        $message .= "📍 *Penjemputan:*\n";
        $message .= "{$order_data['lokasi_asal']}\n";
        $message .= "{$order_data['alamat_asal']}\n\n";
        
        $message .= "🎯 *Tujuan:*\n";
        $message .= "{$order_data['lokasi_tujuan']}\n";
        $message .= "{$order_data['alamat_tujuan']}\n\n";
        
        if (!empty($order_data['catatan_khusus'])) {
            $message .= "📝 Catatan: {$order_data['catatan_khusus']}\n\n";
        }
        
        $message .= "💰 Harga Driver: Rp " . number_format($order_data['harga_driver'], 0, ',', '.') . "\n\n";
        $message .= "🚀 Segera login untuk mengambil order!\n";
        $message .= "https://antarjemput.id/driver/dashboard";
        
        // Send WhatsApp
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://app.saungwa.com/api/create-message',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'appkey' => $apiKey,
                'authkey' => 's7HfEDAzPRIKMsuR5dHO2Gl7ijoXAERDjQlA10HjYBzBcsayGW',
                'to' => $telepon,
                'message' => $message
            ],
        ]);
        
        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        if ($http_code === 200) {
            $success_count++;
        } else {
            $error_count++;
        }
    }
    
    return [
        'success' => $success_count, 
        'error' => $error_count, 
        'message' => "Terkirim: $success_count, Gagal: $error_count"
    ];
}

// Set session data contoh
if (!isset($_SESSION['hotel_id'])) {
    $_SESSION['hotel_id'] = 1;
    $_SESSION['hotel_name'] = 'Hotel Example';
    $_SESSION['kode_hotel'] = 'HOTEL001';
}

// Generate kode booking otomatis
$kode_booking_auto = generateKodeOrder($conn);

// Ambil data hotel dari session
$hotel_id = $_SESSION['hotel_id'];
$hotel_name = $_SESSION['hotel_name'];
$kode_hotel = $_SESSION['kode_hotel'];

// Ambil data zona untuk dropdown
$zona_sql = "SELECT kode_zona, kabupaten, kecamatan, desa FROM ajzonas ORDER BY kode_zona ASC";
$zona_result = $conn->query($zona_sql);

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_booking = strtoupper(clean_input($_POST['kode_booking']));
    $idhotel = clean_input($_POST['idhotel']);
    $kode_hotel = clean_input($_POST['kode_hotel']);
    $nama_customer = clean_input($_POST['nama_customer']);
    $telepon_customer = clean_input($_POST['telepon_customer']);
    $jumlah_penumpang = clean_input($_POST['jumlah_penumpang']);
    $catatan_khusus = clean_input($_POST['catatan_khusus']);
    $kode_zona_asal = clean_input($_POST['kode_zona_asal']);
    $lokasi_asal = clean_input($_POST['lokasi_asal']);
    $kode_zona_tujuan = clean_input($_POST['kode_zona_tujuan']);
    $lokasi_tujuan = clean_input($_POST['lokasi_tujuan']);
    $alamat_asal = clean_input($_POST['alamat_asal']);
    $alamat_tujuan = clean_input($_POST['alamat_tujuan']);
    $tanggal_pickup = clean_input($_POST['tanggal_pickup']);
    $waktu_pickup = clean_input($_POST['waktu_pickup']);
    
    // Ambil harga driver dan komisi dari matrix berdasarkan zona
    $harga_data = getHargaFromZona($conn, $kode_zona_asal, $kode_zona_tujuan);

    if ($harga_data === false) {
        // Harga tidak ditemukan di matrix price
        $harga_driver_ori = 0;
        $komisi_percent = 10; // default 10% jika tidak ditemukan
        $harga_auto_available = false; // Flag bahwa harga otomatis tidak tersedia
    } else {
        $harga_driver_ori = $harga_data['harga_driver'];
        $komisi_percent = $harga_data['komisi'];
        $harga_auto_available = true; // Flag bahwa harga otomatis tersedia
    }

    // Hitung harga driver untuk driver (100% - komisi%)
    $harga_driver = $harga_driver_ori * ((100 - $komisi_percent) / 100);

    // HARGA HOTEL OTOMATIS +20% DARI HARGA DRIVER - HANYA JIKA HARGA DITEMUKAN
    if ($harga_auto_available && $harga_driver_ori > 0) {
        $harga_hotel_auto = $harga_driver_ori * 1.2; // Tambah 20%
    } else {
        $harga_hotel_auto = 0; // Harga otomatis tidak tersedia
    }

    // Jika ada input manual, gunakan yang manual, jika tidak gunakan yang otomatis (jika tersedia)
    if (isset($_POST['harga_hotel']) && !empty($_POST['harga_hotel'])) {
        $harga_hotel = unformat_angka(clean_input($_POST['harga_hotel']));
    } else {
        $harga_hotel = $harga_hotel_auto;
    }
    
    $platform_fee = $harga_hotel * 0.1;
    $platform_driver = $harga_driver_ori - $harga_driver;
    
    $metode_pembayaran = clean_input($_POST['metode_pembayaran']);
    $status_pembayaran = clean_input($_POST['status_pembayaran']);
    $status_order = "Menunggu";
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $uuid_order = generateUUID();
    
    // Validasi
    $errors = [];
    
    if (empty($kode_booking)) $errors[] = "Kode booking harus diisi!";
    if (empty($idhotel)) $errors[] = "Hotel harus diisi!";
    if (empty($nama_customer)) $errors[] = "Nama customer harus diisi!";
    if (empty($kode_zona_asal)) $errors[] = "Zona asal harus dipilih!";
    if (empty($lokasi_asal)) $errors[] = "Lokasi penjemputan harus diisi!";
    if (empty($kode_zona_tujuan)) $errors[] = "Zona tujuan harus dipilih!";
    if (empty($lokasi_tujuan)) $errors[] = "Lokasi pengantaran harus diisi!";
    if (empty($alamat_asal)) $errors[] = "Alamat penjemputan harus diisi!";
    if (empty($alamat_tujuan)) $errors[] = "Alamat pengantaran harus diisi!";
    if (empty($tanggal_pickup)) $errors[] = "Tanggal pickup harus diisi!";
    if (empty($waktu_pickup)) $errors[] = "Waktu pickup harus diisi!";
    
    if (!empty($telepon_customer) && !preg_match('/^(0|62)[0-9]{8,13}$/', $telepon_customer)) {
        $errors[] = "Format telepon customer tidak valid!";
    }
    
    // Validasi HARGA HOTEL 
    if (empty($harga_hotel) || !is_numeric($harga_hotel) || $harga_hotel <= 0) {
        $errors[] = "Harga Hotel harus diisi dan berupa angka positif!";
    }

    // Validasi khusus jika harga otomatis tidak tersedia
    if (!$harga_auto_available && (empty($_POST['harga_hotel']) || $_POST['harga_hotel'] === '')) {
        $errors[] = "Harga tidak ditemukan untuk rute ini. Silakan isi Harga Hotel secara manual!";
    }

    // Validasi harga hotel minimal harus sama dengan harga otomatis (+20%) - HANYA JIKA HARGA OTOMATIS TERSEDIA
    if ($harga_auto_available && $harga_hotel_auto > 0 && $harga_hotel < $harga_hotel_auto) {
        $errors[] = "Harga hotel tidak boleh kurang dari Rp " . format_angka($harga_hotel_auto) . "";
    }
    
    if (empty($errors)) {
        $check_sql = "SELECT idorder FROM ajorders WHERE kode_booking = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $kode_booking);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $errors[] = "Kode booking sudah digunakan!";
        } else {
            $sql = "INSERT INTO ajorders (uuid_order, kode_booking, idhotel, kode_hotel, nama_hotel, nama_customer, 
                    telepon_customer, jumlah_penumpang, catatan_khusus, kode_zona_asal, lokasi_asal, 
                    kode_zona_tujuan, lokasi_tujuan, alamat_asal, alamat_tujuan, tanggal_pickup, waktu_pickup, 
                    harga_driver, harga_driver_ori, harga_hotel, platform_fee, platform_driver, metode_pembayaran, status_pembayaran, status_order, is_active) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if ($stmt === false) {
                $errors[] = "Error preparing statement: " . $conn->error;
            } else {
                $stmt->bind_param("ssissssissssssssdddddssssi", 
                    $uuid_order, $kode_booking, $idhotel, $kode_hotel, $hotel_name,
                    $nama_customer, $telepon_customer, $jumlah_penumpang, $catatan_khusus,
                    $kode_zona_asal, $lokasi_asal, $kode_zona_tujuan, $lokasi_tujuan,
                    $alamat_asal, $alamat_tujuan, $tanggal_pickup, $waktu_pickup, 
                    $harga_driver, $harga_driver_ori, $harga_hotel, $platform_fee, $platform_driver,
                    $metode_pembayaran, $status_pembayaran, $status_order, $is_active
                );
                
                if ($stmt->execute()) {
                    // Prepare data for WhatsApp
                    $order_data = [
                        'kode_booking' => $kode_booking,
                        'nama_customer' => $nama_customer,
                        'tanggal_pickup' => $tanggal_pickup,
                        'waktu_pickup' => $waktu_pickup,
                        'nama_hotel' => $hotel_name,
                        'lokasi_asal' => $lokasi_asal,
                        'alamat_asal' => $alamat_asal,
                        'kode_zona_asal' => $kode_zona_asal,
                        'lokasi_tujuan' => $lokasi_tujuan,
                        'alamat_tujuan' => $alamat_tujuan,
                        'kode_zona_tujuan' => $kode_zona_tujuan,
                        'jumlah_penumpang' => $jumlah_penumpang,
                        'catatan_khusus' => $catatan_khusus,
                        'harga_driver' => $harga_driver
                    ];
                    
                    // Send WhatsApp notifications
                    $wa_result = sendWhatsAppToAllDrivers($conn, $order_data);
                    
                    if ($wa_result['success'] > 0) {
                        $success = "Order berhasil ditambahkan! 📱 Notifikasi terkirim ke " . $wa_result['success'] . " driver";
                    } else {
                        $success = "Order berhasil ditambahkan!";
                    }
                    
                    header("Refresh: 2; url=home");
                    
                    // Reset form values
                    $kode_booking = $nama_customer = $telepon_customer = $catatan_khusus = '';
                    $lokasi_asal = $lokasi_tujuan = $alamat_asal = $alamat_tujuan = '';
                    $kode_zona_asal = $kode_zona_tujuan = '';
                    $jumlah_penumpang = 1;
                    $metode_pembayaran = 'Tunai';
                    $status_pembayaran = 'Pending';
                    $status_order = 'Menunggu';
                    $is_active = 1;
                    $harga_hotel = '';
                    
                    $kode_booking_auto = generateKodeOrder($conn);
                } else {
                    $errors[] = "Error: " . $stmt->error;
                }
                
                $stmt->close();
            }
        }
        $check_stmt->close();
    }
    
    if (!empty($errors)) {
        $error = implode("<br>", $errors);
    }
}
?>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
   
    <div class="container-fluid py-4">
        <div class="form-container">
            <div class="form-title">
                <i class="fas fa-calendar-check me-2"></i> Form Pemesanan Transportasi
            </div>
            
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
            
            <form method="POST" class="needs-validation" novalidate>
                <div class="form-row">
                    <div class="form-col-4">
                        <label for="kode_booking" class="form-label">Kode Booking <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text input-group-icon"><i class="fas fa-ticket-alt"></i></span>
                            <input type="text" class="form-control" id="kode_booking" name="kode_booking" 
                                   value="<?php echo isset($kode_booking) ? $kode_booking : $kode_booking_auto; ?>" required 
                                   placeholder="Kode booking" style="text-transform:uppercase" readonly>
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
                                   value="<?php echo isset($nama_customer) ? $nama_customer : ''; ?>" required 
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
                                   value="<?php echo isset($telepon_customer) ? $telepon_customer : ''; ?>" 
                                   placeholder="081234567890 atau 6281234567890">
                        </div>
                    </div>
                    
                    <div class="form-col-4">
                        <label for="jumlah_penumpang" class="form-label">Jumlah Penumpang</label>
                        <div class="input-group">
                            <span class="input-group-text input-group-icon"><i class="fas fa-users"></i></span>
                            <input type="number" class="form-control" id="jumlah_penumpang" name="jumlah_penumpang" 
                                   value="<?php echo isset($jumlah_penumpang) ? $jumlah_penumpang : 1; ?>" min="1" 
                                   placeholder="Jumlah penumpang">
                        </div>
                    </div>
                    
                    <div class="form-col-4">
                        <label for="catatan_khusus" class="form-label">Catatan Khusus</label>
                        <div class="input-group">
                            <span class="input-group-text input-group-icon"><i class="fas fa-sticky-note"></i></span>
                            <input type="text" class="form-control" id="catatan_khusus" name="catatan_khusus" 
                                   value="<?php echo isset($catatan_khusus) ? $catatan_khusus : ''; ?>" 
                                   placeholder="Contoh: Ada bayi, Banyak bagasi, dll.">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-map-marker-alt me-2"></i> Lokasi Penjemputan
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="kode_zona_asal" class="form-label">Zona Asal <span class="text-danger">*</span></label>
                                    <select class="form-select select2-zona" id="kode_zona_asal" name="kode_zona_asal" required style="width: 100%">
                                        <option value="">Pilih Zona Asal</option>
                                        <?php 
                                        if ($zona_result && $zona_result->num_rows > 0) {
                                            $zona_result->data_seek(0);
                                            while($zona = $zona_result->fetch_assoc()): 
                                                $zona_text = htmlspecialchars($zona['kode_zona']) . ' - ' . htmlspecialchars($zona['kabupaten']) . ' - ' . htmlspecialchars($zona['kecamatan']);
                                                if (!empty($zona['desa'])) {
                                                    $zona_text .= ' - ' . htmlspecialchars($zona['desa']);
                                                }
                                        ?>
                                            <option value="<?php echo $zona['kode_zona']; ?>" 
                                                <?php echo (isset($kode_zona_asal) && $kode_zona_asal == $zona['kode_zona']) ? 'selected' : ''; ?>>
                                                <?php echo $zona_text; ?>
                                            </option>
                                        <?php endwhile; ?>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="lokasi_asal" class="form-label">Lokasi Penjemputan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-icon"><i class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control" id="lokasi_asal" name="lokasi_asal" 
                                               value="<?php echo isset($lokasi_asal) ? $lokasi_asal : ''; ?>" required 
                                               placeholder="Contoh: Bandara Ngurah Rai, Hotel Grand Bali, dll.">
                                    </div>
                                </div>
                                
                                <div class="mb-0">
                                    <label for="alamat_asal" class="form-label">Alamat Detail Penjemputan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-icon"><i class="fas fa-map-pin"></i></span>
                                        <textarea class="form-control" id="alamat_asal" name="alamat_asal" rows="2" required 
                                                  placeholder="Alamat lengkap penjemputan"><?php echo isset($alamat_asal) ? $alamat_asal : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-col-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-flag-checkered me-2"></i> Lokasi Tujuan
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="kode_zona_tujuan" class="form-label">Zona Tujuan <span class="text-danger">*</span></label>
                                    <select class="form-select select2-zona" id="kode_zona_tujuan" name="kode_zona_tujuan" required style="width: 100%">
                                        <option value="">Pilih Zona Tujuan</option>
                                        <?php 
                                        if ($zona_result && $zona_result->num_rows > 0) {
                                            $zona_result->data_seek(0);
                                            while($zona = $zona_result->fetch_assoc()): 
                                                $zona_text = htmlspecialchars($zona['kode_zona']) . ' - ' . htmlspecialchars($zona['kabupaten']) . ' - ' . htmlspecialchars($zona['kecamatan']);
                                                if (!empty($zona['desa'])) {
                                                    $zona_text .= ' - ' . htmlspecialchars($zona['desa']);
                                                }
                                        ?>
                                            <option value="<?php echo $zona['kode_zona']; ?>" 
                                                <?php echo (isset($kode_zona_tujuan) && $kode_zona_tujuan == $zona['kode_zona']) ? 'selected' : ''; ?>>
                                                <?php echo $zona_text; ?>
                                            </option>
                                        <?php endwhile; ?>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="lokasi_tujuan" class="form-label">Lokasi Pengantaran <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-icon"><i class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control" id="lokasi_tujuan" name="lokasi_tujuan" 
                                               value="<?php echo isset($lokasi_tujuan) ? $lokasi_tujuan : ''; ?>" required 
                                               placeholder="Contoh: Bandara Ngurah Rai, Hotel Grand Bali, dll.">
                                    </div>
                                </div>
                                
                                <div class="mb-0">
                                    <label for="alamat_tujuan" class="form-label">Alamat Detail Pengantaran <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-icon"><i class="fas fa-map-pin"></i></span>
                                        <textarea class="form-control" id="alamat_tujuan" name="alamat_tujuan" rows="2" required 
                                                  placeholder="Alamat lengkap pengantaran"><?php echo isset($alamat_tujuan) ? $alamat_tujuan : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col-4">
                        <label for="tanggal_pickup" class="form-label">Tanggal Pickup <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text input-group-icon"><i class="fas fa-calendar"></i></span>
                            <input type="date" class="form-control" id="tanggal_pickup" name="tanggal_pickup" 
                                   value="<?php echo isset($tanggal_pickup) ? $tanggal_pickup : date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-col-4">
                        <label for="waktu_pickup" class="form-label">Waktu Pickup <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text input-group-icon"><i class="fas fa-clock"></i></span>
                            <input type="time" class="form-control" id="waktu_pickup" name="waktu_pickup" 
                                   value="<?php echo isset($waktu_pickup) ? $waktu_pickup : '08:00'; ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-col-4">
                        <label for="harga_hotel_display" class="form-label">Harga Hotel <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text input-group-icon"><i class="fas fa-money-bill-wave"></i></span>
                            <input type="text" class="form-control" id="harga_hotel_display" 
                                   value="<?php echo isset($harga_hotel) && $harga_hotel != '' ? format_angka($harga_hotel) : ''; ?>" 
                                   placeholder="Harga akan otomatis terisi" required>
                            <span class="input-group-text">Rp</span>
                            <button type="button" class="btn btn-outline-secondary" id="refresh-harga" title="Refresh Harga Hotel">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                        <input type="hidden" id="harga_hotel" name="harga_hotel" value="<?php echo isset($harga_hotel) ? $harga_hotel : ''; ?>">
                        <div class="form-text">Harga hotel otomatis: Harga driver + 20%</div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col-4">
                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="metode_pembayaran" name="metode_pembayaran">
                            <option value="Tunai" <?php echo (isset($metode_pembayaran) && $metode_pembayaran == 'Tunai') ? 'selected' : 'selected'; ?>>Tunai</option>
                            <option value="Transfer" <?php echo (isset($metode_pembayaran) && $metode_pembayaran == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                        </select>
                    </div>
                    
                    <div class="form-col-4">
                        <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
                        <select class="form-select" id="status_pembayaran" name="status_pembayaran">
                            <option value="Pending" <?php echo (isset($status_pembayaran) && $status_pembayaran == 'Pending') ? 'selected' : 'selected'; ?>>Pending</option>
                            <option value="Lunas" <?php echo (isset($status_pembayaran) && $status_pembayaran == 'Lunas') ? 'selected' : ''; ?>>Lunas</option>
                        </select>
                    </div>
                    
                    <div class="form-col-4">
                        <label class="form-label d-block">Status Aktif</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   <?php echo (!isset($is_active) || $is_active == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active" id="is_active_label">
                                <?php echo (!isset($is_active) || $is_active == 1) ? 'Aktif' : 'Non-Aktif'; ?>
                            </label>
                        </div>
                        <div class="form-text">Order akan aktif jika dicentang</div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col-12">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Order</button>
                        <button type="reset" class="btn btn-secondary"><i class="fas fa-times me-1"></i> Reset</button>
                        <a href="home" class="btn btn-light"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="loading-overlay" id="loadingOverlay" style="display: none;">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="loading-text" id="loadingText">Menyimpan data order...</div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
$(document).ready(function() {
    console.log('Document ready...');
    
    // Inisialisasi Select2 untuk zona
    $('.select2-zona').select2({
        placeholder: "Pilih zona...",
        allowClear: true,
        width: '100%'
    });
    
    // Toggle untuk status aktif
    $('#is_active').on('change', function() {
        $('#is_active_label').text(this.checked ? 'Aktif' : 'Non-Aktif');
    });
    
    // RESET HARGA SETIAP KALI ZONA ASAL BERUBAH
    $('#kode_zona_asal').on('change', function() {
        console.log('🔴 ZONA ASAL BERUBAH:', $(this).val());
        console.log('🔄 RESET HARGA KARENA ZONA ASAL BERUBAH');
        resetHargaHotel();
        console.log('✅ Setelah reset - harga_hotel:', $('#harga_hotel').val(), 'harga_hotel_display:', $('#harga_hotel_display').val());
    });
    
    // RESET HARGA SETIAP KALI ZONA TUJUAN BERUBAH
    $('#kode_zona_tujuan').on('change', function() {
        console.log('🔴 ZONA TUJUAN BERUBAH:', $(this).val());
        console.log('🔄 RESET HARGA KARENA ZONA TUJUAN BERUBAH');
        resetHargaHotel();
        console.log('✅ Setelah reset - harga_hotel:', $('#harga_hotel').val(), 'harga_hotel_display:', $('#harga_hotel_display').val());
        
        const kodeZonaAsal = $('#kode_zona_asal').val();
        const kodeZonaTujuan = $('#kode_zona_tujuan').val();
        
        // Clear timeout sebelumnya
        clearTimeout(window.hargaTimeout);
        
        // Cari harga otomatis hanya jika kedua zona sudah dipilih
        if (kodeZonaAsal && kodeZonaTujuan) {
            console.log('🚀 Mencari harga untuk:', kodeZonaAsal, '->', kodeZonaTujuan);
            window.hargaTimeout = setTimeout(() => {
                getHargaOtomatis(kodeZonaAsal, kodeZonaTujuan);
            }, 500);
        }
    });
    
    // Tombol refresh harga
    $('#refresh-harga').on('click', function() {
        const kodeZonaAsal = $('#kode_zona_asal').val();
        const kodeZonaTujuan = $('#kode_zona_tujuan').val();
        
        if (!kodeZonaAsal || !kodeZonaTujuan) {
            showTempAlert('Pilih zona asal dan tujuan terlebih dahulu!', 'warning');
            return;
        }
        
        getHargaOtomatis(kodeZonaAsal, kodeZonaTujuan);
    });
    
    // Format input harga hotel
    let isFormatting = false;
    
    $('#harga_hotel_display').on('input', function(e) {
        if (isFormatting) return;
        
        let value = e.target.value.replace(/[^\d]/g, '');
        
        if (value === '') {
            resetHargaHotel();
        } else {
            value = parseInt(value);
            if (!isNaN(value) && value > 0) {
                $('#harga_hotel').val(value);
                
                // Format dengan titik
                isFormatting = true;
                e.target.value = formatRupiah(value);
                isFormatting = false;
            }
        }
    });
    
    // Saat focus, select semua text untuk memudahkan edit
    $('#harga_hotel_display').on('focus', function() {
        this.select();
    });
    
    // DEBUG: Monitor perubahan di field harga
    $('#harga_hotel, #harga_hotel_display').on('change input', function() {
        console.log('📝 FIELD BERUBAH:', $(this).attr('id'), '=', $(this).val());
    });
});

// Fungsi format rupiah yang aman
function formatRupiah(angka) {
    if (!angka || angka === '' || isNaN(angka)) return '';
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Fungsi reset harga hotel - PASTI KOSONG
function resetHargaHotel() {
    console.log('🧹 RESET HARGA: Mengosongkan field harga');
    $('#harga_hotel_display').val('');
    $('#harga_hotel').val('');
    
    // Force clear dengan timeout untuk memastikan
    setTimeout(() => {
        $('#harga_hotel_display').val('');
        $('#harga_hotel').val('');
        console.log('🧹 FORCE RESET - harga_hotel:', $('#harga_hotel').val(), 'harga_hotel_display:', $('#harga_hotel_display').val());
    }, 100);
}

// Fungsi untuk mendapatkan harga hotel otomatis berdasarkan zona
function getHargaOtomatis(kodeZonaAsal, kodeZonaTujuan) {
    console.log('🔍 Mencari harga untuk:', kodeZonaAsal, '->', kodeZonaTujuan);
    
    if (!kodeZonaAsal || !kodeZonaTujuan) {
        console.log('❌ Zona tidak lengkap');
        return;
    }
    
    showLoading();
    $('#loadingText').text('Mengambil harga hotel...');
    
    const timestamp = new Date().getTime();
    
    console.log('📡 Fetching data dari server...');
    fetch(`get_harga_zona.php?zona_asal=${kodeZonaAsal}&zona_tujuan=${kodeZonaTujuan}&t=${timestamp}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            hideLoading();
            console.log('📨 Response dari server:', data);
            
            if (data.success && data.harga > 0) {
                const hargaDriver = parseInt(data.harga);
                const hargaHotel = Math.round(hargaDriver * 1.2);
                
                console.log('💰 Harga ditemukan:', hargaHotel);
                console.log('🔄 Sebelum set - harga_hotel:', $('#harga_hotel').val(), 'harga_hotel_display:', $('#harga_hotel_display').val());
                
                // Set nilai baru
                $('#harga_hotel').val(hargaHotel);
                $('#harga_hotel_display').val(formatRupiah(hargaHotel));
                
                console.log('✅ Setelah set - harga_hotel:', $('#harga_hotel').val(), 'harga_hotel_display:', $('#harga_hotel_display').val());
                
                showTempAlert(`Harga hotel otomatis: Rp ${formatRupiah(hargaHotel)}`, 'success');
            } else {
                console.log('❌ Harga TIDAK ditemukan');
                console.log('🔍 Status field - harga_hotel:', $('#harga_hotel').val(), 'harga_hotel_display:', $('#harga_hotel_display').val());
                showTempAlert('Harga tidak ditemukan untuk rute ini. Silakan isi Harga Hotel secara manual!', 'warning');
                $('#harga_hotel_display').focus();
            }
        })
        .catch(error => {
            hideLoading();
            console.error('❌ Error fetching harga:', error);
            showTempAlert('Gagal mengambil harga hotel. Silakan isi secara manual.', 'danger');
            $('#harga_hotel_display').focus();
        });
}

// Fungsi untuk menampilkan alert sementara
function showTempAlert(message, type = 'info') {
    // Hapus alert sebelumnya jika ada
    $('.alert-dismissible').remove();
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show mt-3`;
    alertDiv.innerHTML = `
        <i class="fas fa-info-circle me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const formContainer = document.querySelector('.form-container');
    formContainer.insertBefore(alertDiv, formContainer.firstChild);
    
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Fungsi untuk menampilkan loading overlay
function showLoading() {
    document.getElementById('loadingOverlay').style.display = 'flex';
}

// Fungsi untuk menyembunyikan loading overlay
function hideLoading() {
    document.getElementById('loadingOverlay').style.display = 'none';
}

// Validasi form submit
$('form').on('submit', function(e) {
    const hargaHotel = $('#harga_hotel').val();
    
    // Validasi harga hotel wajib diisi
    if (!hargaHotel || hargaHotel === '' || parseInt(hargaHotel) <= 0) {
        e.preventDefault();
        showTempAlert('Harga hotel harus diisi!', 'danger');
        $('#harga_hotel_display').focus();
        return false;
    }
    
    showLoading();
    $('#loadingText').text('Menyimpan data order...');
    return true;
});

// Reset form handling
$('button[type="reset"]').on('click', function() {
    console.log('🔄 RESET FORM');
    resetHargaHotel();
});

// Auto refresh harga ketika form dibuka
$(window).on('load', function() {
    console.log('🚀 Window loaded');
    const kodeZonaAsal = $('#kode_zona_asal').val();
    const kodeZonaTujuan = $('#kode_zona_tujuan').val();
    
    console.log('📊 Initial state - zona_asal:', kodeZonaAsal, 'zona_tujuan:', kodeZonaTujuan);
    console.log('📊 Initial state - harga_hotel:', $('#harga_hotel').val(), 'harga_hotel_display:', $('#harga_hotel_display').val());
    
    if (kodeZonaAsal && kodeZonaTujuan) {
        setTimeout(() => {
            getHargaOtomatis(kodeZonaAsal, kodeZonaTujuan);
        }, 1000);
    }
});
    </script>
