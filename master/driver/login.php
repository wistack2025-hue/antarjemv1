<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Pastikan tidak ada output sebelum header
if (ob_get_level()) ob_clean();

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    session_regenerate_id(true);
}

function log_message($message) {
    $log_file = dirname(__FILE__) . '/debug.log';
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, $log_file);
}

log_message("=== PROSES LOGIN PAGE DIMULAI ===");

// Koneksi database
$host = "localhost";
$user = "ranj7473_antarjemput";
$pass = "ranj7473_antarjemput";
$dbname = "ranj7473_antarjemput";

log_message("Mencoba koneksi database untuk auto-login");
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    log_message("Koneksi gagal: " . $conn->connect_error);
} else {
    log_message("Database terkoneksi untuk auto-login");

    // Cek cookie untuk auto-login
    if (isset($_COOKIE['remember_token']) && isset($_COOKIE['driver_identifier'])) {
        $remember_token = $_COOKIE['remember_token'];
        $driver_identifier = $_COOKIE['driver_identifier'];
        
        log_message("Cookie ditemukan: driver_identifier='$driver_identifier', remember_token=" . substr($remember_token, 0, 10) . "...");

        // Validasi remember_token
        $sql = "SELECT iddriver, uuid_driver, telepon, nama, status_akun, kode_driver, nomor_unit 
                FROM ajdrivers 
                WHERE telepon = ? AND remember_token = ? AND remember_expire > NOW() AND status_akun = 'Aktif'";
        log_message("SQL Query auto-login: " . str_replace(['?', '?'], ["'$driver_identifier'", "'$remember_token'"], $sql));
        
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $driver_identifier, $remember_token);
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $driver = $result->fetch_assoc();
                    
                    log_message("Auto-login berhasil untuk telepon: '$driver_identifier'");
                    
                    // Set session
                    $_SESSION['driver_id'] = $driver['iddriver'];
                    $_SESSION['driver_uuid'] = $driver['uuid_driver'];
                    $_SESSION['driver_telepon'] = $driver['telepon'];
                    $_SESSION['driver_nama'] = $driver['nama'];
                    $_SESSION['driver_status'] = $driver['status_akun'];
                    $_SESSION['driver_kode'] = $driver['kode_driver'] ?? '';
                    $_SESSION['nomor_unit'] = $driver['nomor_unit'] ?? '';
                    
                    // Catat log auto-login
                    $ip_address = $_SERVER['REMOTE_ADDR'];
                    $log_sql = "INSERT INTO ajlog_login (iddriver, uuid_driver, telepon, status, keterangan, ip_address, waktu_login) 
                               VALUES (?, ?, ?, 'success', 'Auto-login dengan remember token', ?, NOW())";
                    $log_stmt = $conn->prepare($log_sql);
                    if ($log_stmt) {
                        $log_stmt->bind_param("isss", $driver['iddriver'], $driver['uuid_driver'], $driver_identifier, $ip_address);
                        if ($log_stmt->execute()) {
                            log_message("Log auto-login sukses dicatat untuk telepon: '$driver_identifier'");
                        } else {
                            log_message("Gagal mencatat log auto-login: " . $log_stmt->error);
                        }
                        $log_stmt->close();
                    } else {
                        log_message("Prepare query log auto-login gagal: " . $conn->error);
                    }
                    
                    // Redirect ke dashboard
                    header("Location: https://antarjemput.id/driver/dashboard");
                    exit();
                } else {
                    log_message("Auto-login gagal: Token tidak valid atau sudah kedaluwarsa untuk telepon: '$driver_identifier'");
                }
            } else {
                log_message("Eksekusi query auto-login gagal: " . $stmt->error);
            }
            $stmt->close();
        } else {
            log_message("Prepare query auto-login gagal: " . $conn->error);
        }
    } else {
        log_message("Cookie remember_token atau driver_identifier tidak ditemukan");
    }
    $conn->close();
}
log_message("=== PROSES LOGIN PAGE SELESAI ===");
?>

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
        .input-icon.phone i {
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

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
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

            .form-group input {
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
            <div class="notification-message" id="notification-message">Login berhasil! Mengalihkan...</div>
        </div>
        <button class="notification-close" onclick="hideNotification()">
            <i class="fas fa-times"></i>
        </button>
        <div class="notification-progress">
            <div class="notification-progress-bar"></div>
        </div>
    </div>
    <!-- Login Section -->
    <section class="login-section">
        <div class="form-container">
            <div class="form-header">
                <div class="form-logo">
                <a href="https://antarjemput.id" style="text-decoration: none;"> <img src="logoaj1.png" alt="Logo Antarjemput"> 
                    <h2>antar<span>jemput</span>.id</h2>
                </div></a>
                <h3 class="form-title">Masuk sebagai Mitra Driver</h3>
            </div>
            <form id="loginForm" action="auth.php" method="POST">
                <div class="form-group">
                    <label>Nomor WhatsApp</label>
                    <div class="input-with-icon">
                        <div class="input-icon whatsapp" id="whatsappIcon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <input type="tel" id="telepon" name="telepon" placeholder="08123456789 atau 628123456789" required>
                        <div class="icon-toggle" id="togglePhoneIcon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                    </div>
                    <p class="info-text" id="infoText">Masukkan nomor WhatsApp dengan format 08xxxxxxx atau 628xxxxxxx (tanpa spasi atau tanda hubung)</p>
                    <p class="error" id="teleponError">Format nomor tidak valid. Gunakan format 08xxxxxxx atau 628xxxxxxx.</p>
                </div>
                <div class="form-group">
                    <label>Kata Sandi</label>
                    <div class="input-with-icon">
                        <div class="input-icon password">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" name="password" id="password" placeholder="Masukkan kata sandi" required>
                        <div class="icon-toggle" id="togglePasswordIcon">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                    <p class="info-text">Masukkan kata sandi Anda.</p>
                    <p class="error" id="passwordError">Kata sandi harus minimal 6 karakter.</p>
                </div>
                <button type="submit" class="form-submit">
                    <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
                </button>
            </form>
            <div class="register-link">
    <p>Belum punya akun? <a href="daftar">Daftar sekarang</a></p>
    <p><a href="lupapassword">Lupa password?</a></p>
</div>

        </div>
    </section>

    <script>
        // Scroll Animation and Error Handling on Page Load
        document.addEventListener('DOMContentLoaded', () => {
            const formContainer = document.querySelector('.form-container');
            formContainer.classList.add('visible');

            // Check for error query parameter
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            const detail = urlParams.get('detail') || '';
            if (error) {
                let message = '';
                switch (error) {
                    case 'empty_phone':
                        message = 'Nomor telepon tidak boleh kosong.';
                        document.getElementById('teleponError').style.display = 'block';
                        break;
                    case 'empty_password':
                        message = 'Kata sandi tidak boleh kosong.';
                        document.getElementById('passwordError').style.display = 'block';
                        break;
                    case 'invalid_phone':
                        message = 'Format nomor telepon tidak valid.';
                        document.getElementById('teleponError').style.display = 'block';
                        break;
                    case 'invalid_credentials':
                        message = 'Nomor telepon atau kata sandi salah.';
                        document.getElementById('teleponError').style.display = 'block';
                        document.getElementById('passwordError').style.display = 'block';
                        break;
                    case 'query_error':
                        message = 'Terjadi kesalahan pada server: ' + (detail || 'Coba lagi nanti.');
                        break;
                    case 'db_connection':
                        message = 'Gagal terhubung ke database. Coba lagi nanti.';
                        break;
                    case 'table_missing':
                        message = 'Tabel database tidak ditemukan. Hubungi administrator.';
                        break;
                    default:
                        message = 'Terjadi kesalahan: ' + (detail || 'Silakan coba lagi.');
                }
                showNotification(message, 'error');
            }
        });

        // Toggle WhatsApp/Phone
        let isWhatsAppIcon = true;
        const togglePhoneIcon = document.getElementById('togglePhoneIcon');
        const whatsappIcon = document.getElementById('whatsappIcon');
        const teleponInput = document.getElementById('telepon');
        const infoText = document.getElementById('infoText');

        togglePhoneIcon.addEventListener('click', () => {
            if (isWhatsAppIcon) {
                whatsappIcon.innerHTML = '<i class="fas fa-phone"></i>';
                whatsappIcon.classList.remove('whatsapp');
                whatsappIcon.classList.add('phone');
                teleponInput.placeholder = '08123456789';
                infoText.textContent = 'Masukkan nomor telepon dengan format 08xxxxxxx (tanpa spasi atau tanda hubung)';
            } else {
                whatsappIcon.innerHTML = '<i class="fab fa-whatsapp"></i>';
                whatsappIcon.classList.remove('phone');
                whatsappIcon.classList.add('whatsapp');
                teleponInput.placeholder = '08123456789 atau 628123456789';
                infoText.textContent = 'Masukkan nomor WhatsApp dengan format 08xxxxxxx atau 628xxxxxxx (tanpa spasi atau tanda hubung)';
            }
            isWhatsAppIcon = !isWhatsAppIcon;
            teleponInput.value = '';
            document.getElementById('teleponError').style.display = 'none';
        });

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
        document.getElementById('loginForm').addEventListener('submit', (e) => {
            e.preventDefault();

            let isValid = true;

            // Validate Phone Number
            const telepon = document.getElementById('telepon').value.replace(/\D/g, '');
            const teleponError = document.getElementById('teleponError');
            if (!/^\d{10,15}$/.test(telepon) || (!telepon.startsWith('08') && !telepon.startsWith('628'))) {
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

            if (isValid) {
                // Format phone number to +62xxxxxxxxxxx
                const formattedPhone = formatPhoneNumber(telepon);
                teleponInput.value = formattedPhone;

                // Show success notification
                showNotification('Login berhasil! Mengalihkan...');

                // Submit form after delay
                setTimeout(() => {
                    e.target.submit();
                }, 1500);
            } else {
                showNotification('Silakan periksa kembali input Anda.', 'error');
            }
        });

        // Real-time Input Validation
        document.querySelectorAll('#loginForm input').forEach((input) => {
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
            }, 2000);
        }

        function hideNotification() {
            const notification = document.getElementById('notification');
            notification.classList.remove('show');
        }
    </script>
</body>
</html>