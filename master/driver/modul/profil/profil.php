<?php


// Cek apakah profil sudah ada
$profil = null;
$stmt = $conn->prepare("SELECT * FROM ajprofil WHERE kode_driver = ?");
$stmt->bind_param("s", $driver_kode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $profil = $result->fetch_assoc();
}

$stmt->close();
$conn->close();
?>

    <div class="orders-container">

        <h3 class="form-title"><i class="fas fa-user-circle"></i> Edit Foto Profil</h3>
        
        <form id="profileForm" action="updateprofil" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="kode_driver" value="<?php echo htmlspecialchars($driver_kode); ?>">
            
            <div class="profile-preview">
                <?php if (!empty($profil['img'])): ?>
                    <img id="profilePreview" src="uploads/profil/<?php echo htmlspecialchars($profil['img']); ?>" alt="Foto Profil">
                <?php else: ?>
                    <div class="default-profile">
                        <i class="fas fa-user"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-image"></i> Upload Foto Profil Baru
                </label>
                <div class="form-file-upload">
                    <input type="file" class="form-file-input" id="profilePhoto" name="foto_profil" accept="image/*">
                    <label for="profilePhoto" class="form-file-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Klik atau tarik foto profil ke sini</span>
                    </label>
                    <div class="file-preview-container" id="profilePreviewContainer">
                        <div class="file-preview">
                            <img id="newProfilePreview" src="" alt="Preview Profil">
                            <div class="file-info">
                                <span id="profileFileName" class="file-name"></span>
                                <span id="profileFileSize" class="file-size"></span>
                            </div>
                            <button type="button" class="remove-file-btn" onclick="removeFile('profilePhoto')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <p class="form-file-hint">Maksimal ukuran file: 2MB (Format: JPG, PNG, JPEG)</p>
                </div>
            </div>
            
            <div class="form-note">
                <i class="fas fa-info-circle"></i>
                Disarankan menggunakan foto dengan rasio 1:1 (persegi) untuk hasil terbaik.
            </div>

            <button type="submit" class="form-btn-submit">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>

</div>

<style>
/* Parent container to ensure consistent width across all sections */
.content {
    width: 100%;
    max-width: 1200px; /* Adjust as needed, or remove for full width */
    margin: 0 auto;
    padding: 20px;
    box-sizing: border-box;
}

/* Form Section (revised to match orders-container width and border position) */
.form-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    width: 100%;
    border-left: 4px solid #3182ce; /* Matches .order-card border position */
}

.profile-preview {
    text-align: center;
    margin-bottom: 20px;
}

.profile-preview img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--primary);
}

.default-profile {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background-color: #f8f9fa;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #ddd;
}

.default-profile i {
    font-size: 70px;
    color: #aaa;
}

.form-title {
    color: var(--dark);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-title i {
    color: var(--primary);
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-label i {
    color: var(--primary);
}

.form-required {
    color: var(--danger);
}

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
    border: 2px dashed var(--primary);
    border-radius: 8px;
    background-color: #fff8f8;
    color: var(--primary);
    cursor: pointer;
    transition: all 0.3s;
}

.form-file-label:hover {
    background-color: #ffe6e6;
    border-color: var(--primary-dark);
}

.form-file-hint {
    margin-top: 8px;
    font-size: 12px;
    color: var(--gray);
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
    border: 1px solid #eee;
}

.file-preview img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
}

.file-info {
    margin-top: 8px;
    text-align: center;
}

.file-name {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: var(--dark);
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.file-size {
    display: block;
    font-size: 11px;
    color: var(--gray);
    margin-top: 3px;
}

.remove-file-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    background: var(--danger);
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
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    transition: all 0.2s;
}

.remove-file-btn:hover {
    background: #c0392b;
    transform: scale(1.1);
}

.form-note {
    background-color: #fff8f8;
    border-left: 3px solid var(--primary);
    padding: 12px 15px;
    margin: 20px 0;
    border-radius: 4px;
    font-size: 13px;
    color: #444;
}

.form-note i {
    color: var(--primary);
    margin-right: 8px;
}

.form-btn-submit {
    background-color: var(--primary);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    width: 100%;
    transition: all 0.2s;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.form-btn-submit:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(255, 0, 0, 0.2);
}

.form-btn-submit:active {
    transform: translateY(0);
}

.form-section:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Earnings Card (styled to match orders-container) */
.earnings-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    width: 100%;
    border-left: 4px solid #3182ce; /* Matches .order-card border position */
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

/* Orders Container (from previous code) */
.orders-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

/* Welcome Section (from previous code) */
.orders-container.welcome-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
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

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
    border-left: 4px solid #3182ce;
    transition: all 0.3s ease;
    position: relative;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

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

.pickup-datetime {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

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
    color: #4a6cf7;
}

.order-info-compact {
    margin-bottom: 15px;
}

.info-row {
    display: flex;
    margin-bottom: 12px;
    align-items: flex-start;
}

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
    color: #4a6cf7;
}

.info-value {
    flex: 1;
    color: #2d3748;
    font-size: 14px;
    word-break: break-word;
}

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

.special-notes {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px;
    margin: 15px 0;
    border-left: 3px solid #d69e2e;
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
    color: #d69e2e;
    font-size: 18px;
}

.notes-value {
    color: #2d3748;
    font-size: 14px;
    line-height: 1.5;
    padding-left: 12px;
}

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

.accept-form {
    margin: 0;
}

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
    background-color: #38a169;
    color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.accept-button:hover {
    background-color: #2f855a;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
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
    color: #4a6cf7;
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

    .form-section {
        padding: 15px;
        margin-bottom: 16px;
    }

    .earnings-card {
        padding: 15px;
        margin-bottom: 16px;
    }

    .orders-container {
        padding: 15px;
        margin-bottom: 16px;
    }

    .orders-container.welcome-section {
        padding: 15px;
        margin-bottom: 16px;
        gap: 10px;
    }

    .welcome-title {
        font-size: 20px;
    }

    .welcome-subtitle {
        font-size: 14px;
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

    .order-card {
        padding: 15px;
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
    .form-section {
        padding: 12px;
        margin-bottom: 12px;
    }

    .earnings-card {
        padding: 12px;
        margin-bottom: 12px;
    }

    .orders-container.welcome-section {
        padding: 12px;
        margin-bottom: 12px;
        flex-direction: column;
        align-items: flex-start;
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
    // Setup file input change event untuk foto profil
    setupFilePreview('profilePhoto', 'newProfilePreview', 'profileFileName', 'profileFileSize', 'profilePreviewContainer');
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
            // Validasi ukuran file (maksimal 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                this.value = '';
                return;
            }
            
            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Format file tidak didukung. Gunakan JPG, PNG, atau JPEG.');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                previewContainer.style.display = 'block';
                
                // Hide the upload label when file is selected
                fileInput.previousElementSibling.style.display = 'none';
                
                // Update preview utama
                const mainPreview = document.getElementById('profilePreview');
                if (mainPreview) {
                    mainPreview.src = e.target.result;
                } else {
                    // Buat elemen img jika belum ada
                    const profilePreviewContainer = document.querySelector('.profile-preview');
                    const defaultProfile = document.querySelector('.default-profile');
                    
                    if (defaultProfile) {
                        defaultProfile.style.display = 'none';
                    }
                    
                    const newImg = document.createElement('img');
                    newImg.id = 'profilePreview';
                    newImg.src = e.target.result;
                    newImg.alt = 'Foto Profil';
                    newImg.style.width = '150px';
                    newImg.style.height = '150px';
                    newImg.style.borderRadius = '50%';
                    newImg.style.objectFit = 'cover';
                    newImg.style.border = '3px solid #3498db';
                    
                    profilePreviewContainer.appendChild(newImg);
                }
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
    
    // Kembalikan ke gambar asli (jika ada) atau default icon
    const mainPreview = document.getElementById('profilePreview');
    const defaultProfile = document.querySelector('.default-profile');
    
    <?php if (!empty($profil['img'])): ?>
        // Jika ada gambar di database, kembalikan ke gambar itu
        if (mainPreview) {
            mainPreview.src = "uploads/profil/<?php echo htmlspecialchars($profil['img']); ?>";
        }
    <?php else: ?>
        // Jika tidak ada gambar, tampilkan default icon dan hapus preview
        if (mainPreview) {
            mainPreview.remove();
        }
        if (defaultProfile) {
            defaultProfile.style.display = 'flex';
        }
    <?php endif; ?>
}
</script>