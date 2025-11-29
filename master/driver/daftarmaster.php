
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Antarjemput.id</title>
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
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--secondary-light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden !important;
        }

        /* Form Styles */
        .register-section {
            padding: 80px 0;
            background: linear-gradient(to right, var(--secondary) 60%, var(--secondary-dark) 40%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            background-color: var(--secondary);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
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
        }

        .form-group input:not(#telepon) {
            padding: 12px 15px;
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

        /* Notification Styles */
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

        /* Responsive Styles */
        @media (max-width: 768px) {
            .register-section {
                background: var(--secondary);
                padding: 40px 0;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .form-container {
                padding: 30px;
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
                padding: 20px;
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

            .form-group input:not(#telepon) {
                padding: 10px 15px;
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
                padding: 15px;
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

            .form-group input:not(#telepon) {
                padding: 8px 12px;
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
            <div class="notification-message" id="notification-message">Pendaftaran berhasil! Mengalihkan...</div>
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
                    <h2>antar<span>jemput</span>.id</h2>
                </div>
                <h3 class="form-title">Daftar sebagai Mitra Driver</h3>
            </div>
            <form id="registerForm" action="proses" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" placeholder="Nama lengkap" required>
                    <p class="error" id="namaError">Nama lengkap harus diisi.</p>
                </div>
                <div class="form-group">
                    <label>Nomor WhatsApp</label>
                    <div class="input-with-icon">
                        <div class="input-icon whatsapp" id="whatsappIcon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <input type="tel" id="telepon" name="telepon" placeholder="08123456789 atau 628123456789" required>
                        <div class="icon-toggle" id="toggleIcon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                    </div>
                    <p class="info-text" id="infoText">Masukkan nomor WhatsApp dengan format 08xxxxxxx atau 628xxxxxxx (tanpa spasi atau tanda hubung)</p>
                    <p class="error" id="teleponError">Format nomor tidak valid. Gunakan format 08xxxxxxx atau 628xxxxxxx.</p>
                </div>
                <div class="form-group">
                    <label>Jenis Kendaraan</label>
                    <input type="text" name="jenis_kendaraan" id="jenis_kendaraan" placeholder="Toyota Avanza / Honda Inova" required>
                    <p class="error" id="kendaraanError">Jenis kendaraan harus diisi.</p>
                </div>
                <div class="form-group">
                    <label>Nomor Unit</label>
                    <input type="text" name="nomor_unit" id="nomor_unit" placeholder="B 1234 ABC" required>
                    <p class="error" id="nomorUnitError">Nomor unit harus diisi dengan format yang valid.</p>
                </div>
                <div class="form-group">
                    <label>Kode Referral (Opsional)</label>
                    <input type="text" name="kode_referral" id="kode_referral" placeholder="Masukkan kode referral">
                    <p class="error" id="referralError">Kode referral tidak valid.</p>
                </div>
                <button type="submit" class="form-submit">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>
            <div class="login-link">
                <p>Sudah punya akun? <a href="login">Masuk sekarang</a></p>
            </div>
        </div>
    </section>

    <script>
        // Scroll Animation
        document.addEventListener('DOMContentLoaded', function() {
            const formContainer = document.querySelector('.form-container');
            formContainer.classList.add('visible');
        });

        // Toggle WhatsApp/Phone
        let isWhatsAppIcon = true;
        const toggleIcon = document.getElementById('toggleIcon');
        const whatsappIcon = document.getElementById('whatsappIcon');
        const teleponInput = document.getElementById('telepon');
        const infoText = document.getElementById('infoText');

        toggleIcon.addEventListener('click', function() {
            if (isWhatsAppIcon) {
                whatsappIcon.innerHTML = '<i class="fas fa-phone"></i>';
                whatsappIcon.classList.remove('whatsapp');
                whatsappIcon.classList.add('phone');
                teleponInput.placeholder = "08123456789";
                infoText.textContent = 
                    "Masukkan nomor telepon dengan format 08xxxxxxx (tanpa spasi atau tanda hubung)";
            } else {
                whatsappIcon.innerHTML = '<i class="fab fa-whatsapp"></i>';
                whatsappIcon.classList.remove('phone');
                whatsappIcon.classList.add('whatsapp');
                teleponInput.placeholder = "08123456789 atau 628123456789";
                infoText.textContent = 
                    "Masukkan nomor WhatsApp dengan format 08xxxxxxx atau 628xxxxxxx (tanpa spasi atau tanda hubung)";
            }
            isWhatsAppIcon = !isWhatsAppIcon;
            teleponInput.value = '';
            document.getElementById('teleponError').style.display = 'none';
        });

        // Fungsi untuk memformat nomor telepon
        function formatPhoneNumber(phone) {
            phone = phone.replace(/\D/g, '');
            if (phone.startsWith('0')) {
                phone = '62' + phone.substring(1);
            }
            if (!phone.startsWith('62')) {
                phone = '62' + phone;
            }
            return phone;
        }

        // Form Validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;

            // Validasi Nama
            const nama = document.getElementById('nama').value.trim();
            const namaError = document.getElementById('namaError');
            if (nama === '') {
                namaError.style.display = 'block';
                isValid = false;
            } else {
                namaError.style.display = 'none';
            }

            // Validasi Nomor Telepon
            const telepon = document.getElementById('telepon').value.replace(/\D/g, '');
            const teleponError = document.getElementById('teleponError');
            if (!/^(\d{10,15})$/.test(telepon) || (!telepon.startsWith('08') && !telepon.startsWith('628'))) {
                teleponError.style.display = 'block';
                isValid = false;
            } else {
                teleponError.style.display = 'none';
            }

            // Validasi Jenis Kendaraan
            const jenisKendaraan = document.getElementById('jenis_kendaraan').value.trim();
            const kendaraanError = document.getElementById('kendaraanError');
            if (jenisKendaraan === '') {
                kendaraanError.style.display = 'block';
                isValid = false;
            } else {
                kendaraanError.style.display = 'none';
            }

            // Validasi Nomor Unit
            const nomorUnit = document.getElementById('nomor_unit').value.trim();
            const nomorUnitError = document.getElementById('nomorUnitError');
            if (!/^[A-Z\s]+\d{1,4}\s*[A-Z]*$/.test(nomorUnit)) {
                nomorUnitError.style.display = 'block';
                isValid = false;
            } else {
                nomorUnitError.style.display = 'none';
            }

            // Validasi Kode Referral (opsional)
            const kodeReferral = document.getElementById('kode_referral').value.trim();
            const referralError = document.getElementById('referralError');
            if (kodeReferral !== '' && !/^[A-Z0-9]{6,10}$/.test(kodeReferral)) {
                referralError.style.display = 'block';
                isValid = false;
            } else {
                referralError.style.display = 'none';
            }

            if (isValid) {
                // Format nomor telepon ke format 62xxxxxxxxxxx
                let formattedPhone = formatPhoneNumber(telepon);

                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'telepon';
                hiddenInput.value = formattedPhone;
                this.appendChild(hiddenInput);

                // Show success notification
                showNotification("Pendaftaran berhasil! Mengalihkan...");

                // Submit form setelah jeda
                setTimeout(() => {
                    this.submit();
                }, 1500);
            } else {
                // Show error notification if validation fails
                showNotification("Silakan periksa kembali input Anda.", "error");
            }
        });

        // Real-time input validation
        const inputs = document.querySelectorAll('#registerForm input');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                const errorElement = document.getElementById(`${this.id}Error`);
                errorElement.style.display = 'none';
                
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
            
            // Atur pesan dan tipe notifikasi
            notificationMessage.textContent = message;
            
            // Ubah kelas berdasarkan tipe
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
            
            // Tampilkan notifikasi
            notification.classList.add('show');
            
            // Reset progress bar animation
            const progressBar = document.querySelector('.notification-progress-bar');
            progressBar.style.animation = 'none';
            void progressBar.offsetWidth; // Trigger reflow
            progressBar.style.animation = 'progressBar 5s linear forwards';
            
            // Sembunyikan otomatis setelah 5 detik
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
