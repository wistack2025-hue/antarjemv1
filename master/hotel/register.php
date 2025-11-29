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
            --whatsapp: #25D366;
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
        }

        .register-container {
            background-color: var(--secondary);
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 750px;
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
            margin: 10px 0;
        }

        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,0,0,0.05) 0%, rgba(255,255,255,0.1) 100%);
            z-index: 0;
        }

        .register-content {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 30px;
        }

        .form-section {
            flex: 1;
            padding: 0 10px;
        }

        .benefits-section {
            flex: 1.2;
            border-left: 1px solid rgba(255,0,0,0.1);
            padding: 0 10px 0 25px;
        }

        .register-header, .benefits-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .register-header h2, .benefits-header h2 {
            color: var(--primary);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .register-header p {
            color: var(--gray);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 15px;
            position: relative;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255,0,0,0.1);
            border-radius: 6px;
            font-size: 14px;
            color: var(--dark);
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
            outline: none;
        }

        /* Input group untuk telepon dengan icon WhatsApp */
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-group .form-control {
            padding-left: 45px; /* Space untuk icon */
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: var(--whatsapp);
            font-size: 18px;
            z-index: 2;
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
            margin-top: 10px;
        }

        .btn i {
            margin-right: 8px;
            font-size: 14px;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(255, 0, 0, 0.3);
        }

        .link {
            text-align: center;
            margin-top: 15px;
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

        .benefits-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
            font-size: 14px;
            color: var(--dark);
            background-color: rgba(255, 0, 0, 0.03);
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 3px solid var(--primary-light);
            transition: all 0.3s ease;
        }

        .benefit-item:hover {
            background-color: rgba(255, 0, 0, 0.07);
            transform: translateX(5px);
        }

        .benefit-item i {
            color: var(--primary);
            margin-right: 10px;
            font-size: 16px;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .benefit-item span {
            font-weight: 300;
            line-height: 1.5;
        }

        footer {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            color: var(--primary);
            font-size: 14px;
            margin-top: 10px;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
            display: none;
        }

        .alert-danger {
            background-color: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border-left: 3px solid #e74c3c;
        }

        .alert-success {
            background-color: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
            border-left: 3px solid #2ecc71;
        }

        /* Progress Bar Styles */
        .progress-container {
            width: 100%;
            height: 8px;
            background-color: #f0f0f0;
            border-radius: 4px;
            margin: 15px 0;
            overflow: hidden;
            display: none;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background-color: var(--primary);
            border-radius: 4px;
            transition: width 0.5s ease;
        }

        .progress-status {
            text-align: center;
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 10px;
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .register-content {
                flex-direction: column;
                gap: 20px;
            }

            .benefits-section {
                flex: 1;
                border-left: none;
                padding: 25px 15px 0;
                border-top: 1px solid rgba(255,0,0,0.1);
                margin-top: 25px;
            }

            .register-container {
                padding: 25px 20px;
                overflow: visible;
                max-width: 100%;
            }
            
            .register-header, .benefits-header {
                margin-bottom: 15px;
            }
            
            .benefits-header h2 {
                font-size: 22px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px 12px;
                justify-content: flex-start;
            }
            
            .register-container {
                padding: 25px 20px;
                margin: 5px 0;
                border-radius: 12px;
            }

            .form-section, .benefits-section {
                padding: 0 5px;
            }

            .register-header h2, .benefits-header h2 {
                font-size: 20px;
                margin-bottom: 8px;
            }

            .register-header p {
                font-size: 12px;
            }

            .form-control {
                padding: 12px 15px 12px 40px;
                font-size: 14px;
            }

            .input-icon {
                left: 12px;
                font-size: 16px;
            }

            .btn {
                padding: 12px 15px;
                font-size: 14px;
            }

            .benefit-item {
                font-size: 14px;
                line-height: 1.5;
                margin-bottom: 12px;
                padding: 10px 12px;
            }

            .benefit-item i {
                font-size: 15px;
                margin-right: 12px;
            }

            footer {
                padding: 10px 0;
                font-size: 12px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 12px 10px;
            }
            
            .register-container {
                padding: 20px 18px;
            }
            
            .benefits-section {
                padding: 20px 12px 0;
            }
            
            .benefit-item {
                font-size: 13px;
                padding: 8px 10px;
            }
            
            .benefit-item i {
                font-size: 14px;
                margin-right: 10px;
            }
        }          .form-logo {
            margin-bottom: 10px;
        }

        .form-logo h2 {
            color: var(--primary);
            font-size: 2rem;
            font-weight: 700;
        }

        .form-logo h2 span {
            color: var(--dark);
        } .form-logo img {
                height: 30px;
            }
            
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-content">
            <div class="form-section">
                <div class="register-header">
                           <div class="form-logo">
                               <a href="https://antarjemput.id" style="text-decoration: none;">     <img src="logoaj1.png" alt="Antarjemput.id Logo">
                    <h2>antar<span>jemput</span>.id</h2></a>
                </div>
                    <p>Daftar untuk mengelola hotel Anda</p>
                </div>
                
                <div id="alertBox" class="alert"></div>
                
                <!-- Progress Bar Elements -->
                <div id="progressStatus" class="progress-status">Mempersiapkan...</div>
                <div id="progressContainer" class="progress-container">
                    <div id="progressBar" class="progress-bar"></div>
                </div>
                
                <form id="registerForm">
                    <div class="form-group">
                        <label for="hotel-name" class="form-label">Nama Hotel</label>
                        <input type="text" id="hotel-name" name="nama_hotel" class="form-control" placeholder="Masukkan nama hotel" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone" class="form-label">Telepon</label>
                        <div class="input-group">
                            <i class="fab fa-whatsapp input-icon"></i>
                            <input type="tel" id="phone" name="telepon" class="form-control" placeholder="Masukkan nomor telepon" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address" class="form-label">Alamat Hotel</label>
                        <textarea id="address" name="alamat" class="form-control" placeholder="Masukkan alamat lengkap hotel" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn"><i class="fas fa-user-plus"></i> Register</button>
                    <div class="link">
                        Sudah punya akun? <a href="login">Login di sini</a>
                    </div>
                </form>
            </div>
            <div class="benefits-section">
                <div class="benefits-header">
                    <h2>Keuntungan Bergabung Dengan Kami</h2>
                </div>
                <ul class="benefits-list">
                    <li class="benefit-item">
                        <i class="fas fa-cogs"></i>
                        <span>Manajemen hotel yang efisien dan terintegrasi</span>
                    </li>
                    <li class="benefit-item">
                        <i class="fas fa-eye"></i>
                        <span>Tingkatkan visibilitas hotel Anda secara online</span>
                    </li>
                    <li class="benefit-item">
                        <i class="fas fa-headset"></i>
                        <span>Dukungan pelanggan 24/7 untuk kebutuhan Anda</span>
                    </li>
                    <li class="benefit-item">
                        <i class="fas fa-star"></i>
                        <span>Akses fitur eksklusif untuk pertumbuhan bisnis</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <footer>
        <p>antarjemput.id All Rights Reserved</p>
    </footer>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validasi sederhana
            const namaHotel = document.getElementById('hotel-name').value;
            const email = document.getElementById('email').value;
            const telepon = document.getElementById('phone').value;
            const alamat = document.getElementById('address').value;
            
            if (!namaHotel || !email || !telepon || !alamat) {
                showAlert('Semua field harus diisi', 'danger');
                return;
            }
            
            // Tampilkan progress bar
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressStatus = document.getElementById('progressStatus');
            
            progressContainer.style.display = 'block';
            progressStatus.style.display = 'block';
            
            // Update progress: Validasi data (25%)
            updateProgress(25, 'Memvalidasi data...');
            
            // Kirim data ke server
            const formData = new FormData(this);
            
            // Update progress: Mengirim data (50%)
            setTimeout(() => {
                updateProgress(50, 'Mengirim data ke server...');
                
                fetch('registerinput.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update progress: Mengirim WhatsApp (75%)
                        updateProgress(75, 'Mengirim notifikasi WhatsApp...');
                        
                        let successMessage = 'Registrasi berhasil!';
                        if (data.whatsapp_sent) {
                            successMessage += ' Notifikasi WhatsApp telah dikirim.';
                        } else {
                            successMessage += ' Gagal mengirim notifikasi WhatsApp.';
                        }
                        successMessage += ' Mengalihkan...';
                        
                        // Update progress: Selesai (100%)
                        updateProgress(100, 'Pendaftaran berhasil! Mengalihkan...');
                        
                        showAlert(successMessage, 'success');
                        
                        // Redirect ke halaman berhasil dengan semua data
                        setTimeout(() => {
                            window.location.href = `registerberhasil?kode=${data.kode_hotel}&nama=${encodeURIComponent(data.nama_hotel)}&email=${encodeURIComponent(data.email)}&telepon=${encodeURIComponent(data.telepon)}`;
                        }, 2000);
                    } else {
                        showAlert(data.message || 'Terjadi kesalahan', 'danger');
                        hideProgress(); // Sembunyikan progress bar jika gagal
                    }
                })
                .catch(error => {
                    showAlert('Terjadi kesalahan jaringan', 'danger');
                    console.error('Error:', error);
                    hideProgress(); // Sembunyikan progress bar jika error
                });
            }, 800); // Delay kecil untuk memberikan efek visual
        });
        
        function updateProgress(percentage, message) {
            const progressBar = document.getElementById('progressBar');
            const progressStatus = document.getElementById('progressStatus');
            
            progressBar.style.width = percentage + '%';
            progressStatus.textContent = message;
        }
        
        function hideProgress() {
            const progressContainer = document.getElementById('progressContainer');
            const progressStatus = document.getElementById('progressStatus');
            
            progressContainer.style.display = 'none';
            progressStatus.style.display = 'none';
        }
        
        function showAlert(message, type) {
            const alertBox = document.getElementById('alertBox');
            alertBox.textContent = message;
            alertBox.className = type === 'success' ? 'alert alert-success' : 'alert alert-danger';
            alertBox.style.display = 'block';
            
            // Sembunyikan alert setelah 5 detik
            setTimeout(() => {
                alertBox.style.display = 'none';
            }, 5000);
        }
    </script>
</body>
</html>