<?php
// Koneksi ke database
include 'koneksi.php';

// Variabel untuk pesan notifikasi
$message = '';
$message_type = '';

// Proses form jika ada data yang dikirim (hanya untuk membuat data baru)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_rekening'])) {
    $kode_hotel = mysqli_real_escape_string($conn, $_POST['kode_hotel']);
    $nama_rekening = mysqli_real_escape_string($conn, trim($_POST['nama_rekening']));
    $nomor_rekening = trim($_POST['nomor_rekening']);
    $bank_rekening = trim($_POST['bank_rekening']);
    
    // Validasi input
    if (empty($nama_rekening)) {
        $message = 'Nama rekening tidak boleh kosong';
        $message_type = 'error';
    } elseif (empty($nomor_rekening)) {
        $message = 'Nomor rekening tidak boleh kosong';
        $message_type = 'error';
    } elseif (empty($bank_rekening)) {
        $message = 'Bank rekening tidak boleh kosong';
        $message_type = 'error';
    } else {
        // Generate UUID
        $uuid_rekeninghotel = uniqid('rek_', true);
        
        // Insert data rekening hotel baru
        $query = "INSERT INTO ajrekeninghotel (uuid_rekeninghotel, kode_hotel, nama_rekening, nomor_rekening, bank_rekening) 
                  VALUES ('$uuid_rekeninghotel', '$kode_hotel', '$nama_rekening', '$nomor_rekening', '$bank_rekening')";
        
        if (mysqli_query($conn, $query)) {
            $message = 'Data rekening berhasil dibuat!';
            $message_type = 'success';
            
            // Refresh data rekening setelah insert berhasil
            $query_rekening = "SELECT * FROM ajrekeninghotel WHERE kode_hotel = '$kode_hotel' LIMIT 1";
            $result_rekening = mysqli_query($conn, $query_rekening);
            if ($result_rekening && mysqli_num_rows($result_rekening) > 0) {
                $data_rekening = mysqli_fetch_assoc($result_rekening);
                $has_data = true;
            }
        } else {
            $message = 'Gagal membuat data rekening: ' . mysqli_error($conn);
            $message_type = 'error';
        }
    }
}

// Mendapatkan kode_hotel dari parameter URL atau sumber lainnya
// Query dengan filter berdasarkan kode_hotel
$query_rekening = "SELECT * FROM ajrekeninghotel WHERE kode_hotel = '$kode_hotel' LIMIT 1";
$result_rekening = mysqli_query($conn, $query_rekening);
$has_data = false;

if ($result_rekening && mysqli_num_rows($result_rekening) > 0) {
    $data_rekening = mysqli_fetch_assoc($result_rekening);
    $has_data = true;
}
?>
<div class="container">
<!-- Kolom Data Rekening Hotel -->
<div class="col-lg-6">
    <div class="form-container">
        <div class="form-title" style="background-color: var(--primary); color: white; padding: 15px; margin: -25px -25px 20px -25px; border-radius: 10px 10px 0 0;">
            <i class="fas fa-building me-2"></i> Data Rekening Hotel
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
        
        <div style="display: flex; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
            <div style="font-size: 24px; color: var(--primary); margin-right: 15px;">
                <i class="fas fa-code"></i>
            </div>
            <div>
                <div style="font-weight: 500; color: var(--dark);">Kode Hotel</div>
                <div style="margin-top: 5px; color: var(--dark);">
                    <?php echo $kode_hotel; ?>
                </div>
            </div>
        </div>
        
        <?php if ($has_data): ?>
        <!-- Tampilkan data rekening jika sudah ada -->
        <div style="padding: 15px; border-bottom: 1px solid #eee;">
            <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                <i class="fas fa-user me-2"></i> Nama Rekening
            </div>
            <div style="padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
                <?php echo htmlspecialchars($data_rekening['nama_rekening']); ?>
            </div>
        </div>
        
        <div style="padding: 15px; border-bottom: 1px solid #eee;">
            <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                <i class="fas fa-credit-card me-2"></i> Nomor Rekening
            </div>
            <div style="padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
                <?php echo htmlspecialchars($data_rekening['nomor_rekening']); ?>
            </div>
        </div>
        
        <div style="padding: 15px; border-bottom: 1px solid #eee;">
            <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                <i class="fas fa-university me-2"></i> Bank Rekening
            </div>
            <div style="padding: 10px; background-color: #f8f9fa; border-radius: 5px;">
                <?php echo htmlspecialchars($data_rekening['bank_rekening']); ?>
            </div>
        </div>
        
        <div style="padding: 15px; text-align: center; background-color: #fff3cd; border-radius: 5px; margin: 15px;">
            <i class="fas fa-info-circle me-2" style="color: #856404;"></i>
            <span style="color: #856404;">Jika ingin mengubah data rekening, silahkan hubungi admin.</span>
        </div>
        
        <?php else: ?>
        <!-- Tampilkan form jika belum ada data -->
        <form method="post">
            <input type="hidden" name="kode_hotel" value="<?php echo $kode_hotel; ?>">
            <input type="hidden" name="create_rekening" value="1">
            
            <div style="padding: 15px; border-bottom: 1px solid #eee;">
                <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                    <i class="fas fa-user me-2"></i> Nama Rekening
                </div>
                <input type="text" name="nama_rekening" 
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"
                    placeholder="Masukkan nama rekening" required>
            </div>
            
            <div style="padding: 15px; border-bottom: 1px solid #eee;">
                <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                    <i class="fas fa-credit-card me-2"></i> Nomor Rekening
                </div>
                <input type="text" name="nomor_rekening" 
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"
                    placeholder="Masukkan nomor rekening" required>
            </div>
            
            <div style="padding: 15px; border-bottom: 1px solid #eee;">
                <div style="font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                    <i class="fas fa-university me-2"></i> Bank Rekening
                </div>
                <input type="text" name="bank_rekening" 
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"
                    placeholder="Masukkan nama bank" required>
            </div>
            
            <div style="padding: 15px; text-align: center;">
                <button type="submit" style="background-color: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-right: 10px;">
                    <i class="fas fa-save me-2"></i>Buat Data Rekening
                </button>
                <button type="reset" style="background-color: var(--danger); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                    <i class="fas fa-undo me-2"></i>Reset
                </button>
            </div>
        </form>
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