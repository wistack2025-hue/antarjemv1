<?php
session_start();
$driver_kode = $_SESSION['driver_kode'];
$driver_nama = $_SESSION['driver_nama'];
?>
<div class="orders-container">
<div >
    <h3 class="form-title"><i class="fas fa-clipboard-list"></i> Form Verifikasi</h3>
    
    <form id="additionalDataForm" action="verifikasiproses" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="uuid_verifikasi" value="<?php echo uniqid('verif_'); ?>">
        <input type="hidden" name="kode_driver" value="<?php echo htmlspecialchars($driver_kode); ?>">
        <input type="hidden" name="nama" value="<?php echo htmlspecialchars($driver_nama); ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="driverName">
                    <i class="fas fa-user"></i> Nama Driver <span class="form-required">*</span>
                </label>
                <input type="text" class="form-control" id="driverName" name="nama" value="<?php echo htmlspecialchars($driver_nama); ?>" readonly>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="driverCode">
                    <i class="fas fa-id-card"></i> Kode Driver <span class="form-required">*</span>
                </label>
                <input type="text" class="form-control" id="driverCode" value="<?php echo htmlspecialchars($driver_kode); ?>" readonly>
            </div>
        </div>
              <!-- Field Foto Wajah yang Ditambahkan -->
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-user-circle"></i> Upload Foto Wajah <span class="form-required">*</span>
            </label>
            <div class="form-file-upload">
                <input type="file" class="form-file-input" id="facePhoto" name="foto_wajah" accept="image/*" required>
                <label for="facePhoto" class="form-file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Klik atau tarik foto wajah ke sini</span>
                </label>
                <div class="file-preview-container" id="facePreviewContainer">
                    <div class="file-preview">
                        <img id="facePreview" src="" alt="Preview Wajah">
                        <div class="file-info">
                            <span id="faceFileName" class="file-name"></span>
                            <span id="faceFileSize" class="file-size"></span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="removeFile('facePhoto')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p class="form-file-hint">Maksimal ukuran file: 5MB (Format: JPG, PNG). Pastikan wajah terlihat jelas.</p>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-id-card"></i> Upload Foto KTP <span class="form-required">*</span>
            </label>
            <div class="form-file-upload">
                <input type="file" class="form-file-input" id="ktpPhoto" name="foto_ktp" accept="image/*" required>
                <label for="ktpPhoto" class="form-file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Klik atau tarik file KTP ke sini</span>
                </label>
                <div class="file-preview-container" id="ktpPreviewContainer">
                    <div class="file-preview">
                        <img id="ktpPreview" src="" alt="Preview KTP">
                        <div class="file-info">
                            <span id="ktpFileName" class="file-name"></span>
                            <span id="ktpFileSize" class="file-size"></span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="removeFile('ktpPhoto')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p class="form-file-hint">Maksimal ukuran file: 5MB (Format: JPG, PNG)</p>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-piggy-bank"></i> Upload Foto Buku Tabungan <span class="form-required">*</span>
            </label>
            <div class="form-file-upload">
                <input type="file" class="form-file-input" id="tabunganPhoto" name="foto_tabungan" accept="image/*" required>
                <label for="tabunganPhoto" class="form-file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Klik atau tarik foto buku tabungan ke sini</span>
                </label>
                <div class="file-preview-container" id="tabunganPreviewContainer">
                    <div class="file-preview">
                        <img id="tabunganPreview" src="" alt="Preview Tabungan">
                        <div class="file-info">
                            <span id="tabunganFileName" class="file-name"></span>
                            <span id="tabunganFileSize" class="file-size"></span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="removeFile('tabunganPhoto')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p class="form-file-hint">Maksimal ukuran file: 5MB (Format: JPG, PNG)</p>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-car"></i> Upload Foto Kendaraan <span class="form-required">*</span>
            </label>
            <div class="form-file-upload">
                <input type="file" class="form-file-input" id="vehiclePhoto" name="foto_kendaraan" accept="image/*" required>
                <label for="vehiclePhoto" class="form-file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Klik atau tarik foto kendaraan ke sini</span>
                </label>
                <div class="file-preview-container" id="vehiclePreviewContainer">
                    <div class="file-preview">
                        <img id="vehiclePreview" src="" alt="Preview Kendaraan">
                        <div class="file-info">
                            <span id="vehicleFileName" class="file-name"></span>
                            <span id="vehicleFileSize" class="file-size"></span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="removeFile('vehiclePhoto')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p class="form-file-hint">Maksimal ukuran file: 5MB (Format: JPG, PNG)</p>
            </div>
        </div>
        
  
        
        <div class="form-note">
            <i class="fas fa-info-circle"></i>
            Pastikan semua foto terlihat jelas dan tidak blur. Verifikasi membutuhkan waktu 1-2 hari kerja.
        </div>

        <button type="submit" class="form-btn-submit">
            <i class="fas fa-paper-plane"></i> Kirim Verifikasi
        </button>
    </form>
</div>
</div>
<style>
/* Parent container to ensure consistent width across all sections */
.content {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    box-sizing: border-box;
}

/* Orders Container (gray border) */
.orders-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
}

.orders-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Form Section (gray border) */
.form-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
}

.form-section:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Form Row (for side-by-side inputs in verification form) */
.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

.form-row .form-group {
    flex: 1;
    min-width: 250px; /* Ensure inputs don't get too narrow */
}

/* Form Title */
.form-title {
    color: #2d3748;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-title i {
    color: #e53e3e; /* Red icon */
}

/* Section Title (for rekening/penarikan sections) */
.section-title {
    color: #2d3748;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    color: #e53e3e; /* Red icon */
}

/* Rekening Card (gray border) */
.rekening-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
}

.rekening-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Account Item */
.account-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.account-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.account-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #fff5f5; /* Light red background */
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
}

.account-icon i {
    color: #e53e3e; /* Red icon */
    font-size: 20px;
}

.account-detail {
    flex: 1;
}

.account-label {
    font-size: 14px;
    font-weight: 500;
    color: #4a5568;
    margin-bottom: 5px;
}

.account-value {
    font-size: 16px;
    font-weight: 600;
    color: #2d3748;
}

/* Form Group */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.form-label i {
    color: #e53e3e; /* Red icon */
}

.form-required {
    color: #e53e3e; /* Red for required asterisk */
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    color: #2d3748;
    background-color: #fff;
    transition: border-color 0.2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #e53e3e; /* Red border on focus */
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1); /* Light red shadow */
}

.form-control[readonly] {
    background-color: #f7fafc;
    cursor: not-allowed;
}

.form-control::placeholder {
    color: #a0aec0;
}

/* Form File Upload */
.form-file-upload {
    position: relative;
}

.form-file-input {
    position: absolute;
    left: -9999px;
}

.form-file-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 25px;
    border: 2px dashed #e53e3e; /* Red dashed border */
    border-radius: 8px;
    background-color: #fff8f8; /* Light red background */
    color: #e53e3e; /* Red text */
    cursor: pointer;
    transition: all 0.3s;
}

.form-file-label:hover {
    background-color: #ffe6e6;
    border-color: #c0392b; /* Darker red on hover */
}

.form-file-hint {
    margin-top: 8px;
    font-size: 12px;
    color: #a0aec0;
}

.file-preview-container {
    display: none;
    margin-top: 12px;
}

.file-preview {
    position: relative;
    display: inline-block;
    margin-right: 10px;
    margin-bottom: 10px;
    background: #f9f9f9;
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.file-preview img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.file-info {
    margin-top: 8px;
    text-align: center;
}

.file-name {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: #2d3748;
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.file-size {
    display: block;
    font-size: 11px;
    color: #a0aec0;
    margin-top: 3px;
}

.remove-file-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #e53e3e; /* Red background */
    color: white;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    transition: all 0.2s;
}

.remove-file-btn:hover {
    background: #c0392b; /* Darker red on hover */
    transform: scale(1.1);
}

/* Submit Button */
.btn-submit, .form-btn-submit {
    background-color: #e53e3e; /* Red background */
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.btn-submit:hover, .form-btn-submit:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btn-submit:active, .form-btn-submit:active {
    transform: translateY(0);
}

/* Alert Styling */
.alert {
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.alert-success {
    background-color: #f0fff4;
    color: #38a169;
    border-color: #9ae6b4;
}

.alert-error {
    background-color: #fff5f5;
    color: #e53e3e;
    border-color: #fc8181;
}

.alert-warning {
    background-color: #fffaf0;
    color: #d69e2e;
    border-color: #faf089;
}

.alert i {
    font-size: 16px;
}

/* Support Box */
.support-box {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px 15px;
    margin: 15px 0;
    border: 1px solid #e2e8f0; /* Gray border */
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #444;
}

.support-box i {
    color: #e53e3e; /* Red icon */
}

/* Withdrawal Table */
.withdrawal-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.withdrawal-table th,
.withdrawal-table td {
    padding: 12px 15px;
    text-align: left;
    font-size: 14px;
    border-bottom: 1px solid #e2e8f0;
}

.withdrawal-table th {
    background-color: #fff5f5; /* Light red background */
    color: #2d3748;
    font-weight: 600;
}

.withdrawal-table td {
    color: #2d3748;
}

.withdrawal-table .status-menunggu {
    background-color: #fffaf0;
    color: #d69e2e;
    border: 1px solid #faf089;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.withdrawal-table .status-selesai {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Profile Preview Image (red border) */
.profile-preview img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e53e3e; /* Red border */
}

/* Default Profile */
.default-profile {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background-color: #f8f9fa;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #e2e8f0; /* Gray border */
}

.default-profile i {
    font-size: 70px;
    color: #a0aec0;
}

/* Earnings Card (gray border) */
.earnings-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.earnings-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

.earnings-card h4 {
    font-size: 18px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 10px;
}

.earnings-card p {
    font-size: 24px;
    font-weight: 700;
    color: #38a169;
}

/* Order Card (gray border) */
.order-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
    position: relative;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

/* Form Note (gray border) */
.form-note {
    background-color: #fff8f8;
    border-radius: 4px;
    padding: 12px 15px;
    margin: 20px 0;
    font-size: 13px;
    color: #444;
    border: 1px solid #e2e8f0; /* Gray border */
}

.form-note i {
    color: #e53e3e; /* Red icon */
    margin-right: 8px;
}

/* Special Notes (gray border) */
.special-notes {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px;
    margin: 15px 0;
    border: 1px solid #e2e8f0; /* Gray border */
}

.notes-label {
    font-weight: 600;
    color: #4a5568;
    font-size: 14px;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.notes-label:before {
    content: "•";
    color: #e53e3e; /* Red bullet */
    font-size: 18px;
}

.notes-value {
    color: #2d3748;
    font-size: 14px;
    line-height: 1.5;
    padding-left: 12px;
}

/* Pickup Date/Time (red theme) */
.pickup-date, .pickup-time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #4a5568;
    font-size: 14px;
    background-color: #f7fafc;
    padding: 8px 12px;
    border-radius: 6px;
}

.pickup-date i, .pickup-time i {
    color: #e53e3e; /* Red icon */
}

/* Info Label (red theme) */
.info-label {
    width: 140px;
    color: #4a5568;
    font-size: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}

.info-label i {
    width: 16px;
    color: #e53e3e; /* Red icon */
}

.info-value {
    flex: 1;
    color: #2d3748;
    font-size: 14px;
    word-break: break-word;
}

/* Order Header */
.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f0f0f0;
}

.order-id {
    font-weight: 700;
    color: #2d3748;
    font-size: 16px;
    letter-spacing: 0.5px;
}

/* Order Price */
.order-price {
    font-weight: 700;
    color: #2d3748;
    font-size: 16px;
    margin: 15px 0;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 0;
    border-top: 1px dashed #e2e8f0;
    border-bottom: 1px dashed #e2e8f0;
}

.order-price i {
    color: #38a169;
}

/* Status and Action */
.status-and-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
}

.order-status {
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.order-status i {
    font-size: 14px;
}

.status-pending {
    background-color: #fffaf0;
    color: #d69e2e;
    border: 1px solid #faf089;
}

.status-confirmed {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

.status-in-progress {
    background-color: #ebf8ff;
    color: #3182ce;
    border: 1px solid #90cdf4;
}

.status-completed {
    background-color: #e6fffa;
    color: #319795;
    border: 1px solid #81e6d9;
}

.status-cancelled {
    background-color: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fc8181;
}

.status-unknown {
    background-color: #f7fafc;
    color: #a0aec0;
    border: 1px solid #cbd5e0;
}

/* Accept Button (red theme) */
.accept-button {
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #e53e3e; /* Red background */
    color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.accept-button:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

/* Welcome Section */
.orders-container.welcome-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.welcome-title {
    font-size: 24px;
    font-weight: 700;
    color: #2d3748;
    text-align: left;
}

.welcome-subtitle {
    font-size: 16px;
    color: #4a5568;
    font-weight: 500;
    text-align: left;
}

.welcome-subtitle.status-aktif {
    color: #38a169;
}

/* Orders List */
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-info-compact {
    margin-bottom: 15px;
}

.info-row {
    display: flex;
    margin-bottom: 12px;
    align-items: flex-start;
}

.order-location {
    padding: 30px 0;
    text-align: center;
}

.location-value {
    color: #a0aec0;
    font-size: 16px;
    font-style: italic;
}

.empty-state-icon {
    font-size: 48px;
    color: #e2e8f0;
    margin-bottom: 10px;
}

.badge-primary, .badge-success {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-primary {
    background-color: #ebf4ff;
    color: #3182ce;
    border: 1px solid #c3dafe;
}

.badge-success {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

/* Media Queries */
@media (max-width: 768px) {
    .content {
        padding: 15px;
    }

    .orders-container, .rekening-card, .form-section, .earnings-card, .order-card {
        padding: 15px;
        margin-bottom: 16px;
    }

    .section-title, .form-title {
        font-size: 20px;
    }

    .form-row {
        flex-direction: column;
        gap: 15px;
    }

    .form-control {
        font-size: 13px;
        padding: 8px 10px;
    }

    .btn-submit, .form-btn-submit {
        font-size: 14px;
        padding: 10px 18px;
    }

    .withdrawal-table th,
    .withdrawal-table td {
        padding: 10px;
        font-size: 13px;
    }

    .profile-preview img {
        width: 120px;
        height: 120px;
    }

    .default-profile {
        width: 120px;
        height: 120px;
    }

    .default-profile i {
        font-size: 60px;
    }

    .form-file-label {
        padding: 20px;
    }

    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .pickup-datetime {
        flex-direction: column;
        gap: 8px;
    }

    .info-row {
        flex-direction: column;
        gap: 4px;
    }

    .info-label {
        width: 100%;
    }

    .status-and-action {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }

    .order-status {
        align-self: flex-start;
        text-align: center;
    }

    .accept-button {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .orders-container, .rekening-card, .form-section, .earnings-card {
        padding: 12px;
        margin-bottom: 12px;
    }

    .section-title, .form-title {
        font-size: 18px;
    }

    .account-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .account-icon {
        margin-right: 0;
        margin-bottom: 8px;
    }

    .withdrawal-table {
        display: block;
        overflow-x: auto;
    }

    .withdrawal-table th,
    .withdrawal-table td {
        font-size: 12px;
        padding: 8px;
    }

    .welcome-title {
        font-size: 18px;
    }

    .welcome-subtitle {
        font-size: 13px;
    }
}
</style>

<script>
// Fungsi untuk memformat ukuran file
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

document.addEventListener('DOMContentLoaded', function() {
    // Setup file input change events for all file inputs
    setupFilePreview('ktpPhoto', 'ktpPreview', 'ktpFileName', 'ktpFileSize', 'ktpPreviewContainer');
    setupFilePreview('tabunganPhoto', 'tabunganPreview', 'tabunganFileName', 'tabunganFileSize', 'tabunganPreviewContainer');
    setupFilePreview('vehiclePhoto', 'vehiclePreview', 'vehicleFileName', 'vehicleFileSize', 'vehiclePreviewContainer');
    setupFilePreview('facePhoto', 'facePreview', 'faceFileName', 'faceFileSize', 'facePreviewContainer');
});

function setupFilePreview(inputId, previewImgId, fileNameId, fileSizeId, previewContainerId) {
    const fileInput = document.getElementById(inputId);
    const previewImg = document.getElementById(previewImgId);
    const fileName = document.getElementById(fileNameId);
    const fileSize = document.getElementById(fileSizeId);
    const previewContainer = document.getElementById(previewContainerId);
    
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                previewContainer.style.display = 'block';
                
                // Hide the upload label when file is selected
                fileInput.previousElementSibling.style.display = 'none';
            }
            
            reader.readAsDataURL(file);
        }
    });
}

function removeFile(inputId) {
    const fileInput = document.getElementById(inputId);
    const previewContainer = document.getElementById(inputId + 'PreviewContainer');
    const uploadLabel = fileInput.previousElementSibling;
    
    // Reset file input
    fileInput.value = '';
    
    // Hide preview container
    previewContainer.style.display = 'none';
    
    // Reset file size text
    const fileSizeElement = document.getElementById(inputId + 'FileSize');
    if (fileSizeElement) {
        fileSizeElement.textContent = '';
    }
    
    // Show upload label again
    uploadLabel.style.display = 'flex';
}
</script>