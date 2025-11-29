<?php
// verifikasiproses.php
session_start();
require_once 'config.php'; // Pastikan file config sudah ada

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login');
    exit();
}

// Fungsi untuk mengupload file
function uploadFile($file, $allowedTypes, $maxSize, $uploadPath) {
    $fileName = uniqid() . '_' . basename($file['name']);
    $targetFilePath = $uploadPath . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $fileSize = $file['size'];
    
    // Validasi tipe file
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Jenis file tidak diizinkan.'];
    }
    
    // Validasi ukuran file
    if ($fileSize > $maxSize) {
        return ['success' => false, 'message' => 'Ukuran file terlalu besar.'];
    }
    
    // Coba upload file
    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return ['success' => true, 'fileName' => $fileName];
    } else {
        return ['success' => false, 'message' => 'Terjadi kesalahan saat mengupload file.'];
    }
}

// Ambil data dari form
$uuid_verifikasi = $_POST['uuid_verifikasi'] ?? '';
$kode_driver = $_POST['kode_driver'] ?? '';
$nama = $_POST['nama'] ?? '';

// Validasi data wajib
if (empty($uuid_verifikasi) || empty($kode_driver) || empty($nama)) {
    $_SESSION['error'] = 'Data wajib tidak lengkap.';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

// Konfigurasi upload
$uploadDir = 'uploads/verifikasi/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$allowedTypes = ['jpg', 'jpeg', 'png'];
$maxSize = 5 * 1024 * 1024; // 5MB

// Proses upload KTP
$foto_ktp = '';
if (!empty($_FILES['foto_ktp']['name'])) {
    $uploadKtp = uploadFile($_FILES['foto_ktp'], $allowedTypes, $maxSize, $uploadDir);
    if (!$uploadKtp['success']) {
        $_SESSION['error'] = 'KTP: ' . $uploadKtp['message'];
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    $foto_ktp = $uploadKtp['fileName'];
}

// Proses upload buku tabungan
$foto_tabungan = '';
if (!empty($_FILES['foto_tabungan']['name'])) {
    $uploadTabungan = uploadFile($_FILES['foto_tabungan'], $allowedTypes, $maxSize, $uploadDir);
    if (!$uploadTabungan['success']) {
        // Hapus file KTP yang sudah terupload jika ada error
        if (!empty($foto_ktp) && file_exists($uploadDir . $foto_ktp)) {
            unlink($uploadDir . $foto_ktp);
        }
        $_SESSION['error'] = 'Buku Tabungan: ' . $uploadTabungan['message'];
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    $foto_tabungan = $uploadTabungan['fileName'];
}

// Proses upload kendaraan
$foto_kendaraan = '';
if (!empty($_FILES['foto_kendaraan']['name'])) {
    $uploadKendaraan = uploadFile($_FILES['foto_kendaraan'], $allowedTypes, $maxSize, $uploadDir);
    if (!$uploadKendaraan['success']) {
        // Hapus file yang sudah terupload jika ada error
        if (!empty($foto_ktp) && file_exists($uploadDir . $foto_ktp)) {
            unlink($uploadDir . $foto_ktp);
        }
        if (!empty($foto_tabungan) && file_exists($uploadDir . $foto_tabungan)) {
            unlink($uploadDir . $foto_tabungan);
        }
        $_SESSION['error'] = 'Kendaraan: ' . $uploadKendaraan['message'];
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    $foto_kendaraan = $uploadKendaraan['fileName'];
}

// Proses upload foto wajah
$foto_wajah = '';
if (!empty($_FILES['foto_wajah']['name'])) {
    $uploadWajah = uploadFile($_FILES['foto_wajah'], $allowedTypes, $maxSize, $uploadDir);
    if (!$uploadWajah['success']) {
        // Hapus file yang sudah terupload jika ada error
        if (!empty($foto_ktp) && file_exists($uploadDir . $foto_ktp)) {
            unlink($uploadDir . $foto_ktp);
        }
        if (!empty($foto_tabungan) && file_exists($uploadDir . $foto_tabungan)) {
            unlink($uploadDir . $foto_tabungan);
        }
        if (!empty($foto_kendaraan) && file_exists($uploadDir . $foto_kendaraan)) {
            unlink($uploadDir . $foto_kendaraan);
        }
        $_SESSION['error'] = 'Foto Wajah: ' . $uploadWajah['message'];
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    }
    $foto_wajah = $uploadWajah['fileName'];
}

// Simpan data ke database
try {
    // Periksa apakah tabel sudah memiliki kolom foto_wajah
    $checkColumn = $conn->query("SHOW COLUMNS FROM ajverifikasi LIKE 'foto_wajah'");
    if ($checkColumn->num_rows == 0) {
        // Tambahkan kolom foto_wajah jika belum ada
        $alterTable = $conn->query("ALTER TABLE ajverifikasi ADD foto_wajah VARCHAR(255) AFTER foto_kendaraan");
        if (!$alterTable) {
            throw new Exception("Gagal menambahkan kolom foto_wajah: " . $conn->error);
        }
    }
    
    // Jika foto_wajah tidak diupload, set nilai default
    if (empty($foto_wajah)) {
        $foto_wajah = ''; // atau bisa diisi dengan nilai default jika diperlukan
    }
    
    $stmt = $conn->prepare("INSERT INTO ajverifikasi (uuid_verifikasi, kode_driver, nama, foto_ktp, foto_tabungan, foto_kendaraan, foto_wajah, status_verifikasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $status_verifikasi = 1; // Status default: menunggu verifikasi
    $stmt->bind_param("sssssssi", $uuid_verifikasi, $kode_driver, $nama, $foto_ktp, $foto_tabungan, $foto_kendaraan, $foto_wajah, $status_verifikasi);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Data verifikasi berhasil dikirim. Tunggu 1-2 hari kerja untuk proses verifikasi.';
        header('Location: verifikasiberhasil'); // Redirect ke halaman sukses
        exit();
    } else {
        throw new Exception("Gagal menyimpan data ke database: " . $stmt->error);
    }
} catch (Exception $e) {
    // Hapus file yang sudah terupload jika ada error database
    if (!empty($foto_ktp) && file_exists($uploadDir . $foto_ktp)) {
        unlink($uploadDir . $foto_ktp);
    }
    if (!empty($foto_tabungan) && file_exists($uploadDir . $foto_tabungan)) {
        unlink($uploadDir . $foto_tabungan);
    }
    if (!empty($foto_kendaraan) && file_exists($uploadDir . $foto_kendaraan)) {
        unlink($uploadDir . $foto_kendaraan);
    }
    if (!empty($foto_wajah) && file_exists($uploadDir . $foto_wajah)) {
        unlink($uploadDir . $foto_wajah);
    }
    
    $_SESSION['error'] = 'Terjadi kesalahan sistem: ' . $e->getMessage();
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

$stmt->close();
$conn->close();
?>