<?php
session_start();

// Pastikan session kode_hotel ada
if (!isset($_SESSION['kode_hotel']) || empty($_SESSION['kode_hotel'])) {
    echo "<div class='alert error'>Session kode hotel tidak ditemukan. Silakan login kembali.</div>";
    exit;
}
$kode_hotel = $_SESSION['kode_hotel'];

// Koneksi ke database
require_once 'config.php';

// Variabel untuk pesan notifikasi
$message = '';
$message_type = '';

// Proses form jika ada data yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_credentials'])) {
    $username = trim($_POST['username']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Validasi input
    if (empty($username)) {
        $message = 'Username tidak boleh kosong';
        $message_type = 'error';
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        $message = 'Password dan konfirmasi password tidak cocok';
        $message_type = 'error';
    } elseif (!empty($new_password) && strlen($new_password) < 6) {
        $message = 'Password minimal 6 karakter';
        $message_type = 'error';
    } else {
        // Siapkan query dengan prepared statement
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE ajhotels SET username = ?, password = ? WHERE kode_hotel = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "sss", $username, $hashed_password, $kode_hotel);
            $success_message = 'Username dan password berhasil diperbarui!';
        } else {
            $query = "UPDATE ajhotels SET username = ? WHERE kode_hotel = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ss", $username, $kode_hotel);
            $success_message = 'Username berhasil diperbarui!';
        }
        
        if (mysqli_stmt_execute($stmt)) {
            $message = $success_message;
            $message_type = 'success';
            
            // Perbarui session jika username berubah
            $_SESSION['hotel_username'] = $username;
            
            // Refresh data hotel setelah update berhasil
            $query_hotel = "SELECT * FROM ajhotels WHERE kode_hotel = ? LIMIT 1";
            $stmt_hotel = mysqli_prepare($conn, $query_hotel);
            mysqli_stmt_bind_param($stmt_hotel, "s", $kode_hotel);
            mysqli_stmt_execute($stmt_hotel);
            $result_hotel = mysqli_stmt_get_result($stmt_hotel);
            if ($result_hotel && mysqli_num_rows($result_hotel) > 0) {
                $data_hotel = mysqli_fetch_assoc($result_hotel);
            }
            mysqli_stmt_close($stmt_hotel);
        } else {
            $message = 'Gagal memperbarui data: ' . mysqli_error($conn);
            $message_type = 'error';
        }
        mysqli_stmt_close($stmt);
    }
}

// Query untuk mengambil data hotel
$query_hotel = "SELECT * FROM ajhotels WHERE kode_hotel = ? LIMIT 1";
$stmt_hotel = mysqli_prepare($conn, $query_hotel);
mysqli_stmt_bind_param($stmt_hotel, "s", $kode_hotel);
mysqli_stmt_execute($stmt_hotel);
$result_hotel = mysqli_stmt_get_result($stmt_hotel);

if ($result_hotel && mysqli_num_rows($result_hotel) > 0) {
    $data_hotel = mysqli_fetch_assoc($result_hotel);
} else {
    echo "<div class='alert error'>Data hotel dengan kode $kode_hotel tidak ditemukan</div>";
    mysqli_stmt_close($stmt_hotel);
    mysqli_close($conn);
    exit;
}
mysqli_stmt_close($stmt_hotel);
?>

<div class="container">
    <!-- Kolom Edit Username & Password Hotel -->
    <div class="col-lg-6">
        <div class="form-container">
            <div class="form-title">
                <i class="fas fa-user-lock me-2"></i> Edit Username & Password
            </div>

            <?php
            // Tampilkan pesan notifikasi jika ada
            if (!empty($message)) {
                $bg_color = $message_type == 'success' ? '#d4edda' : '#f8d7da';
                $text_color = $message_type == 'success' ? '#155724' : '#721c24';
                $border_color = $message_type == 'success' ? '#c3e6cb' : '#f5c6cb';
                $icon = $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
                
                echo "
                <div style='
                    padding: 15px; 
                    margin: 15px; 
                    background-color: $bg_color; 
                    color: $text_color; 
                    border: 1px solid $border_color; 
                    border-radius: 5px; 
                    display: flex; 
                    align-items: center;
                '>
                    <i class='fas $icon me-2' style='font-size: 20px;'></i>
                    <div>$message</div>
                    <button type='button' onclick='this.parentElement.style.display=\"none\"' style='
                        margin-left: auto; 
                        background: none; 
                        border: none; 
                        color: $text_color; 
                        cursor: pointer;
                        font-size: 16px;
                    '>
                        <i class='fas fa-times'></i>
                    </button>
                </div>";
            }
            ?>
            
            <!-- Info Hotel -->
            <div style="display: flex; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
                <div style="font-size: 24px; color: var(--primary); margin-right: 15px;">
                    <i class="fas fa-code"></i>
                </div>
                <div>
                    <div style="font-weight: 500; color: var(--dark);">Kode Hotel</div>
                    <div style="margin-top: 5px; color: var(--dark);">
                        <?php echo htmlspecialchars($data_hotel['kode_hotel']); ?>
                    </div>
                </div>
            </div>
            
            <div style="display: flex; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
                <div style="font-size: 24px; color: var(--primary); margin-right: 15px;">
                    <i class="fas fa-hotel"></i>
                </div>
                <div>
                    <div style="font-weight: 500; color: var(--dark);">Nama Hotel</div>
                    <div style="margin-top: 5px; color: var(--dark);">
                        <?php echo htmlspecialchars($data_hotel['nama_hotel']); ?>
                    </div>
                </div>
            </div>
            
            <?php if ($result_hotel && mysqli_num_rows($result_hotel) > 0): ?>
            <form method="post">
                <input type="hidden" name="kode_hotel" value="<?php echo htmlspecialchars($data_hotel['kode_hotel']); ?>">
                <input type="hidden" name="update_credentials" value="1">
                
                <!-- Username -->
                <div style="padding: 15px; border-bottom: 1px solid #eee;">
                    <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                        <i class="fas fa-user me-2"></i> Username
                    </div>
                    <input type="text" name="username" 
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"
                        value="<?php echo isset($data_hotel['username']) ? htmlspecialchars($data_hotel['username']) : ''; ?>" 
                        placeholder="Masukkan username baru" required>
                </div>
                
                <!-- Password Baru -->
                <div style="padding: 15px; border-bottom: 1px solid #eee;">
                    <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                        <i class="fas fa-key me-2"></i> Password Baru
                    </div>
                    <input type="password" name="new_password" 
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"
                        placeholder="Masukkan password baru (biarkan kosong jika tidak ingin mengubah)"
                        minlength="6">
                    <div style="font-size: 12px; color: #6c757d; margin-top: 5px;">Minimal 6 karakter</div>
                </div>
                
                <!-- Konfirmasi Password -->
                <div style="padding: 15px; border-bottom: 1px solid #eee;">
                    <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                        <i class="fas fa-key me-2"></i> Konfirmasi Password
                    </div>
                    <input type="password" name="confirm_password" 
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"
                        placeholder="Konfirmasi password baru"
                        minlength="6">
                </div>
                
                <!-- Tombol Action -->
                <div style="padding: 15px; text-align: center;">
                    <button type="submit" style="background-color: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-right: 10px;">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                    <button type="reset" style="background-color: var(--danger); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                        <i class="fas fa-undo me-2"></i>Reset
                    </button>
                </div>
            </form>
            <?php else: ?>
                <div class='alert error'>Data hotel dengan kode <?php echo $kode_hotel; ?> tidak ditemukan</div>
            <?php endif; ?>
            
            <?php
            // Tutup koneksi database
            mysqli_close($conn);
            ?>
        </div>
    </div>
</div>

<script>
    // Script untuk menghilangkan notifikasi setelah 5 detik (jika sukses)
    <?php if ($message_type == 'success'): ?>
    setTimeout(function() {
        const alerts = document.querySelectorAll('[style*="background-color: #d4edda"]');
        alerts.forEach(alert => {
            alert.style.display = 'none';
        });
    }, 5000);
    <?php endif; ?>
</script>