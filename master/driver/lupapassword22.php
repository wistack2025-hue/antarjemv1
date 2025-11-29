<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Antarjemput.id</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS yang sama seperti sebelumnya */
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
            --success: #27ae60;
            --error: #e74c3c;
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

        .login-section {
            padding: 80px 0;
            background: var(--secondary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            max-width: 500px;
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

        .input-icon.whatsapp i {
            color: var(--primary);
        }

        .form-group input {
            width: 100%;
            padding: 12px 40px;
            border: 2px solid var(--light-gray);
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
            background-color: var(--input-bg);
        }

        .form-group input:focus {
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
            color: var(--error);
            margin-top: 8px;
            line-height: 1.4;
        }

        .success {
            display: none;
            font-size: 0.9rem;
            color: var(--success);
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

        .link-group {
            text-align: center;
            margin-top: 20px;
        }

        .link-group a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .link-group a:hover {
            text-decoration: underline;
        }

        .steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            position: relative;
        }

        .steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--light-gray);
            z-index: 1;
        }

        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray);
            position: relative;
            z-index: 2;
            border: 2px solid var(--light-gray);
        }

        .step.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .step.completed {
            background-color: var(--success);
            color: white;
            border-color: var(--success);
        }

        .step-text {
            position: absolute;
            top: 45px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            color: var(--gray);
            white-space: nowrap;
        }

        .step.active .step-text {
            color: var(--primary);
            font-weight: 500;
        }

        .step.completed .step-text {
            color: var(--success);
        }

        .verification-code {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 20px;
        }

        .verification-code input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            border: 2px solid var(--light-gray);
            border-radius: 6px;
            background-color: var(--input-bg);
        }

        .verification-code input:focus {
            border-color: var(--primary);
            outline: none;
        }

        .countdown {
            text-align: center;
            margin-top: 10px;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .resend-link {
            text-align: center;
            margin-top: 15px;
        }

        .resend-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }

        .resend-link a:hover {
            text-decoration: underline;
        }

        .resend-link a:disabled {
            color: var(--gray);
            cursor: not-allowed;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: var(--success);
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
            background-color: var(--error);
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
            .login-section {
                background: var(--secondary);
                padding: 40px 0;
                display: flex;
                justify-content: center;
                align-items: center;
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

            .verification-code input {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .notification {
                max-width: 80%;
                right: 15px;
                top: 15px;
                padding: 12px 15px;
            }
        }

        @media (max-width: 576px) {
            .login-section {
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

            .form-group input {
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

            .info-text, .error, .success {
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

            .verification-code {
                gap: 8px;
            }

            .verification-code input {
                width: 35px;
                height: 35px;
                font-size: 1rem;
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

            .form-group input {
                padding: 8px 30px;
                font-size: 0.8rem;
            }

            .form-group input::placeholder {
                font-size: 0.8rem;
            }

            .input-icon {
                font-size: 12px;
            }

            .form-submit {
                padding: 8px;
                font-size: 0.8rem;
            }

            .verification-code {
                gap: 5px;
            }

            .verification-code input {
                width: 30px;
                height: 30px;
                font-size: 0.9rem;
            }

            .notification {
                max-width: 95%;
                padding: 8px 10px;
            }
        }.otp-input {
    width: 50px;
    height: 50px;
    text-align: center;
    font-size: 1.5rem;
    border: 2px solid var(--light-gray);
    border-radius: 6px;
    background-color: var(--input-bg);
    margin: 0 5px;
}

.otp-input:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 5px rgba(255, 0, 0, 0.3);
}

@media (max-width: 576px) {
    .otp-input {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }
}
    </style>
</head>
<body>
    <!-- Notifikasi (sama) -->
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <div class="notification-content">
            <div class="notification-title">Berhasil!</div>
            <div class="notification-message" id="notification-message">Pesan berhasil dikirim</div>
        </div>
        <button class="notification-close" onclick="hideNotification()">
            <i class="fas fa-times"></i>
        </button>
        <div class="notification-progress">
            <div class="notification-progress-bar"></div>
        </div>
    </div>

    <!-- Login Section (sama, tapi update form step 2) -->
    <section class="login-section">
        <div class="form-container visible">
            <div class="form-header">
                <div class="form-logo">
                    <h2>antar<span>jemput</span>.id</h2>
                </div>
                <h3 class="form-title">Reset Password Driver</h3>
                <p>Masukkan nomor WhatsApp terdaftar untuk mereset password</p>
            </div>
            
            <div class="steps">
                <div class="step active" id="step1">
                    1
                    <div class="step-text">Verifikasi</div>
                </div>
                <div class="step" id="step2">
                    2
                    <div class="step-text">Reset</div>
                </div>
                <div class="step" id="step3">
                    3
                    <div class="step-text">Selesai</div>
                </div>
            </div>
            
            <!-- Form Step 1: Input Nomor WhatsApp (sama) -->
            <form id="step1Form">
                <div class="form-group">
                    <label>Nomor WhatsApp Terdaftar</label>
                    <div class="input-with-icon">
                        <div class="input-icon whatsapp">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <input type="tel" id="telepon" name="telepon" placeholder="08123456789 atau 628123456789" required>
                    </div>
                    <p class="info-text">Masukkan nomor WhatsApp yang terdaftar dengan format 08xxxxxxx atau 628xxxxxxx (tanpa spasi atau tanda hubung)</p>
                    <p class="error" id="teleponError">Format nomor tidak valid. Gunakan format 08xxxxxxx atau 628xxxxxxx.</p>
                </div>
                
                <button type="submit" class="form-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Kode Verifikasi
                </button>
                
                <div class="link-group">
                    <p>Ingat password? <a href="login.html">Login di sini</a></p>
                </div>
            </form>
            
            <!-- Form Step 2: Verifikasi Kode (UPDATE: 4 digit) -->
            <form id="step2Form" style="display: none;">
                <div class="form-group">
                    <label>Kode Verifikasi (4 Digit)</label>
                    <p class="info-text">Kode verifikasi telah dikirim ke WhatsApp <span id="phoneNumberDisplay"></span></p>
                    
                    <div class="verification-code">
                        <input type="text" id="digit1" maxlength="1" class="otp-input">
                        <input type="text" id="digit2" maxlength="1" class="otp-input">
                        <input type="text" id="digit3" maxlength="1" class="otp-input">
                        <input type="text" id="digit4" maxlength="1" class="otp-input">
                    </div>
                    
                    <div class="countdown" id="countdown">
                        Kode berlaku selama: <span id="timer">05:00</span>
                    </div>
                    
                    <p class="error" id="codeError">Kode verifikasi tidak valid atau sudah kedaluwarsa.</p>
                    
                    <div class="resend-link">
                        <p>Tidak menerima kode? <a href="#" id="resendLink" onclick="resendCode()">Kirim ulang kode</a></p>
                    </div>
                </div>
                
                <button type="submit" class="form-submit">
                    <i class="fas fa-check-circle"></i> Verifikasi Kode
                </button>
                
                <div class="link-group">
                    <p><a href="#" onclick="backToStep1()">Ganti nomor WhatsApp</a></p>
                </div>
            </form>
            
            <!-- Form Step 3: Reset Password (sama) -->
            <form id="step3Form" style="display: none;">
                <div class="form-group">
                    <label>Password Baru</label>
                    <div class="input-with-icon">
                        <div class="input-icon password">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" id="newPassword" name="newPassword" placeholder="Masukkan password baru" required>
                    </div>
                    <p class="info-text">Password minimal 6 karakter</p>
                    <p class="error" id="passwordError">Password harus minimal 6 karakter.</p>
                </div>
                
                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <div class="input-with-icon">
                        <div class="input-icon password">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Konfirmasi password baru" required>
                    </div>
                    <p class="error" id="confirmPasswordError">Konfirmasi password tidak sesuai.</p>
                </div>
                
                <button type="submit" class="form-submit">
                    <i class="fas fa-sync-alt"></i> Reset Password
                </button>
            </form>
            
            <!-- Success Message (sama) -->
            <div id="successMessage" style="display: none; text-align: center;">
                <div style="font-size: 4rem; color: var(--success); margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 style="color: var(--success); margin-bottom: 15px;">Password Berhasil Direset!</h3>
                <p style="margin-bottom: 25px;">Password Anda telah berhasil direset. Silakan login dengan password baru Anda.</p>
                
                <a href="login.html" class="form-submit" style="text-decoration: none;">
                    <i class="fas fa-sign-in-alt"></i> Login Sekarang
                </a>
            </div>
        </div>
    </section>

    <script>
        // Variabel global (sama)
        let currentStep = 1;
        let countdownInterval;
        let countdownTime = 300; // 5 menit
        let verifiedPhone = '';
        let otpId = null;
        let driverId = null;
        
        // Format Phone Number (sama)
        function formatPhoneNumber(phone) {
            phone = phone.replace(/\D/g, '');
            if (phone.startsWith('0')) {
                phone = '62' + phone.substring(1);
            } else if (!phone.startsWith('62')) {
                phone = '62' + phone;
            }
            return phone;
        }
        
        // Tampilkan notifikasi (sama)
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notification-message');
            const icon = notification.querySelector('i');

            notificationMessage.textContent = message;
            notification.className = 'notification';

            if (type === 'error') {
                notification.classList.add('error');
                icon.className = 'fas fa-exclamation-circle';
            } else if (type === 'info') {
                notification.classList.add('info');
                icon.className = 'fas fa-info-circle';
            } else {
                icon.className = 'fas fa-check-circle';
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
        }
        
        // Pindah ke step berikutnya (sama, tapi tambah fokus ke digit1 di step 2)
        function goToStep(step) {
            // Sembunyikan semua form (sama)
            document.getElementById('step1Form').style.display = 'none';
            document.getElementById('step2Form').style.display = 'none';
            document.getElementById('step3Form').style.display = 'none';
            document.getElementById('successMessage').style.display = 'none';
            
            // Nonaktifkan semua step (sama)
            document.getElementById('step1').classList.remove('active', 'completed');
            document.getElementById('step2').classList.remove('active', 'completed');
            document.getElementById('step3').classList.remove('active', 'completed');
            
            // Atur step aktif (sama, tapi tambah di step 2)
            if (step === 1) {
                document.getElementById('step1Form').style.display = 'block';
                document.getElementById('step1').classList.add('active');
            } else if (step === 2) {
                document.getElementById('step2Form').style.display = 'block';
                document.getElementById('step1').classList.add('completed');
                document.getElementById('step2').classList.add('active');
                startCountdown();
                // Fokus ke digit pertama
                setTimeout(() => {
                    document.getElementById('digit1').focus();
                }, 100);
            } else if (step === 3) {
                document.getElementById('step3Form').style.display = 'block';
                document.getElementById('step1').classList.add('completed');
                document.getElementById('step2').classList.add('completed');
                document.getElementById('step3').classList.add('active');
                clearInterval(countdownInterval);
            } else if (step === 4) {
                document.getElementById('successMessage').style.display = 'block';
                document.getElementById('step1').classList.add('completed');
                document.getElementById('step2').classList.add('completed');
                document.getElementById('step3').classList.add('completed');
            }
            
            currentStep = step;
        }
        
        // Kembali ke step 1 (sama)
        function backToStep1() {
            clearInterval(countdownInterval);
            goToStep(1);
        }
        
        // Mulai countdown (sama)
        function startCountdown() {
            countdownTime = 300;
            updateCountdownDisplay();
            
            clearInterval(countdownInterval);
            countdownInterval = setInterval(() => {
                countdownTime--;
                updateCountdownDisplay();
                
                if (countdownTime <= 0) {
                    clearInterval(countdownInterval);
                    document.getElementById('codeError').textContent = 'Kode verifikasi telah kedaluwarsa.';
                    document.getElementById('codeError').style.display = 'block';
                }
            }, 1000);
        }
        
        // Update tampilan countdown (sama)
        function updateCountdownDisplay() {
            const minutes = Math.floor(countdownTime / 60);
            const seconds = countdownTime % 60;
            document.getElementById('timer').textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
        
        // Kirim ulang kode (sama)
        function resendCode() {
            if (countdownTime > 0) {
                showNotification('Tunggu hingga waktu habis sebelum meminta kode baru', 'info');
                return;
            }
            
            sendOTP(verifiedPhone, true)
                .then(response => {
                    if (response.success) {
                        showNotification('Kode verifikasi baru telah dikirim ke WhatsApp Anda');
                        startCountdown();
                        document.getElementById('codeError').style.display = 'none';
                        // Clear dan fokus ke digit1
                        clearOTPDigits();
                        document.getElementById('digit1').focus();
                    } else {
                        showNotification('Gagal mengirim kode verifikasi', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan saat mengirim kode', 'error');
                });
        }
        
        // UPDATE: Fungsi moveToNext yang diperbaiki untuk 4 digit
        function moveToNext(current, event) {
            const input = event.target;
            const value = input.value;
            const maxDigits = 4; // 4 digit sekarang
            
            // Hanya izinkan angka
            if (!/^\d$/.test(value)) {
                input.value = '';
                return;
            }
            
            // Jika sudah 4 digit, submit form otomatis (opsional, bisa dihapus jika tidak mau)
            if (current === maxDigits && value !== '') {
                document.getElementById('step2Form').dispatchEvent(new Event('submit'));
                return;
            }
            
            // Pindah ke next jika ada
            if (current < maxDigits && value !== '') {
                const nextInput = document.getElementById(`digit${current + 1}`);
                if (nextInput) {
                    nextInput.focus();
                }
            }
            
            // Handle backspace: jika kosong dan ada previous, mundur
            if (event.key === 'Backspace' && value === '' && current > 1) {
                const prevInput = document.getElementById(`digit${current - 1}`);
                if (prevInput) {
                    prevInput.focus();
                }
            }
        }
        
        // Fungsi baru: Clear semua digit OTP
        function clearOTPDigits() {
            for (let i = 1; i <= 4; i++) {
                document.getElementById(`digit${i}`).value = '';
            }
        }
        
        // Event listener untuk setiap digit OTP (baru: tambah input event)
        function initOTPDigits() {
            for (let i = 1; i <= 4; i++) {
                const digit = document.getElementById(`digit${i}`);
                digit.addEventListener('input', function(event) {
                    // Hanya angka
                    this.value = this.value.replace(/[^0-9]/g, '');
                    // Panggil moveToNext
                    moveToNext(i, event);
                });
                digit.addEventListener('keydown', function(event) {
                    // Handle backspace di keydown untuk lebih responsif
                    if (event.key === 'Backspace' && this.value === '') {
                        const prev = i > 1 ? document.getElementById(`digit${i - 1}`) : null;
                        if (prev) {
                            prev.focus();
                        }
                    }
                });
                // Auto-focus next jika sudah ada value (untuk paste atau manual)
                if (digit.value !== '') {
                    const next = i < 4 ? document.getElementById(`digit${i + 1}`) : null;
                    if (next) {
                        next.focus();
                    }
                }
            }
        }
        
        // Fungsi untuk mengirim OTP (sama, tapi OTP 4 digit di backend)
        async function sendOTP(phone, isResend = false) {
            try {
                const response = await fetch('api/send-otp.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        telepon: phone,
                        is_resend: isResend
                    })
                });
                
                return await response.json();
            } catch (error) {
                console.error('Error:', error);
                return { success: false, message: 'Terjadi kesalahan saat mengirim OTP' };
            }
        }
        
        // Fungsi untuk memverifikasi OTP (sama, tapi code 4 digit)
        async function verifyOTP(phone, code) {
            try {
                const response = await fetch('api/verify-otp.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        telepon: phone,
                        kode_otp: code
                    })
                });
                
                return await response.json();
            } catch (error) {
                console.error('Error:', error);
                return { success: false, message: 'Terjadi kesalahan saat memverifikasi OTP' };
            }
        }
        
        // Fungsi untuk reset password (sama)
        async function resetPassword(phone, newPassword) {
            try {
                const response = await fetch('api/reset-password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        telepon: phone,
                        password: newPassword
                    })
                });
                
                return await response.json();
            } catch (error) {
                console.error('Error:', error);
                return { success: false, message: 'Terjadi kesalahan saat reset password' };
            }
        }
        
        // Event listener untuk form step 1 (sama)
        document.getElementById('step1Form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const telepon = document.getElementById('telepon').value.replace(/\D/g, '');
            const teleponError = document.getElementById('teleponError');
            
            if (!/^\d{10,15}$/.test(telepon) || (!telepon.startsWith('08') && !telepon.startsWith('628'))) {
                teleponError.style.display = 'block';
                showNotification('Format nomor WhatsApp tidak valid', 'error');
                return;
            }
            
            teleponError.style.display = 'none';
            verifiedPhone = formatPhoneNumber(telepon);
            
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
            
            try {
                const response = await sendOTP(verifiedPhone);
                
                if (response.success) {
                    const displayedPhone = verifiedPhone.substring(0, 4) + '****' + verifiedPhone.substring(verifiedPhone.length - 3);
                    document.getElementById('phoneNumberDisplay').textContent = displayedPhone;
                    
                    otpId = response.otp_id;
                    driverId = response.driver_id;
                    
                    showNotification('Kode verifikasi telah dikirim ke WhatsApp Anda');
                    
                    goToStep(2);
                } else {
                    showNotification(response.message || 'Gagal mengirim kode verifikasi', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat mengirim kode verifikasi', 'error');
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Kode Verifikasi';
            }
        });
        
        // Event listener untuk form step 2 (UPDATE: ambil 4 digit)
        document.getElementById('step2Form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            let code = '';
            for (let i = 1; i <= 4; i++) { // 4 digit
                code += document.getElementById(`digit${i}`).value;
            }
            
            if (code.length !== 4) {
                document.getElementById('codeError').textContent = 'Kode verifikasi harus 4 digit.';
                document.getElementById('codeError').style.display = 'block';
                showNotification('Kode verifikasi harus 4 digit', 'error');
                return;
            }
            
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';
            
            try {
                const response = await verifyOTP(verifiedPhone, code);
                
                if (response.success) {
                    document.getElementById('codeError').style.display = 'none';
                    showNotification('Kode verifikasi berhasil');
                    
                    goToStep(3);
                } else {
                    document.getElementById('codeError').textContent = response.message || 'Kode verifikasi tidak valid.';
                    document.getElementById('codeError').style.display = 'block';
                    showNotification(response.message || 'Kode verifikasi tidak valid', 'error');
                    // Clear digits jika salah
                    clearOTPDigits();
                    document.getElementById('digit1').focus();
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat memverifikasi kode', 'error');
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-check-circle"></i> Verifikasi Kode';
            }
        });
        
        // Event listener untuk form step 3 (sama)
        document.getElementById('step3Form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const passwordError = document.getElementById('passwordError');
            const confirmPasswordError = document.getElementById('confirmPasswordError');
            
            let isValid = true;
            
            if (newPassword.length < 6) {
                passwordError.style.display = 'block';
                isValid = false;
            } else {
                passwordError.style.display = 'none';
            }
            
            if (newPassword !== confirmPassword) {
                confirmPasswordError.style.display = 'block';
                isValid = false;
            } else {
                confirmPasswordError.style.display = 'none';
            }
            
            if (!isValid) {
                showNotification('Silakan periksa kembali input password Anda', 'error');
                return;
            }
            
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mereset...';
            
            try {
                const response = await resetPassword(verifiedPhone, newPassword);
                
                if (response.success) {
                    showNotification('Password berhasil direset');
                    
                    setTimeout(() => {
                        goToStep(4);
                    }, 1500);
                } else {
                    showNotification(response.message || 'Gagal mereset password', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat mereset password', 'error');
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-sync-alt"></i> Reset Password';
            }
        });
        
        // Inisialisasi (UPDATE: tambah init OTP digits saat DOM loaded)
        document.addEventListener('DOMContentLoaded', function() {
            goToStep(1);
            // Init OTP digits untuk handle events
            initOTPDigits();
            // Re-init saat step 2 muncul (via mutation observer jika perlu, tapi cukup di goToStep)
        });
    </script>
</body>
</html>