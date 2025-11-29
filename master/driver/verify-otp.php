
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - AntarJemputKu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ff0000;
            --primary-dark: #cc0000;
            --secondary: #f5f5f5;
            --secondary-light: #fafafa;
            --dark: #333333;
            --gray: #95a5a6;
            --light-gray: #e0e0e0;
            --success: #2ecc71;
            --danger: #e74c3c;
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-bottom: 60px;
            overflow-x: hidden !important;
        }

        .top-bar {
            background: var(--secondary);
            padding: 0 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo-icon {
            font-size: 28px;
            color: var(--primary);
            margin-right: 8px;
        }

        .logo-text h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: var(--primary);
        }

        .logo-text h2 span {
            color: var(--dark);
        }

        .nav-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 6px;
            transition: all 0.3s;
            font-size: 14px;
        }

        .nav-link:hover {
            background-color: var(--primary);
            color: var(--secondary);
        }

        .otp-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 10px;
        }

        .otp-box {
            background: var(--secondary);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 1px solid var(--light-gray);
            border-left: 4px solid var(--primary);
            overflow-x: hidden;
        }

        .otp-logo {
            margin-bottom: 15px;
        }

        .otp-logo i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .otp-logo h2 {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark);
        }

        .info-text {
            margin-bottom: 15px;
            font-size: 14px;
            color: var(--gray);
            line-height: 1.4;
        }

        .info-text p {
            margin-bottom: 5px;
        }

        .info-text strong {
            font-weight: 600;
            color: var(--dark);
        }

        .otp-form {
            margin-bottom: 15px;
        }

        .otp-inputs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            gap: 5px;
        }

        .otp-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 20px;
            font-weight: 600;
            border: 2px solid var(--light-gray);
            border-radius: 6px;
            transition: all 0.3s;
            background-color: var(--secondary-light);
        }

        .otp-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 5px rgba(255, 0, 0, 0.3);
        }

        .form-submit {
            width: 100%;
            padding: 12px;
            background-color: var(--primary);
            color: var(--secondary);
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .form-submit:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255, 0, 0, 0.2);
        }

        .resend-otp {
            font-size: 12px;
            color: var(--gray);
        }

        .resend-otp a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .resend-otp a:hover {
            text-decoration: underline;
        }

        .countdown {
            color: var(--danger);
            font-weight: 600;
        }

        .error {
            display: none;
            font-size: 12px;
            color: var(--danger);
            margin-top: 10px;
            line-height: 1.4;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--secondary);
            display: flex;
            justify-content: space-around;
            padding: 8px 0;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 900;
            height: 50px;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--gray);
            font-size: 10px;
            padding: 5px;
            flex: 1;
            max-width: 25%;
            transition: all 0.2s;
            position: relative;
        }

        .nav-item i {
            font-size: 18px;
            margin-bottom: 3px;
        }

        .nav-item span {
            font-size: 10px;
            font-weight: 500;
        }

        .nav-item.active {
            color: var(--primary);
            transform: translateY(-3px);
        }

        .nav-item.active i {
            transform: scale(1.1);
        }

        .nav-item.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 5px;
            height: 5px;
            background-color: var(--primary);
            border-radius: 50%;
        }

        .notification {
            position: fixed;
            top: 70px;
            right: 10px;
            padding: 10px 15px;
            background: var(--success);
            color: var(--secondary);
            border-radius: 6px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 1000;
            font-size: 14px;
            align-items: center;
            gap: 8px;
            max-width: 90%;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate {
            animation: fadeIn 0.6s ease-out forwards;
        }

        @media (min-width: 768px) {
            .otp-container {
                padding: 30px 15px;
            }

            .otp-box {
                padding: 25px;
                max-width: 450px;
            }

            .otp-logo h2 {
                font-size: 20px;
            }

            .otp-input {
                width: 55px;
                height: 55px;
                font-size: 22px;
            }

            .form-submit {
                font-size: 16px;
            }

            .bottom-nav {
                display: none;
            }

            body {
                padding-bottom: 0;
            }

            .notification {
                top: 20px;
                right: 20px;
                max-width: 350px;
            }
        }

        @media (max-width: 576px) {
            .otp-container {
                padding: 15px 10px;
            }

            .otp-box {
                padding: 15px;
                max-width: 95%;
            }

            .otp-logo i {
                font-size: 36px;
            }

            .otp-logo h2 {
                font-size: 16px;
            }

            .info-text {
                font-size: 13px;
            }

            .otp-input {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .otp-inputs {
                gap: 4px;
            }

            .form-submit {
                padding: 10px;
                font-size: 12px;
                gap: 6px;
            }

            .form-submit i {
                font-size: 12px;
            }

            .resend-otp {
                font-size: 11px;
            }

            .error {
                font-size: 11px;
            }

            .bottom-nav {
                height: 45px;
                padding: 6px 0;
            }

            .nav-item {
                font-size: 9px;
                padding: 4px;
            }

            .nav-item i {
                font-size: 16px;
            }

            .nav-item span {
                font-size: 9px;
            }

            .notification {
                top: 65px;
                right: 8px;
                padding: 8px 12px;
                font-size: 12px;
                max-width: 95%;
            }

            .notification i {
                font-size: 12px;
            }
        }

        @media (max-width: 400px) {
            .otp-box {
                padding: 12px;
                max-width: 98%;
            }

            .otp-logo i {
                font-size: 32px;
            }

            .otp-logo h2 {
                font-size: 14px;
            }

            .info-text {
                font-size: 12px;
            }

            .otp-input {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .otp-inputs {
                gap: 3px;
            }

            .form-submit {
                padding: 8px;
                font-size: 11px;
            }

            .resend-otp {
                font-size: 10px;
            }

            .error {
                font-size: 10px;
            }

            .top-bar {
                height: 50px;
                padding: 0 10px;
            }

            .logo-icon {
                font-size: 24px;
                margin-right: 6px;
            }

            .logo-text h2 {
                font-size: 18px;
            }

            .nav-link {
                font-size: 12px;
                padding: 6px 12px;
            }

            .bottom-nav {
                height: 40px;
            }

            .nav-item i {
                font-size: 14px;
            }

            .nav-item span {
                font-size: 8px;
            }

            .notification {
                top: 60px;
                padding: 6px 10px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i> OTP telah dikirim!
    </div>

    <div class="otp-container">
        <div class="otp-box animate">
            <div class="otp-logo">
                <i class="fas fa-shield-alt"></i>
                <h2>Verifikasi OTP</h2>
            </div>
            
            <div class="info-text">
                <p>Kode OTP telah dikirim ke WhatsApp Anda</p>
                <!--<p><strong id="otpPhone">08123456789</strong></p> -->
                <p>Masukkan 6-digit kode OTP yang Anda terima</p>
            </div>
            
            <form id="otpForm" action="verify-otp-process" method="POST">
                <div class="otp-inputs">
                    <input type="text" class="otp-input" name="otp1" maxlength="1" required autofocus>
                    <input type="text" class="otp-input" name="otp2" maxlength="1" required>
                    <input type="text" class="otp-input" name="otp3" maxlength="1" required>
                    <input type="text" class="otp-input" name="otp4" maxlength="1" required>
                    <input type="text" class="otp-input" name="otp5" maxlength="1" required>
                    <input type="text" class="otp-input" name="otp6" maxlength="1" required>
                </div>
                
                <button type="submit" class="form-submit">
                    <i class="fas fa-check"></i> Verifikasi
                </button>
                
                <p class="error" id="otpError">Kode OTP tidak valid atau telah kadaluarsa</p>
            </form>
            
            <div class="resend-otp">
                <p>Tidak menerima kode? <a href="#" id="resendLink">Kirim ulang OTP</a></p>
                <p>Kode berlaku: <span class="countdown" id="countdown">10:00</span></p>
            </div>
        </div>
    </div>

    <div class="bottom-nav">
        <a href="index" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
        </a>
        <a href="order" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Pesanan</span>
        </a>
        <a href="history" class="nav-item">
            <i class="fas fa-history"></i>
            <span>Riwayat</span>
        </a>
        <a href="profile" class="nav-item active">
            <i class="fas fa-user"></i>
            <span>Profil</span>
        </a>
    </div>

    <script>
        // Auto move to next input
        const otpInputs = document.querySelectorAll('.otp-input');
        
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                if (this.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                
                // Sembunyikan pesan error saat pengguna mulai mengetik
                document.getElementById('otpError').style.display = 'none';
            });
            
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });
        
        // Countdown timer
        let timeLeft = 600; // 10 minutes in seconds
        const countdownElement = document.getElementById('countdown');
        
        function updateCountdown() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            
            countdownElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft > 0) {
                timeLeft--;
                setTimeout(updateCountdown, 1000);
            } else {
                countdownElement.textContent = "00:00";
                countdownElement.style.color = "var(--danger)";
            }
        }
        
        updateCountdown();
        
        // Resend OTP
        document.getElementById('resendLink').addEventListener('click', function(e) {
            e.preventDefault();
            
            if (timeLeft > 0) {
                const notification = document.getElementById('notification');
                notification.style.display = 'block';
                notification.innerHTML = '<i class="fas fa-exclamation-circle"></i> Tunggu hingga waktu habis untuk kirim ulang OTP!';
                notification.style.background = 'var(--danger)';
                
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
                return;
            }
            
            // Kirim request untuk mengirim ulang OTP
            fetch('resend-otp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reset countdown
                    timeLeft = 600;
                    updateCountdown();
                    
                    // Tampilkan notifikasi
                    const notification = document.getElementById('notification');
                    notification.style.display = 'block';
                    notification.innerHTML = '<i class="fas fa-check-circle"></i> OTP telah dikirim ulang!';
                    notification.style.background = 'var(--success)';
                    
                    setTimeout(() => {
                        notification.style.display = 'none';
                    }, 3000);
                } else {
                    const notification = document.getElementById('notification');
                    notification.style.display = 'block';
                    notification.innerHTML = '<i class="fas fa-exclamation-circle"></i> Gagal mengirim ulang OTP!';
                    notification.style.background = 'var(--danger)';
                    
                    setTimeout(() => {
                        notification.style.display = 'none';
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const notification = document.getElementById('notification');
                notification.style.display = 'block';
                notification.innerHTML = '<i class="fas fa-exclamation-circle"></i> Terjadi kesalahan!';
                notification.style.background = 'var(--danger)';
                
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            });
        });
        
        // Handle form submission
        document.getElementById('otpForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Gabungkan semua input OTP menjadi satu string
            const otpCode = Array.from(otpInputs).map(input => input.value).join('');
            
            // Validasi sederhana
            if (otpCode.length !== 6 || !/^\d{6}$/.test(otpCode)) {
                document.getElementById('otpError').style.display = 'block';
                return;
            }
            
            // Buat input tersembunyi dengan kode OTP lengkap
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'otp_code';
            hiddenInput.value = otpCode;
            this.appendChild(hiddenInput);
            
            // Submit form
            this.submit();
        });
    </script>
</body>
</html>