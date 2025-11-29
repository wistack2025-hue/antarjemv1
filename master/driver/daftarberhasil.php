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
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--secondary); /* Diubah menjadi putih */
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden !important;
        }

        /* Success Section */
        .success-section {
            padding: 80px 0;
            background: var(--secondary); /* Diubah menjadi putih */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-container {
            background-color: var(--secondary);
            padding: 40px;
            border-radius: 10px;


            max-width: 600px;
            width: 100%;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            text-align: center;
            overflow-x: hidden;
        }

        .success-container.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .success-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .success-logo {
            margin-bottom: 10px;
        }

        .success-logo h2 {
            color: var(--primary);
            font-size: 2rem;
            font-weight: 700;
        }

        .success-logo h2 span {
            color: var(--dark);
        }

        .success-title {
            font-size: 1.8rem;
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .success-icon {
            font-size: 80px;
            color: #4CAF50;
            margin: 20px 0;
        }

        .success-message {
            font-size: 1.1rem;
            margin-bottom: 30px;
            color: var(--dark);
        }

        .driver-code-container {
            background-color: var(--secondary-dark);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid var(--primary);
        }

        .driver-code-label {
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 10px;
        }

        .driver-code {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 2px;
            margin: 10px 0;
            padding: 10px;
            background-color: var(--secondary);
            border-radius: 6px;
            border: 2px dashed var(--primary-light);
        }

        .info-box {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
            border-left: 4px solid #4CAF50;
        }

        .info-box h3 {
            color: #2e7d32;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .info-box ul {
            padding-left: 20px;
            margin-bottom: 10px;
        }

        .info-box li {
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--secondary);
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 0, 0, 0.2);
        }

        .info-text {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 8px;
            line-height: 1.4;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .success-section {
                background: var(--secondary); /* Diubah menjadi putih */
                padding: 40px 0;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .success-container {
                padding: 30px;
                margin: 0 15px;
                max-width: 90%;
            }

            .success-logo h2 {
                font-size: 1.6rem;
            }

            .success-title {
                font-size: 1.5rem;
            }

            .success-icon {
                font-size: 60px;
            }

            .success-message {
                font-size: 1rem;
            }

            .driver-code {
                font-size: 1.5rem;
                padding: 8px;
            }

            .driver-code-container {
                padding: 15px;
            }

            .info-box {
                padding: 12px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .success-section {
                padding: 20px 0;
            }

            .success-container {
                padding: 20px;
                margin: 0 10px;
                max-width: 95%;
            }

            .success-logo h2 {
                font-size: 1.4rem;
            }

            .success-title {
                font-size: 1.3rem;
            }

            .success-icon {
                font-size: 50px;
                margin: 15px 0;
            }

            .success-message {
                font-size: 0.9rem;
            }

            .driver-code {
                font-size: 1.3rem;
                padding: 6px;
            }

            .driver-code-label {
                font-size: 0.9rem;
            }

            .info-box h3 {
                font-size: 1rem;
            }

            .info-box li {
                font-size: 0.8rem;
            }

            .btn {
                padding: 10px 15px;
                font-size: 0.85rem;
                gap: 8px;
            }

            .btn i {
                font-size: 0.9rem;
            }

            .info-text {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 400px) {
            .success-container {
                padding: 15px;
                margin: 0 5px;
                max-width: 98%;
            }

            .success-logo h2 {
                font-size: 1.2rem;
            }

            .success-title {
                font-size: 1.1rem;
            }

            .success-icon {
                font-size: 40px;
            }

            .success-message {
                font-size: 0.85rem;
            }

            .driver-code {
                font-size: 1.2rem;
                padding: 5px;
            }

            .driver-code-label {
                font-size: 0.85rem;
            }

            .info-box {
                padding: 10px;
            }

            .info-box h3 {
                font-size: 0.9rem;
            }

            .btn {
                padding: 8px 12px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Success Section -->
    <section class="success-section">
        <div class="success-container">
            <div class="success-header">
                <div class="success-logo">
                    <h2>antar<span>jemput</span>.id</h2>
                </div>
                <h3 class="success-title">Pendaftaran Berhasil!</h3>
            </div>
            
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            
            <div class="success-message">
                Selamat! Anda telah terdaftar sebagai mitra driver Antarjemput.id. Simpan kode driver Anda untuk login ke akun.
            </div>
            
            <div class="driver-code-container">
                <div class="driver-code-label">Kode Driver Anda:</div>
                <div class="driver-code"><?= isset($_GET['kode']) ? htmlspecialchars($_GET['kode']) : 'KODE1234'; ?></div>
                <p class="info-text">Simpan kode driver Anda!</p>
            </div>
            
            <div class="info-box">
                <h3><i class="fas fa-info-circle"></i> Informasi Penting:</h3>
                <ul>
                    <li>Kode driver telah dikirim ke WhatsApp Anda</li>
                    <li>Login menggunakan nomor WhatsApp dan password</li>
                    <li>Hubungi admin jika mengalami kendala pendaftaran</li>
                </ul>
            </div>
            
            <div class="action-buttons">
                <a href="login" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
                </a>
            </div>
        </div>
    </section>

    <script>
        // Scroll Animation
        document.addEventListener('DOMContentLoaded', function() {
            const successContainer = document.querySelector('.success-container');
            successContainer.classList.add('visible');
        });
    </script>
</body>
</html>