   <div class="container">

    <div class="row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
        <!-- Kolom Customer Service -->
        <div class="col-lg-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 15px; margin-bottom: 30px;">
            <div class="form-container">
                <div class="form-title" style="background-color: var(--primary); color: white; padding: 15px; margin: -25px -25px 20px -25px; border-radius: 10px 10px 0 0;">
                    <i class="fas fa-headset me-2"></i> Data Customer Service
                </div>
                <?php
                include 'config.php';
                
                $query_cs = "SELECT * FROM ajcs WHERE idcs = 1";
                $result_cs = mysqli_query($conn, $query_cs);
                
                if ($result_cs && mysqli_num_rows($result_cs) > 0) {
                    $data_cs = mysqli_fetch_assoc($result_cs);
                ?>
                <div style="display: flex; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
                    <div style="font-size: 24px; color: var(--primary); margin-right: 15px;">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <div style="font-weight: 500; color: var(--dark);">Nomor WhatsApp</div>
                        <div style="margin-top: 5px;">
                            <a href="https://wa.me/<?php echo $data_cs['telepon']; ?>" target="_blank" style="color: var(--primary); text-decoration: none;">
                                <?php echo $data_cs['telepon']; ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
                } else {
                    echo "<div style='padding: 15px; text-align: center; color: var(--danger);'>Data customer service tidak ditemukan</div>";
                }
                ?>
            </div>
        </div>

        <!-- Kolom Rekening Perusahaan -->
        <div class="col-lg-6" style="flex: 0 0 50%; max-width: 50%; padding: 0 15px; margin-bottom: 30px;">
            <div class="form-container">
<div class="form-title" style="background-color: var(--primary); color: white; padding: 15px; margin: -25px -25px 20px -25px; border-radius: 10px 10px 0 0;">
                    <i class="fas fa-money-bill-wave me-2"></i> Data Rekening Perusahaan
                </div>
                <?php
                $query_rekening = "SELECT * FROM ajrekening WHERE idrekening = 1";
                $result_rekening = mysqli_query($conn, $query_rekening);
                
                if ($result_rekening && mysqli_num_rows($result_rekening) > 0) {
                    $data_rekening = mysqli_fetch_assoc($result_rekening);
                ?>
                <div style="display: flex; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
                    <div style="font-size: 24px; color: var(--primary); margin-right: 15px;">
                        <i class="fas fa-university"></i>
                    </div>
                    <div>
                        <div style="font-weight: 500; color: var(--dark);">Nama Bank</div>
                        <div style="margin-top: 5px; color: var(--dark);"><?php echo $data_rekening['bank_rekening']; ?></div>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
                    <div style="font-size: 24px; color: var(--primary); margin-right: 15px;">
                        <i class="fas fa-signature"></i>
                    </div>
                    <div>
                        <div style="font-weight: 500; color: var(--dark);">Nama Pemilik Rekening</div>
                        <div style="margin-top: 5px; color: var(--dark);"><?php echo $data_rekening['nama_rekening']; ?></div>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; padding: 15px;">
                    <div style="font-size: 24px; color: var(--primary); margin-right: 15px;">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div>
                        <div style="font-weight: 500; color: var(--dark);">Nomor Rekening</div>
                        <div style="margin-top: 5px; color: var(--dark);"><?php echo $data_rekening['nomor_rekening']; ?></div>
                    </div>
                </div>
                <?php
                } else {
                    echo "<div style='padding: 15px; text-align: center; color: var(--danger);'>Data rekening tidak ditemukan</div>";
                }
                
                mysqli_close($conn);
                ?>
            </div>
        </div>
    </div>

       </div>                      <script>
        // Script untuk animasi floating icons
        document.addEventListener('DOMContentLoaded', function() {
            const floatingIcons = document.querySelectorAll('.floating-icon');
            
            floatingIcons.forEach((icon, index) => {
                // Set delay berbeda untuk setiap icon
                icon.style.animationDelay = `${index * 2}s`;
            });
        });
    </script>