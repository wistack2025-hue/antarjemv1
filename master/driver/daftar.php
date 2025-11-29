<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antarjemput.id</title>
        <link rel="icon" href="logoaj1.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ff0000;
            --primary-dark: #cc0000;
            --primary-light: #ff3333;
            --secondary: #ffffff;
            --secondary-dark: #f5f5f5;
            --secondary-light: #fafafa;
            --gray: #95a5a6;
            --dark: #333333;
            --light-gray: #e0e0e0;
            --input-bg: #f8f8f8;
            --success: #28a745;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--secondary);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden !important;
        }

        .register-section {
            padding: 80px 0;
            background: var(--secondary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            max-width: 600px;
            width: 100%;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            overflow-x: hidden;
        }

        .form-container.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .form-header {
            text-align: center;
            margin-bottom: 20px;
        }

 .form-logo {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .form-logo img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

        .form-logo h2 {
            color: var(--primary);
            font-size: 2rem;
            font-weight: 700;
        }

        .form-logo h2 span {
            color: var(--dark);
        }

        .form-title {
            font-size: 1.5rem;
            color: var(--dark);
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 18px;
        }

        .input-icon.whatsapp i,
        .input-icon.password i,
        .input-icon.user i,
        .input-icon.car i,
        .input-icon.referral i {
            color: var(--primary);
        }

        .icon-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray);
            font-size: 16px;
            transition: color 0.3s;
        }

        .icon-toggle:hover {
            color: var(--primary);
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 40px;
            border: 2px solid var(--light-gray);
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
            background-color: var(--input-bg);
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--primary);
        }

        .form-group input::placeholder {
            font-size: 1rem;
        }

        .info-text {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 8px;
            line-height: 1.4;
        }

        .error {
            display: none;
            font-size: 0.9rem;
            color: var(--primary-dark);
            margin-top: 8px;
            line-height: 1.4;
        }

        .form-submit {
            width: 100%;
            padding: 12px;
            background-color: var(--primary);
            color: var(--secondary);
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .form-submit:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 0, 0, 0.2);
        }

        .form-submit:disabled {
            background-color: var(--gray);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .progress-container {
            height: 6px;
            background-color: var(--light-gray);
            border-radius: 3px;
            margin-bottom: 25px;
            overflow: hidden;
            display: none;
        }

        .progress-bar {
            height: 100%;
            background-color: var(--primary);
            width: 0%;
            transition: width 0.4s ease;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #e74c3c;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(120%);
            opacity: 0;
            transition: transform 0.5s cubic-bezier(0.18, 0.89, 0.32, 1.28), opacity 0.5s ease;
            max-width: 350px;
        }

        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }

        .notification.error {
            background-color: #f44336;
        }

        .notification.success {
            background-color: var(--success);
        }

        .notification.info {
            background-color: #2196F3;
        }

        .notification i {
            font-size: 20px;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .notification-message {
            font-size: 14px;
            opacity: 0.9;
        }

        .notification-close {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 16px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .notification-close:hover {
            opacity: 1;
        }

        .notification-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 0 0 5px 5px;
            overflow: hidden;
        }

        .notification-progress-bar {
            height: 100%;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 0 0 5px 5px;
            transform: scaleX(0);
            transform-origin: left;
            animation: progressBar 5s linear forwards;
        }

        @keyframes progressBar {
            to {
                transform: scaleX(1);
            }
        }

        @media (max-width: 768px) {
            .register-section {
                padding: 40px 0;
            }

            .form-container {
                margin: 0 15px;
                max-width: 90%;
            }

            .form-logo h2 {
                font-size: 1.6rem;
            }

            .form-title {
                font-size: 1.2rem;
            }

            .form-group label {
                font-size: 0.95rem;
            }

            .notification {
                max-width: 80%;
                right: 15px;
                top: 15px;
                padding: 12px 15px;
            }
        }

        @media (max-width: 576px) {
            .register-section {
                padding: 20px 0;
            }

            .form-container {
                margin: 0 10px;
                max-width: 95%;
            }

            .form-logo h2 {
                font-size: 1.4rem;
            }

            .form-title {
                font-size: 1rem;
            }

            .form-group label {
                font-size: 0.9rem;
            }

            .form-group input,
            .form-group select {
                padding: 10px 35px;
                font-size: 0.9rem;
            }

            .form-group input::placeholder {
                font-size: 0.85rem;
            }

            .input-icon {
                left: 10px;
                font-size: 16px;
            }

            .icon-toggle {
                right: 10px;
                font-size: 14px;
            }

            .info-text, .error {
                font-size: 0.8rem;
                margin-top: 6px;
            }

            .form-submit {
                padding: 10px;
                font-size: 0.85rem;
                gap: 8px;
            }

            .form-submit i {
                font-size: 0.9rem;
            }

            .notification {
                max-width: 90%;
                padding: 10px 12px;
                font-size: 0.85rem;
            }

            .notification i {
                font-size: 16px;
            }

            .notification-title {
                font-size: 0.9rem;
            }

            .notification-message {
                font-size: 0.8rem;
            }

            .notification-close {
                font-size: 14px;
            }
        }

        @media (max-width: 400px) {
            .form-container {
                margin: 0 5px;
                max-width: 98%;
            }

            .form-logo h2 {
                font-size: 1.2rem;
            }

            .form-title {
                font-size: 0.9rem;
            }

            .form-group input,
            .form-group select {
                padding: 8px 30px;
                font-size: 0.8rem;
            }

            .form-group input::placeholder {
                font-size: 0.8rem;
            }

            .input-icon, .icon-toggle {
                font-size: 12px;
            }

            .form-submit {
                padding: 8px;
                font-size: 0.8rem;
            }

            .notification {
                max-width: 95%;
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Notifikasi -->
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <div class="notification-content">
            <div class="notification-title">Berhasil!</div>
            <div class="notification-message" id="notification-message">Pendaftaran berhasil!</div>
        </div>
        <button class="notification-close" onclick="hideNotification()">
            <i class="fas fa-times"></i>
        </button>
        <div class="notification-progress">
            <div class="notification-progress-bar"></div>
        </div>
    </div>
    
    <!-- Register Section -->
    <section class="register-section">
        <div class="form-container">
            <div class="form-header">
                <div class="form-logo">
                   <a href="https://antarjemput.id" style="text-decoration: none;">         <img src="logoaj1.png" alt="Logo Antarjemput"> 
                    <h2>antar<span>jemput</span>.id</h2></a>
                </div>
                <h3 class="form-title">Daftar sebagai Mitra Driver</h3>
            </div>
            
            <div class="progress-container" id="progressContainer">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            
            <form id="registerForm" action="proses.php" method="POST">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-with-icon">
                        <div class="input-icon user">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <p class="error" id="namaError">Nama lengkap harus diisi</p>
                </div>
                
                <div class="form-group">
                    <label for="telepon">Nomor WhatsApp</label>
                    <div class="input-with-icon">
                        <div class="input-icon whatsapp">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <input type="tel" id="telepon" name="telepon" placeholder="08123456789 atau 628123456789" required>
                    </div>
                    <p class="info-text">Masukkan nomor WhatsApp aktif untuk verifikasi</p>
                    <p class="error" id="teleponError">Format nomor tidak valid. Gunakan format 08xxxxxxx atau 628xxxxxxx.</p>
                </div>
                
                <div class="form-group">
                    <label for="password">Kata Sandi (Minimal 6 karakter)</label>
                    <div class="input-with-icon">
                        <div class="input-icon password">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        <div class="icon-toggle" id="togglePasswordIcon">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                    <p class="error" id="passwordError">Kata sandi harus minimal 6 karakter</p>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kendaraan">Jenis Kendaraan</label>
                    <div class="input-with-icon">
                        <div class="input-icon car">
                            <i class="fas fa-car"></i>
                        </div>
                        <input type="text" id="jenis_kendaraan" name="jenis_kendaraan" placeholder="Inova, Avanza dll" required>
                    </div>
                    <p class="error" id="jenisKendaraanError">Jenis kendaraan harus diisi</p>
                </div>
                
                <div class="form-group">
                    <label for="nomor_unit">Nomor Unit Kendaraan</label>
                    <div class="input-with-icon">
                        <div class="input-icon car">
                            <i class="fas fa-tag"></i>
                        </div>
                        <input type="text" id="nomor_unit" name="nomor_unit" placeholder="Contoh: B 1234 ABC" required>
                    </div>
                    <p class="error" id="nomorUnitError">Nomor unit harus diisi</p>
                </div>
                
                <div class="form-group">
                    <label for="kode_referral">Kode Referral (Opsional)</label>
                    <div class="input-with-icon">
                        <div class="input-icon referral">
                            <i class="fas fa-gift"></i>
                        </div>
                        <input type="text" id="kode_referral" name="kode_referral" placeholder="Masukkan kode referral jika ada">
                    </div>
                </div>
                
                <button type="submit" class="form-submit" id="submitButton">
                    <span id="buttonText">Daftar Sekarang</span>
                </button>
            </form>
            
            <div class="login-link">
                <p>Sudah punya akun? <a href="login">Login di sini</a></p>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const formContainer = document.querySelector('.form-container');
            formContainer.classList.add('visible');

            // Toggle Password Visibility
            const togglePasswordIcon = document.getElementById('togglePasswordIcon');
            const passwordInput = document.getElementById('password');
            togglePasswordIcon.addEventListener('click', () => {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    togglePasswordIcon.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    passwordInput.type = 'password';
                    togglePasswordIcon.innerHTML = '<i class="fas fa-eye"></i>';
                }
            });

            // Format Phone Number
            function formatPhoneNumber(phone) {
                phone = phone.replace(/\D/g, '');
                if (phone.startsWith('0')) {
                    phone = '62' + phone.substring(1);
                } else if (!phone.startsWith('62')) {
                    phone = '62' + phone;
                }
                return phone;
            }

            // Form Validation
            document.getElementById('registerForm').addEventListener('submit', (e) => {
                e.preventDefault();

                let isValid = true;

                // Validate Name
                const nama = document.getElementById('nama').value.trim();
                const namaError = document.getElementById('namaError');
                if (!nama) {
                    namaError.style.display = 'block';
                    isValid = false;
                } else {
                    namaError.style.display = 'none';
                }

                // Validate Phone Number
                const telepon = document.getElementById('telepon').value.replace(/\D/g, '');
                const teleponError = document.getElementById('teleponError');
                if (!/^\d{9,15}$/.test(telepon) || (!telepon.startsWith('08') && !telepon.startsWith('628'))) {
                    teleponError.style.display = 'block';
                    isValid = false;
                } else {
                    teleponError.style.display = 'none';
                }

                // Validate Password
                const password = document.getElementById('password').value.trim();
                const passwordError = document.getElementById('passwordError');
                if (password.length < 6) {
                    passwordError.style.display = 'block';
                    isValid = false;
                } else {
                    passwordError.style.display = 'none';
                }

                // Validate Vehicle Type
                const jenisKendaraan = document.getElementById('jenis_kendaraan').value.trim();
                const jenisKendaraanError = document.getElementById('jenisKendaraanError');
                if (!jenisKendaraan) {
                    jenisKendaraanError.style.display = 'block';
                    isValid = false;
                } else {
                    jenisKendaraanError.style.display = 'none';
                }

                // Validate Vehicle Number
                const nomorUnit = document.getElementById('nomor_unit').value.trim();
                const nomorUnitError = document.getElementById('nomorUnitError');
                if (!nomorUnit) {
                    nomorUnitError.style.display = 'block';
                    isValid = false;
                } else {
                    nomorUnitError.style.display = 'none';
                }

                if (isValid) {
                    // Format phone number to +62xxxxxxxxxxx
                    const formattedPhone = formatPhoneNumber(telepon);
                    document.getElementById('telepon').value = formattedPhone;

                    // Show loading state
                    showLoading();

                    // Simulate progress bar
                    const progressContainer = document.getElementById('progressContainer');
                    const progressBar = document.getElementById('progressBar');
                    progressContainer.style.display = 'block';
                    
                    let progress = 0;
                    const progressInterval = setInterval(() => {
                        progress += 5;
                        progressBar.style.width = progress + '%';
                        
                        if (progress >= 70) {
                            clearInterval(progressInterval);
                        }
                    }, 200);

                    // Submit form
                    const formData = new FormData(document.getElementById('registerForm'));
                    
                    fetch('proses.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        // Check if response is JSON
                        const contentType = response.headers.get("content-type");
                        if (contentType && contentType.indexOf("application/json") !== -1) {
                            return response.json();
                        } else {
                            // If not JSON, try to parse as text first
                            return response.text().then(text => {
                                throw new Error("Server returned non-JSON response: " + text.substring(0, 100));
                            });
                        }
                    })
                    .then(data => {
                        // Complete progress bar
                        progressBar.style.width = '100%';
                        
                        if (data.success) {
                            // Show success message
                            showNotification('Pendaftaran berhasil! Mengarahkan ke halaman sukses...', 'success');
                            
                            // Redirect to success page with driver code
                            setTimeout(() => {
                                window.location.href = `daftarberhasil?kode=${data.kode_driver}`;
                            }, 1500);
                        } else {
                            // Show error message
                            hideLoading();
                            progressContainer.style.display = 'none';
                            showNotification(data.message || 'Terjadi kesalahan. Silakan coba lagi.', 'error');
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        progressContainer.style.display = 'none';
                        showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
                        console.error('Error:', error);
                    });
                } else {
                    showNotification('Silakan periksa kembali input Anda.', 'error');
                }
            });

            // Real-time Input Validation
            document.querySelectorAll('#registerForm input').forEach((input) => {
                input.addEventListener('input', function () {
                    const errorElement = document.getElementById(`${this.id}Error`);
                    if (errorElement) {
                        errorElement.style.display = 'none';
                    }
                    if (this.id === 'telepon') {
                        this.value = this.value.replace(/\D/g, '');
                    }
                });
            });
        });

        // Show loading state
        function showLoading() {
            const submitButton = document.getElementById('submitButton');
            const buttonText = document.getElementById('buttonText');
            submitButton.disabled = true;
            buttonText.innerHTML = '<div class="loading-spinner"></div> Memproses...';
        }

        // Hide loading state
        function hideLoading() {
            const submitButton = document.getElementById('submitButton');
            const buttonText = document.getElementById('buttonText');
            submitButton.disabled = false;
            buttonText.textContent = 'Daftar Sekarang';
        }

        // Notification Functions
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notification-message');
            const icon = notification.querySelector('i');

            notificationMessage.textContent = message;
            notification.className = 'notification';

            if (type === 'error') {
                notification.classList.add('error');
                icon.className = 'fas fa-exclamation-circle';
            } else if (type === 'success') {
                notification.classList.add('success');
                icon.className = 'fas fa-check-circle';
            } else {
                notification.classList.add('info');
                icon.className = 'fas fa-info-circle';
            }

            notification.classList.add('show');

            const progressBar = notification.querySelector('.notification-progress-bar');
            progressBar.style.animation = 'none';
            void progressBar.offsetWidth;
            progressBar.style.animation = 'progressBar 5s linear forwards';

            setTimeout(() => {
                hideNotification();
            }, 5000);
        }

        function hideNotification() {
            const notification = document.getElementById('notification');
            notification.classList.remove('show');
        }// Get URL parameters
function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    const results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

// Prefill referral code from URL
const referralCode = getUrlParameter('referral');
if (referralCode) {
    document.getElementById('kode_referral').value = referralCode;
}
    </script>
</body>
</html>