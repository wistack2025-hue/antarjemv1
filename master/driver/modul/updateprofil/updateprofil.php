<?php


// Tangani upload file
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto_profil'])) {
    $target_dir = "uploads/profil/";
    
    // Buat direktori jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Generate nama file unik
    $file_extension = pathinfo($_FILES["foto_profil"]["name"], PATHINFO_EXTENSION);
    $new_filename = uniqid('profile_') . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Validasi file
    $upload_ok = 1;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Cek apakah file adalah gambar
    $check = getimagesize($_FILES["foto_profil"]["tmp_name"]);
    if ($check === false) {
        echo "File bukan gambar.";
        $upload_ok = 0;
    }
    
    // Cek ukuran file (maksimal 2MB)
    if ($_FILES["foto_profil"]["size"] > 2000000) {
        echo "Ukuran file terlalu besar. Maksimal 2MB.";
        $upload_ok = 0;
    }
    
    // Hanya izinkan format tertentu
    if ($image_file_type != "jpg" && $image_file_type != "png" && $image_file_type != "jpeg") {
        echo "Hanya file JPG, JPEG, dan PNG yang diizinkan.";
        $upload_ok = 0;
    }
    
    // Jika semua validasi berhasil, upload file
    if ($upload_ok == 1) {
        if (move_uploaded_file($_FILES["foto_profil"]["tmp_name"], $target_file)) {
            // Cek apakah profil sudah ada
            $stmt = $conn->prepare("SELECT * FROM ajprofil WHERE kode_driver = ?");
            $stmt->bind_param("s", $driver_kode);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Update profil yang sudah ada
                $stmt = $conn->prepare("UPDATE ajprofil SET img = ? WHERE kode_driver = ?");
                $stmt->bind_param("ss", $new_filename, $driver_kode);
            } else {
                // Insert profil baru
                $uuid_profil = uniqid('profil_');
                $stmt = $conn->prepare("INSERT INTO ajprofil (uuid_profil, kode_driver, img) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $uuid_profil, $driver_kode, $new_filename);
            }
            
            if ($stmt->execute()) {
                // Redirect ke halaman sukses
                header("Location: profil?status=success");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
            
            $stmt->close();
        } else {
            echo "Maaf, terjadi error saat mengupload file.";
        }
    }
}

$conn->close();
?>