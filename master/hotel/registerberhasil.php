<?php
// registerberhasil.php

// Mengambil data dari parameter URL
$kode_hotel = isset($_GET['kode']) ? htmlspecialchars($_GET['kode']) : '';
$nama_hotel = isset($_GET['nama']) ? htmlspecialchars($_GET['nama']) : '';
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
$telepon = isset($_GET['telepon']) ? htmlspecialchars($_GET['telepon']) : '';

// Jika tidak ada kode hotel, redirect ke halaman register
if (empty($kode_hotel)) {
    header('Location: register.html');
    exit;
}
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
        }

        .success-container {
            background-color: var(--secondary);
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 500px;
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
            margin: 10px 0;
        }

        .success-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,0,0,0.05) 0%, rgba(255,255,255,0.1) 100%);
            z-index: 0;
        }

        .success-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .success-icon {
            font-size: 64px;
            color: var(--success);
            margin-bottom: 20px;
        }

        .success-header {
            margin-bottom: 30px;
        }

        .success-header h2 {
            color: var(--primary);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .success-header p {
            color: var(--gray);
            font-size: 14px;
        }

        .success-details {
            margin-bottom: 20px;
            text-align: left;
            background-color: rgba(255, 0, 0, 0.03);
            padding: 20px;
            border-radius: 8px;
            border-left: 3px solid var(--primary-light);
        }

        .detail-item {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .detail-label {
            font-weight: 500;
            color: var(--dark);
            font-size: 14px;
            margin-bottom: 5px;
            flex: 1;
        }

        .detail-value {
            color: var(--gray);
            font-size: 14px;
            word-break: break-word;
            flex: 2;
            text-align: right;
        }

        .kode-hotel {
            background-color: rgba(46, 204, 113, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 18px;
            font-weight: bold;
            color: var(--success);
            text-align: center;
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
            text-decoration: none;
            margin-top: 15px;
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

        footer {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            color: var(--primary);
            font-size: 14px;
            margin-top: 10px;
        }

        /* Responsive */
        @media (max-width: 576px) {
            body {
                padding: 15px 12px;
                justify-content: flex-start;
            }
            
            .success-container {
                padding: 25px 20px;
                max-width: 100%;
                margin: 5px 0;
            }

            .success-header h2 {
                font-size: 20px;
            }

            .success-header p {
                font-size: 12px;
            }

            .detail-label, .detail-value {
                font-size: 13px;
            }

            .btn {
                padding: 10px 15px;
                font-size: 13px;
            }

            footer {
                padding: 8px 0;
                font-size: 12px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 12px 8px;
            }
            
            .success-container {
                padding: 20px 15px;
            }
            
            .detail-item {
                flex-direction: column;
            }
            
            .detail-value {
                text-align: left;
                margin-top: 5px;
            }
        }.whatsapp-status {
            margin: 15px 0;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
        }
        
        .whatsapp-success {
            background-color: rgba(37, 211, 102, 0.1);
            color: #25D366;
            border: 1px solid #25D366;
        }
        
        .whatsapp-error {
            background-color: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border: 1px solid #e74c3c;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-content">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="success-header">
                <h2>Pendaftaran Berhasil!</h2>
                <p>Akun Anda telah berhasil didaftarkan. Silakan login untuk mulai mengelola hotel Anda.</p>
            </div>
            
            <?php if ($whatsapp_sent === 'true'): ?>
            <div class="whatsapp-status whatsapp-success">
                <i class="fab fa-whatsapp"></i> Notifikasi WhatsApp telah dikirim ke nomor Anda.
            </div>
            <?php elseif ($whatsapp_sent === 'false'): ?>
            <div class="whatsapp-status whatsapp-error">
                <i class="fab fa-whatsapp"></i> Gagal mengirim notifikasi WhatsApp.
            </div>
            <?php endif; ?>
            
            <div class="kode-hotel">
                Kode Hotel: <strong><?php echo $kode_hotel; ?></strong>
            </div>
            
            <div class="success-details">
                <div class="detail-item">
                    <div class="detail-label">Nama Hotel</div>
                    <div class="detail-value"><?php echo $nama_hotel; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?php echo $email; ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Telepon</div>
                    <div class="detail-value"><?php echo $telepon; ?></div>
                </div>
            </div>
            
            <p><small>Simpan kode hotel ini untuk referensi Anda di masa mendatang.</small></p>
            
            <a href="login" class="btn"><i class="fas fa-sign-in-alt"></i> Kembali ke Login</a>
        </div>
    </div>
    <footer>
        <p>antarjemput.id All Rights Reserved</p>
    </footer>
</body>
</html>