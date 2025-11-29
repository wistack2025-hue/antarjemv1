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
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #1abc9c;
            --light: #ffffff;
            --dark: #333333;
            --gray: #95a5a6;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--secondary-dark);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden !important;
        }

        .login-container {
            background-color: var(--secondary);
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 400px;
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
            margin: 10px 0;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 0, 0, 0.05) 0%, rgba(255, 255, 255, 0.1) 100%);
            z-index: 0;
        }

        .login-form {
            position: relative;
            z-index: 1;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: var(--primary);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .login-header p {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid rgba(255, 0, 0, 0.1);
            border-radius: 6px;
            font-size: 14px;
            color: var(--dark);
            transition: all 0.3s;
            background-color: var(--secondary-light);
            -webkit-text-fill-color: var(--dark);
            caret-color: var(--dark);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
            outline: none;
            background-color: var(--secondary);
        }

        .form-control::placeholder {
            font-size: 14px;
            color: var(--gray);
            opacity: 0.7;
            white-space: nowrap;
        }

        .error-message {
            display: none;
            font-size: 12px;
            color: var(--danger);
            margin-top: 10px;
            text-align: center;
            line-height: 1.4;
        }

        .error-message.show {
            display: block;
        }

        .success-message {
            display: none;
            font-size: 12px;
            color: var(--success);
            margin-top: 10px;
            text-align: center;
            line-height: 1.4;
        }

        .success-message.show {
            display: block;
        }

        .btn {
            padding: 12px 20px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            gap: 8px;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(255, 0, 0, 0.3);
        }

        .btn:disabled {
            background-color: var(--gray);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .link a:hover {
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
            background-color: var(--gray);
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
            border: 2px solid var(--gray);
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
            width: auto;
            text-align: center;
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

        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 500;
            border: 1px solid rgba(255, 0, 0, 0.1);
            border-radius: 6px;
            background-color: var(--secondary-light);
            color: var(--dark);
            -webkit-text-fill-color: var(--dark);
            caret-color: var(--dark);
        }

        .otp-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
            outline: none;
            background-color: var(--secondary);
        }

        .otp-input::placeholder {
            color: var(--gray);
            opacity: 0.7;
        }

        .otp-input.invalid {
            border-color: var(--danger);
        }

        .countdown {
            text-align: center;
            margin-top: 10px;
            font-size: 12px;
            color: var(--gray);
        }

        .resend-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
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
            pointer-events: none;
            opacity: 0.5;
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
            background-color: var(--danger);
        }

        .notification.info {
            background-color: var(--info);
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

        /* Responsive */
        @media (max-width: 576px) {
            body {
                padding: 15px 10px;
                justify-content: flex-start;
            }

            .login-container {
                padding: 25px 20px;
                max-width: 95%;
                margin: 5px 0;
            }

            .login-header h2 {
                font-size: 20px;
            }

            .login-header p {
                font-size: 13px;
            }

            .form-label {
                font-size: 13px;
            }

            .form-control {
                padding: 10px 12px 10px 35px;
                font-size: 13px;
            }

            .form-control::placeholder {
                font-size: 13px;
            }

            .input-icon {
                left: 12px;
                font-size: 14px;
            }

            .error-message, .success-message {
                font-size: 11px;
            }

            .btn {
                padding: 10px 15px;
                font-size: 13px;
            }

            .btn i {
                font-size: 13px;
            }

            .link, .resend-link {
                font-size: 13px;
            }

            .otp-input {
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

            .notification i {
                font-size: 16px;
            }

            .notification-title {
                font-size: 13px;
            }

            .notification-message {
                font-size: 12px;
            }

            .notification-close {
                font-size: 14px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 12px 8px;
            }

            .login-container {
                padding: 20px 15px;
                max-width: 98%;
            }

            .login-header h2 {
                font-size: 18px;
            }

            .login-header p {
                font-size: 12px;
            }

            .form-label {
                font-size: 12px;
            }

            .form-control {
                padding: 8px 10px 8px 30px;
                font-size: 12px;
            }

            .form-control::placeholder {
                font-size: 12px;
            }

            .input-icon {
                left: 10px;
                font-size: 12px;
            }

            .error-message, .success-message {
                font-size: 10px;
            }

            .btn {
                padding: 8px 12px;
                font-size: 12px;
            }

            .btn i {
                font-size: 12px;
            }

            .link, .resend-link {
                font-size: 12px;
            }

            .otp-input {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }

            .notification {
                max-width: 95%;
                padding: 8px 10px;
            }
        }             .form-logo {
            margin-bottom: 10px;
        }

        .form-logo h2 {
            color: var(--primary);
            font-size: 2rem;
            font-weight: 700;
        }

        .form-logo h2 span {
            color: var(--dark);
        }     footer {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            color: var(--primary);
            font-size: 14px;
            margin-top: 10px;
        } .login-header h2 span {
            color: var(--dark) !important; /* Pastikan span berwarna hitam */
        } .login-header img {
                height: 30px;
            }
            
    </style>
</head>
<body>
    <!-- Notifikasi -->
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

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-form">
            <div class="login-header">
                    <a href="https://antarjemput.id" style="text-decoration: none;">     <img src="logoaj1.png" alt="Antarjemput.id Logo">
             <h2>antar<span>jemput</span>.id</h2></a>
                <p>Reset password untuk sistem manajemen Hotel</p>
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

            <!-- Form Step 1: Input Nomor WhatsApp -->
            <form id="step1Form">
                <div class="form-group">
                    <label for="telepon" class="form-label">Nomor WhatsApp Terdaftar</label>
                    <div class="input-with-icon">
                        <div class="input-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <input type="tel" id="telepon" name="telepon" class="form-control" placeholder="08123456789 atau 628123456789" required>
                    </div>
                    <p class="error-message" id="teleponError">Format nomor tidak valid. Gunakan format 08xxxxxxx atau 628xxxxxxx.</p>
                    <p class="success-message" id="teleponSuccess"></p>
                </div>
                <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Kirim Kode Verifikasi</button>
                <div class="link">
                    Ingat password? <a href="login">Login di sini</a>
                </div>
            </form>

            <!-- Form Step 2: Verifikasi Kode OTP -->
            <form id="step2Form" style="display: none;">
                <div class="form-group">
                    <label class="form-label">Kode Verifikasi (4 Digit)</label>
                    <p class="success-message">Kode verifikasi telah dikirim ke WhatsApp <span id="phoneNumberDisplay"></span></p>
                    <div class="verification-code">
                        <input type="text" id="digit1" maxlength="1" class="otp-input" inputmode="numeric" autocomplete="off">
                        <input type="text" id="digit2" maxlength="1" class="otp-input" inputmode="numeric" autocomplete="off">
                        <input type="text" id="digit3" maxlength="1" class="otp-input" inputmode="numeric" autocomplete="off">
                        <input type="text" id="digit4" maxlength="1" class="otp-input" inputmode="numeric" autocomplete="off">
                    </div>
                    <div class="countdown" id="countdown">
                        Kode berlaku selama: <span id="timer">05:00</span>
                    </div>
                    <p class="error-message" id="codeError">Kode verifikasi tidak valid atau sudah kedaluwarsa.</p>
                    <div class="resend-link">
                        <p>Tidak menerima kode? <a href="#" id="resendLink" onclick="resendCode()">Kirim ulang kode</a></p>
                    </div>
                </div>
                <button type="submit" class="btn"><i class="fas fa-check-circle"></i> Verifikasi Kode</button>
                <div class="link">
                    <a href="#" onclick="backToStep1()">Ganti nomor WhatsApp</a>
                </div>
            </form>

            <!-- Form Step 3: Reset Password -->
            <form id="step3Form" style="display: none;">
                <div class="form-group">
                    <label for="newPassword" class="form-label">Password Baru</label>
                    <div class="input-with-icon">
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" id="newPassword" name="newPassword" class="form-control" placeholder="Masukkan password baru" required>
                    </div>
                    <p class="error-message" id="passwordError">Password harus minimal 6 karakter.</p>
                </div>
                <div class="form-group">
                    <label for="confirmPassword" class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-with-icon">
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Konfirmasi password baru" required>
                    </div>
                    <p class="error-message" id="confirmPasswordError">Konfirmasi password tidak sesuai.</p>
                </div>
                <button type="submit" class="btn"><i class="fas fa-sync-alt"></i> Reset Password</button>
            </form>

            <!-- Success Message -->
            <div id="successMessage" style="display: none; text-align: center;">
                <div style="font-size: 4rem; color: var(--success); margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 style="color: var(--success); margin-bottom: 15px;">Password Berhasil Direset!</h3>
                <p style="margin-bottom: 25px; color: var(--dark);">Password Anda telah berhasil direset. Silakan login dengan password baru Anda.</p>
                <a href="login" class="btn"><i class="fas fa-sign-in-alt"></i> Login Sekarang</a>
            </div>
        </div>
    </div>
    <footer>
        <p>antarjemput.id All Rights Reserved</p>
    </footer>

    <script>
        // Variabel global
        let currentStep = 1;
        let countdownInterval;
        let countdownTime = 300; // 5 menit
        let verifiedPhone = '';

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

        // Tampilkan notifikasi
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

        // Pindah ke step berikutnya
        function goToStep(step) {
            document.getElementById('step1Form').style.display = 'none';
            document.getElementById('step2Form').style.display = 'none';
            document.getElementById('step3Form').style.display = 'none';
            document.getElementById('successMessage').style.display = 'none';

            document.getElementById('step1').classList.remove('active', 'completed');
            document.getElementById('step2').classList.remove('active', 'completed');
            document.getElementById('step3').classList.remove('active', 'completed');

            if (step === 1) {
                document.getElementById('step1Form').style.display = 'block';
                document.getElementById('step1').classList.add('active');
                setTimeout(() => {
                    document.getElementById('telepon').focus();
                }, 100);
            } else if (step === 2) {
                document.getElementById('step2Form').style.display = 'block';
                document.getElementById('step1').classList.add('completed');
                document.getElementById('step2').classList.add('active');
                startCountdown();
                clearOTPDigits();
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

        // Kembali ke step 1
        function backToStep1() {
            clearInterval(countdownInterval);
            clearOTPDigits();
            goToStep(1);
        }

        // Mulai countdown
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
                    document.getElementById('codeError').classList.add('show');
                    document.getElementById('resendLink').style.pointerEvents = 'auto';
                    document.getElementById('resendLink').style.opacity = '1';
                }
            }, 1000);
        }

        // Update tampilan countdown
        function updateCountdownDisplay() {
            const minutes = Math.floor(countdownTime / 60);
            const seconds = countdownTime % 60;
            document.getElementById('timer').textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        // Kirim ulang kode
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
                        document.getElementById('codeError').classList.remove('show');
                        clearOTPDigits();
                        document.getElementById('digit1').focus();
                    } else {
                        showNotification(response.message || 'Gagal mengirim kode verifikasi', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan saat mengirim kode', 'error');
                });
        }

        // Clear semua digit OTP
        function clearOTPDigits() {
            for (let i = 1; i <= 4; i++) {
                const digit = document.getElementById(`digit${i}`);
                digit.value = '';
                digit.classList.remove('invalid');
            }
        }

        // Handle OTP input
        function initOTPDigits() {
            for (let i = 1; i <= 4; i++) {
                const digit = document.getElementById(`digit${i}`);
                digit.addEventListener('input', function(event) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length > 1) {
                        this.value = this.value.slice(0, 1);
                    }
                    this.classList.remove('invalid');
                    if (this.value && i < 4) {
                        document.getElementById(`digit${i + 1}`).focus();
                    }
                    if (i === 4 && this.value) {
                        document.getElementById('step2Form').dispatchEvent(new Event('submit'));
                    }
                });
                digit.addEventListener('keydown', function(event) {
                    if (event.key === 'Backspace' && this.value === '' && i > 1) {
                        document.getElementById(`digit${i - 1}`).focus();
                    }
                });
                digit.addEventListener('paste', function(event) {
                    event.preventDefault();
                    const pastedData = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                    if (pastedData.length === 4) {
                        for (let j = 0; j < 4; j++) {
                            document.getElementById(`digit${j + 1}`).value = pastedData[j] || '';
                            document.getElementById(`digit${j + 1}`).classList.remove('invalid');
                        }
                        document.getElementById('step2Form').dispatchEvent(new Event('submit'));
                    }
                });
            }
        }

        // Fungsi untuk mengirim OTP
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

        // Fungsi untuk memverifikasi OTP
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

        // Fungsi untuk reset password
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

       document.getElementById('step1Form').addEventListener('submit', async function(e) {
    e.preventDefault();

    let telepon = document.getElementById('telepon').value.replace(/\D/g, '');
    const teleponError = document.getElementById('teleponError');
    const teleponSuccess = document.getElementById('teleponSuccess');

    // Normalize input for validation
    if (telepon.startsWith('62') && telepon.length >= 10 && telepon.length <= 15) {
        // Valid 628 format
    } else if (telepon.startsWith('0') && telepon.length >= 10 && telepon.length <= 15) {
        telepon = '62' + telepon.substring(1); // Convert 08... to 628...
    } else {
        teleponError.textContent = 'Format nomor tidak valid. Gunakan format 08xxxxxxx atau 628xxxxxxx atau +628xxxxxxx.';
        teleponError.classList.add('show');
        teleponSuccess.classList.remove('show');
        showNotification('Format nomor WhatsApp tidak valid', 'error');
        return;
    }

    teleponError.classList.remove('show');
    verifiedPhone = telepon; // Store normalized number (starts with 62)

    const submitButton = this.querySelector('.btn');
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

    try {
        const response = await sendOTP(verifiedPhone);

        if (response.success) {
            const displayedPhone = verifiedPhone.substring(0, 4) + '****' + verifiedPhone.substring(verifiedPhone.length - 3);
            document.getElementById('phoneNumberDisplay').textContent = displayedPhone;
            teleponSuccess.textContent = 'Kode verifikasi telah dikirim ke WhatsApp Anda';
            teleponSuccess.classList.add('show');
            showNotification('Kode verifikasi telah dikirim ke WhatsApp Anda');
            goToStep(2);
        } else {
            teleponError.textContent = response.message || 'Nomor WhatsApp tidak terdaftar atau gagal mengirim kode verifikasi';
            teleponError.classList.add('show');
            showNotification(response.message || 'Nomor WhatsApp tidak terdaftar atau gagal mengirim kode verifikasi', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        teleponError.textContent = 'Terjadi kesalahan saat mengirim kode verifikasi';
        teleponError.classList.add('show');
        showNotification('Terjadi kesalahan saat mengirim kode verifikasi', 'error');
    } finally {
        submitButton.disabled = false;
        submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Kode Verifikasi';
    }
});

        // Event listener untuk form step 2
        document.getElementById('step2Form').addEventListener('submit', async function(e) {
            e.preventDefault();

            let code = '';
            for (let i = 1; i <= 4; i++) {
                const digit = document.getElementById(`digit${i}`);
                code += digit.value;
                digit.classList.remove('invalid');
            }

            if (code.length !== 4 || !/^\d{4}$/.test(code)) {
                document.getElementById('codeError').textContent = 'Kode verifikasi harus 4 digit angka.';
                document.getElementById('codeError').classList.add('show');
                showNotification('Kode verifikasi harus 4 digit angka', 'error');
                for (let i = 1; i <= 4; i++) {
                    document.getElementById(`digit${i}`).classList.add('invalid');
                }
                clearOTPDigits();
                document.getElementById('digit1').focus();
                return;
            }

            const submitButton = this.querySelector('.btn');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';

            try {
                const response = await verifyOTP(verifiedPhone, code);

                if (response.success) {
                    document.getElementById('codeError').classList.remove('show');
                    showNotification('Kode verifikasi berhasil');
                    goToStep(3);
                } else {
                    document.getElementById('codeError').textContent = response.message || 'Kode verifikasi tidak valid.';
                    document.getElementById('codeError').classList.add('show');
                    showNotification(response.message || 'Kode verifikasi tidak valid', 'error');
                    for (let i = 1; i <= 4; i++) {
                        document.getElementById(`digit${i}`).classList.add('invalid');
                    }
                    clearOTPDigits();
                    document.getElementById('digit1').focus();
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat memverifikasi kode', 'error');
                clearOTPDigits();
                document.getElementById('digit1').focus();
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-check-circle"></i> Verifikasi Kode';
            }
        });

        // Event listener untuk form step 3
        document.getElementById('step3Form').addEventListener('submit', async function(e) {
            e.preventDefault();

            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const passwordError = document.getElementById('passwordError');
            const confirmPasswordError = document.getElementById('confirmPasswordError');

            let isValid = true;

            if (newPassword.length < 6) {
                passwordError.classList.add('show');
                isValid = false;
            } else {
                passwordError.classList.remove('show');
            }

            if (newPassword !== confirmPassword) {
                confirmPasswordError.classList.add('show');
                isValid = false;
            } else {
                confirmPasswordError.classList.remove('show');
            }

            if (!isValid) {
                showNotification('Silakan periksa kembali input password Anda', 'error');
                return;
            }

            const submitButton = this.querySelector('.btn');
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

        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            goToStep(1);
            initOTPDigits();
        });
    </script>
</body>
</html>