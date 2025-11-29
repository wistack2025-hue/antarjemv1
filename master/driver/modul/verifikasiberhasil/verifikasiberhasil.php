<style>
.info-title {
    font-size: 18px;
    color: #2d3748;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
}

.info-title i {
    color: #4a6cf7;
    font-size: 20px;
}

.orders-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.info-list {
    list-style-type: none;
    padding: 0;
}

.info-list li {
    padding: 8px 0;
    border-bottom: 1px solid #eaeaea;
    display: flex;
    align-items: center; /* Align items vertically */
    gap: 10px; /* Space between label and value */
}

.info-label {
    font-weight: 600;
    color: #6c757d;
    width: 150px; /* Fixed width for labels to ensure alignment */
}

.info-value {
    color: #495057;
    flex: 1; /* Allow value to take remaining space */
}

@media (max-width: 768px) {
    .content {
        padding: 15px;
    }
    
    .orders-container {
        padding: 15px;
    }
    
    .info-list li {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }
    
    .info-label {
        width: 100%;
    }
}
</style>

<div class="orders-container">
    <div class="success-container" style="margin-bottom: 20px; text-align: center;">
        <div class="success-icon" style="color: var(--success); font-size: 80px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1 class="success-title" style="font-size: 28px; color: #1a202c; margin-bottom: 15px; font-weight: 800;">
            Verifikasi Berhasil Dikirim!
        </h1>
        
        <p class="success-message" style="font-size: 16px; color: var(--gray); line-height: 1.6; margin-bottom: 30px;">
            Terima kasih telah mengajukan verifikasi. Data Anda telah berhasil dikirim dan sedang dalam proses review.
        </p>
        
        <div class="info-box" style="background-color: #f8f9fa; border-radius: 12px; padding: 20px; margin: 25px 0; text-align: left;">
            <h2 class="info-title">
                <i class="fas fa-info-circle"></i> Informasi Pengajuan
            </h2>
            
            <ul class="info-list">
                <li>
                    <span class="info-label">Kode Driver:</span>
                    <span class="info-value"><?php echo $driver_kode ?></span>
                </li>
                <li>
                    <span class="info-label">Nama:</span>
                    <span class="info-value"><?= $driver_nama ?></span>
                </li>
                <li>
                    <span class="info-label">Tanggal Pengajuan:</span>
                    <span class="info-value"><?php echo date('d/m/Y H:i'); ?></span>
                </li>
            </ul>
        </div>
        
        <div class="next-steps" style="background-color: #e8f5e9; border-left: 4px solid var(--success); padding: 15px; margin: 25px 0; text-align: left;">
            <h3 class="next-steps-title" style="font-size: 18px; color: #2e7d32; margin-bottom: 10px;">
                Proses Selanjutnya
            </h3>
            <ul class="next-steps-list" style="padding-left: 20px; color: #558b2f;">
                <li style="margin-bottom: 8px;">Tim verifikasi akan memeriksa data Anda dalam 1-2 hari kerja</li>
                <li style="margin-bottom: 8px;">Anda akan mendapatkan notifikasi via WhatsApp setelah verifikasi selesai</li>
                <li>Status verifikasi dapat dicek di dashboard driver</li>
            </ul>
        </div>
        
        <div class="note" style="background-color: #fff8e1; border-radius: 8px; padding: 15px; margin-top: 25px; text-align: left; border-left: 4px solid var(--warning);">
            <div class="note-title" style="font-weight: 600; color: #7d6608; margin-bottom: 8px; display: flex; align-items: center;">
                <i class="fas fa-lightbulb" style="margin-right: 8px;"></i> Catatan Penting
            </div>
            <div class="note-content" style="color: #8d6e10; font-size: 14px; line-height: 1.5;">
                Pastikan informasi kontak Anda selalu aktif untuk menerima notifikasi. Jika dalam 3 hari kerja belum ada kabar, silakan hubungi customer service.
            </div>
        </div>
    </div>
</div>