<?php
// Di bagian proses upload gambar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['hotel_image'])) {
    include 'config.php';
    
    $kode_hotel = $_POST['kode_hotel'];
    $old_image = $_POST['old_image'];
    
    // Hapus gambar lama jika ada
    if (!empty($old_image)) {
        $old_image_path = 'uploads/' . $old_image;
        if (file_exists($old_image_path)) {
            unlink($old_image_path); // Hapus file dari server
        }
    }
    
    // Proses upload gambar baru
    $upload_dir = 'uploads/';
    $file_name = $_FILES['hotel_image']['name'];
    $file_tmp = $_FILES['hotel_image']['tmp_name'];
    
    // Generate nama file unik
    $new_file_name = $kode_hotel . '_' . time() . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
    $destination = $upload_dir . $new_file_name;
    
    if (move_uploaded_file($file_tmp, $destination)) {
        // Update database dengan nama file gambar baru
        $query = "UPDATE ajhotels SET img = '$new_file_name' WHERE kode_hotel = '$kode_hotel'";
        mysqli_query($conn, $query);
    }
    
    // Redirect kembali ke halaman sebelumnya
    header("Location: ".$_SERVER['HTTP_REFERER']);
    exit();
}
?>