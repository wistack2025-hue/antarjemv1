<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Driver - AntarJemputKu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #e74c3c;
            --primary-dark: #c0392b;
            --secondary: #2c3e50;
            --success: #e74c3c;
            --light: #ffffff;
            --cta-bright: #e74c3c;
            --testimonial-bright: #ff6b6b;
            --referral: #e74c3c;
            --background-light: #f8f9fa;
        }
        
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        body {
            background-color: var(--background-light);
            color: var(--secondary);
            line-height: 1.6;
            -webkit-overflow-scrolling: touch;
        }
        
        header {
            padding: 15px;
            position: sticky;
            top: 0;
            z-index: 100;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .logo i {
            color: var(--primary);
            margin-right: 10px;
            font-size: 24px;
        }
        
        .nav-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .hero {
            position: relative;
            color: white;
            padding: 30px 15px;
            text-align: center;
            min-height: 40vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(rgba(231, 76, 60, 0.8), rgba(192, 57, 43, 0.8));
        }
        
        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        
        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }
        
        .hero-slide.active {
            opacity: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero h1 {
            font-size: 1.8rem;
            margin-bottom: 12px;
        }
        
        .hero p {
            font-size: 1rem;
            margin-bottom: 15px;
        }
        
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: white;
            color: var(--primary);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s;
            min-width: 160px;
            text-align: center;
        }
        
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            background-color: var(--primary-dark);
            color: white;
        }
        
        .btn-secondary {
            background-color: transparent;
            border: 2px solid white;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: white;
            color: var(--primary);
        }
        
        .form-section {
            padding: 30px 15px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .section-title h2 {
            font-size: 1.5rem;
            color: var(--secondary);
            display: inline-block;
            padding-bottom: 8px;
            border-bottom: 3px solid var(--primary);
        }
        
        .form-box {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            padding: 20px;
            margin-bottom: 20px;
            max-width: 500px;
            margin: 0 auto 30px;
        }
        
        .form-box h3 {
            margin-bottom: 15px;
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-submit {
            width: 100%;
            padding: 12px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
        }
        
        .form-submit:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            background-color: var(--primary-dark);
        }
        
        .login-submit {
            background-color: var(--primary);
        }
        
        .switch-form {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        
        .referral-section {
            background-color: rgba(231, 76, 60, 0.1);
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid var(--referral);
        }
        
        .referral-section h4 {
            color: var(--referral);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .referral-section h4 i {
            font-size: 18px;
        }
        
        .referral-info {
            font-size: 13px;
            color: #666;
            margin-top: 8px;
        }
        
        .benefits {
            padding: 30px 15px;
            background-color: white;
        }
        
        .benefits-container {
            display: flex;
            overflow-x: auto;
            gap: 20px;
            padding: 10px 15px;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
            scrollbar-width: none;
        }
        
        .benefits-container::-webkit-scrollbar {
            display: none;
        }
        
        .benefit-card {
            background-color: var(--background-light);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            flex: 0 0 75%;
            max-width: 280px;
            scroll-snap-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border-top: 4px solid var(--primary);
        }
        
        .benefit-icon {
            width: 50px;
            height: 50px;
            background-color: rgba(231, 76, 60, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: var(--primary);
        }
        
        .benefit-card h3 {
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: var(--primary);
        }
        
        .benefit-card p {
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .testimonials {
            padding: 30px 15px;
            background: var(--testimonial-bright);
            color: white;
        }
        
        .testimonials-container {
            display: flex;
            overflow-x: auto;
            gap: 15px;
            padding: 10px 15px;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
            scrollbar-width: none;
        }
        
        .testimonials-container::-webkit-scrollbar {
            display: none;
        }
        
        .testimonial-card {
            background-color: rgba(255,255,255,0.9);
            border-radius: 10px;
            padding: 20px;
            flex: 0 0 80%;
            max-width: 300px;
            scroll-snap-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
            color: var(--secondary);
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            margin-top: 15px;
        }
        
        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
            border: 2px solid var(--primary);
        }
        
        .faq {
            padding: 30px 15px;
            background-color: var(--background-light);
        }
        
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .faq-item {
            margin-bottom: 10px;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            background-color: white;
        }
        
        .faq-question {
            background-color: white;
            padding: 12px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s;
            color: var(--primary);
        }
        
        .faq-question:hover {
            background-color: #f1f5f9;
            color: var(--primary-dark);
        }
        
        .faq-question i {
            transition: transform 0.3s;
        }
        
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            background-color: #f8f9fa;
            padding: 0 12px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-in-out, padding 0.5s ease-in-out, opacity 0.5s ease-in-out;
            opacity: 0;
        }
        
        .faq-item.active .faq-answer {
            max-height: 300px;
            padding: 12px;
            opacity: 1;
        }
        
        .faq-answer p {
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .cta-section {
            background: var(--cta-bright);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        footer {
            background: var(--secondary);
            color: white;
            padding: 30px 15px 20px;
            text-align: center;
        }
        
        .footer-links {
            list-style: none;
            margin: 15px 0;
        }
        
        .footer-links li {
            margin-bottom: 8px;
        }
        
        .footer-links a {
            color: var(--light);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--primary);
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 15px 0;
        }
        
        .social-links a {
            color: white;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .social-links a:hover {
            color: var(--primary);
        }
        
        .footer-bottom {
            margin-top: 20px;
            font-size: 12px;
            opacity: 0.8;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        .delay-4 { animation-delay: 0.8s; }
        
        /* Text transition */
        .hero-title, .hero-subtitle {
            transition: opacity 0.5s ease-in-out;
        }
        
        .hero-slide.active ~ .hero-content .hero-title,
        .hero-slide.active ~ .hero-content .hero-subtitle {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero {
                min-height: 35vh;
                padding: 20px 15px;
            }
            
            .hero h1 {
                font-size: 1.5rem;
            }
            
            .hero p {
                font-size: 0.9rem;
            }
            
            .btn {
                font-size: 0.9rem;
                padding: 10px 20px;
                min-width: 140px;
            }
            
            .benefit-card, .testimonial-card {
                flex: 0 0 85%;
                max-width: 260px;
            }
        }
        
        .error-message {
            background-color: #ffebee;
            border: 1px solid #f44336;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
            color: #c62828;
        }

        .error-message p {
            margin: 5px 0;
        }
        
        /* PERBAIKAN NOTIFIKASI */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #e74c3c;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
        
        /* Progress bar untuk notifikasi */
        .notification-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            width: 100%;
            background-color: rgba(255,255,255,0.3);
            border-radius: 0 0 5px 5px;
            overflow: hidden;
        }
        
        .notification-progress-bar {
            height: 100%;
            width: 100%;
            background-color: rgba(255,255,255,0.7);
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

    <header>
        <div class="logo">
            <i class="fas fa-car"></i>
            AntarJemputKu
        </div>
        <a href="login" class="nav-link">Login Driver</a>
    </header>

    <section class="hero">
        <div class="hero-slider">
            <div class="hero-slide" 
                 style="background-image: url('https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=1000&q=80')" 
                 data-title="Jadi Driver AntarJemputKu Sekarang!" 
                 data-subtitle="Penghasilan fleksibel sesuai waktu Anda"></div>
            <div class="hero-slide" 
                 style="background-image: url('https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=1920&q=80')" 
                 data-title="Kerja Kapan Saja" 
                 data-subtitle="Anda yang menentukan jam kerja"></div>
            <div class="hero-slide" 
                 style="background-image: url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=1920&q=80')" 
                 data-title="Dapatkan Bonus Referral" 
                 data-subtitle="Dapatkan Rp 100.000 untuk setiap referral"></div>
        </div>
        <div class="hero-content">
            <h1 class="animate hero-title">Jadi Driver AntarJemputKu Sekarang!</h1>
            <p class="animate delay-1 hero-subtitle">Penghasilan fleksibel sesuai waktu Anda</p>
            <div class="hero-buttons animate delay-2">
                <a href="#register" class="btn">Daftar Sekarang</a>
                <a href="login" class="btn btn-secondary">Login Driver</a>
            </div>
        </div>
    </section>

    <section class="form-section" id="register">
        <div class="section-title">
            <h2>Bergabung Dengan Kami</h2>
        </div>
        
        <div class="form-box animate">
           <h3>Daftar Driver Baru</h3>
           <?php
           // Tampilkan error jika ada
           if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
               echo '<div class="error-message">';
               foreach ($_SESSION['errors'] as $error) {
                   echo '<p><i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($error) . '</p>';
               }
               echo '</div>';
               unset($_SESSION['errors']);
           }

           // Isi kembali form dengan data sebelumnya jika ada
           $form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
           unset($_SESSION['form_data']);
           ?>
           <form id="registerForm" action="proses" method="POST">
               <div class="form-group">
                   <label>Nama Lengkap</label>
                   <input type="text" name="nama" placeholder="Nama lengkap" value="<?php echo isset($form_data['nama']) ? htmlspecialchars($form_data['nama']) : ''; ?>" required>
               </div>
               <div class="form-group">
                   <label>Nomor WhatsApp</label>
                   <input type="text" name="telepon" placeholder="6281234567890" value="<?php echo isset($form_data['telepon']) ? htmlspecialchars($form_data['telepon']) : ''; ?>" required>
               </div>
               <div class="form-group">
                   <label>Jenis Kendaraan</label>
                   <input type="text" name="jenis_kendaraan" placeholder="Toyota Avanza / Honda Beat" value="<?php echo isset($form_data['jenis_kendaraan']) ? htmlspecialchars($form_data['jenis_kendaraan']) : ''; ?>" required>
               </div>
               <div class="form-group">
                   <label>Nomor Unit</label>
                   <input type="text" name="nomor_unit" placeholder="B 1234 ABC" value="<?php echo isset($form_data['nomor_unit']) ? htmlspecialchars($form_data['nomor_unit']) : ''; ?>" required>
               </div>
               
               <button type="submit" class="form-submit">
                   <i class="fas fa-user-plus"></i> Daftar Sekarang
               </button>
           </form>
            <div class="switch-form">
                Sudah punya akun? <a href="login">Login disini</a>
            </div>
        </div>
    </section>

    <section class="benefits" id="benefits">
        <div class="section-title">
            <h2>Keuntungan Bergabung</h2>
        </div>
        
        <div class="benefits-container">
            <div class="benefit-card animate">
                <div class="benefit-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3>Penghasilan Menarik</h3>
                <p>Dapatkan penghasilan hingga Rp 10 juta per bulan dengan sistem komisi yang kompetitif dan bonus kinerja.</p>
            </div>
            
            <div class="benefit-card animate delay-1">
                <div class="benefit-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Waktu Fleksibel</h3>
                <p>Anda bebas menentukan jam kerja sesuai kebutuhan. Tidak ada sistem shift yang mengikat.</p>
            </div>
            
            <div class="benefit-card animate delay-2">
                <div class="benefit-icon">
                    <i class="fas fa-gift"></i>
                </div>
                <h3>Bonus Referral</h3>
                <p>Dapatkan Rp 100.000 untuk setiap driver baru yang bergabung menggunakan kode referral Anda.</p>
            </div>
            
            <div class="benefit-card animate">
                <div class="benefit-icon">
                    <i class="fas fa-gas-pump"></i>
                </div>
                <h3>Bensin Gratis</h3>
                <p>Dapatkan voucher bensin senilai Rp 100.000 setiap minggu untuk driver aktif.</p>
            </div>
            
            <div class="benefit-card animate delay-1">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Asuransi Driver</h3>
                <p>Kami memberikan perlindungan asuransi kecelakaan selama bertugas sebagai driver kami.</p>
            </div>
            
            <div class="benefit-card animate delay-2">
                <div class="benefit-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Peluang Karir</h3>
                <p>Driver berprestasi berkesempatan menjadi team leader dengan penghasilan lebih tinggi.</p>
            </div>
        </div>
    </section>

    <section class="testimonials" id="testimonials">
        <div class="section-title">
            <h2>Kata Driver Kami</h2>
        </div>
        
        <div class="testimonials-container">
            <div class="testimonial-card animate">
                <p>"Dapat bonus referral Rp 500.000 bulan lalu dari 5 teman yang gabung. Mantap banget!"</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Budi" class="author-avatar">
                    <div>
                        <h4>Budi Santoso</h4>
                        <p>Driver sejak 2021</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate delay-1">
                <p>"Bisa atur waktu kerja sendiri itu impian banget. AntarJemputKu bikin semuanya mudah!"</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Dewi" class="author-avatar">
                    <div>
                        <h4>Dewi Lestari</h4>
                        <p>Driver sejak 2022</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate delay-2">
                <p>"Program referralnya menguntungkan sekali. Sudah dapat 7 driver dari teman-teman."</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/men/65.jpg" alt="Agus" class="author-avatar">
                    <div>
                        <h4>Agus Pratama</h4>
                        <p>Driver sejak 2023</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate delay-3">
                <p>"Voucher bensin mingguan bikin hemat banyak. Kerja jadi lebih semangat!"</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/women/27.jpg" alt="Siti" class="author-avatar">
                    <div>
                        <h4>Siti Aminah</h4>
                        <p>Driver sejak 2022</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate delay-4">
                <p>"Jadi team leader adalah targetku berikutnya. Peluang karir di sini beneran nyata!"</p>
                <div class="testimonial-author">
                    <img src="https://randomuser.me/api/portraits/men/19.jpg" alt="Rudi" class="author-avatar">
                    <div>
                        <h4>Rudi Hartono</h4>
                        <p>Driver sejak 2021</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faq" id="faq">
        <div class="section-title">
            <h2>FAQ</h2>
        </div>
        
        <div class="faq-container">
            <div class="faq-item animate">
                <div class="faq-question">
                    <span>Bagaimana cara mendaftar menjadi driver?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Isi formulir pendaftaran di atas dengan data lengkap dan valid. Setelah submit, tim kami akan menghubungi Anda via WhatsApp untuk proses verifikasi dan onboarding.</p>
                </div>
            </div>
            
            <div class="faq-item animate delay-1">
                <div class="faq-question">
                    <span>Bagaimana sistem referral bekerja?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Setiap driver mendapatkan kode referral unik. Jika ada driver baru mendaftar menggunakan kode Anda, Anda akan mendapatkan bonus Rp 100.000 setelah driver tersebut menyelesaikan 10 perjalanan pertama.</p>
                </div>
            </div>
            
            <div class="faq-item animate delay-2">
                <div class="faq-question">
                    <span>Persyaratan apa saja yang dibutuhkan?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>1. Memiliki SIM A/C masih berlaku<br>
                    2. Memiliki kendaraan pribadi (mobil/minivan) tahun 2010 ke atas<br>
                    3. Memiliki smartphone Android/iOS<br>
                    4. Bersedia mengikuti training singkat</p>
                </div>
            </div>
            
            <div class="faq-item animate">
                <div class="faq-question">
                    <span>Bagaimana sistem pembayarannya?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Pembayaran dilakukan setiap minggu via transfer bank. Anda akan mendapatkan 70% dari tarif perjalanan, ditambah bonus jika memenuhi target tertentu.</p>
                </div>
            </div>
            
            <div class="faq-item animate delay-1">
                <div class="faq-question">
                    <span>Apakah ada biaya pendaftaran?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Tidak ada biaya pendaftaran sama sekali. Semua proses dari pendaftaran sampai training diberikan gratis tanpa potongan apapun.</p>
                </div>
            </div>
            
            <div class="faq-item animate delay-2">
                <div class="faq-question">
                    <span>Berapa penghasilan yang bisa didapat?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Rata-rata driver aktif kami menghasilkan Rp 5-8 juta per bulan. Driver yang bekerja full-time bisa mencapai Rp 10-15 juta tergantung jam kerja dan performa.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <h1 class="animate">Siap Memulai?</h1>
        <a href="#register" class="btn" style="background-color: white; color: var(--primary);">Daftar Sekarang</a>
    </section>

    <footer>
        <h3>AntarJemputKu</h3>
        <p>Platform antar-jemput terpercaya di Indonesia</p>
        
        <ul class="footer-links">
            <li><a href="#register">Daftar Driver</a></li>
            <li><a href="#benefits">Keuntungan</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="login">Login Driver</a></li>
        </ul>
        
        <div class="social-links">
            <a href="#"><i class="fab fa-whatsapp"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2023 AntarJemputKu</p>
        </div>
    </footer>

    <script>
        // Hero Slider with dynamic text
        const slides = document.querySelectorAll('.hero-slide');
        const heroTitle = document.querySelector('.hero-title');
        const heroSubtitle = document.querySelector('.hero-subtitle');
        let currentSlide = 0;

        function showSlide(index) {
            // Update slide visibility
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });
            
            // Update text content
            const activeSlide = slides[index];
            heroTitle.textContent = activeSlide.dataset.title;
            heroSubtitle.textContent = activeSlide.dataset.subtitle;
            
            // Re-trigger animation
            heroTitle.classList.remove('animate');
            heroSubtitle.classList.remove('animate');
            void heroTitle.offsetWidth; // Trigger reflow
            void heroSubtitle.offsetWidth; // Trigger reflow
            heroTitle.classList.add('animate');
            heroSubtitle.classList.add('animate');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        // Initialize first slide
        showSlide(currentSlide);
        
        // Auto-rotate slides every 5 seconds
        setInterval(nextSlide, 5000);

        // Form Handling
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            // Biarkan form submit secara normal karena sudah ada action dan method
            // Hanya tambahkan validasi jika diperlukan
            const jenisKendaraan = document.querySelector('input[name="jenis_kendaraan"]');
            if (!jenisKendaraan.value) {
                e.preventDefault();
                showNotification('Silakan pilih jenis kendaraan', 'error');
                jenisKendaraan.focus();
            }
        });
        
        // FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                item.classList.toggle('active');
            });
        });
        
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 70,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Check URL for referral parameter
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const refCode = urlParams.get('ref');
            
            if (refCode) {
                document.getElementById('referralCode').value = refCode;
                
                // Scroll to form section
                setTimeout(() => {
                    document.getElementById('register').scrollIntoView({ 
                        behavior: 'smooth' 
                    });
                }, 500);
            }
            
            // Check URL parameters for notifications
            const urlParams2 = new URLSearchParams(window.location.search);
            const success = urlParams2.get('success');
            const error = urlParams2.get('error');
            
            if (success) {
                showNotification(decodeURIComponent(success), 'success');
            }
            
            if (error) {
                showNotification(decodeURIComponent(error), 'error');
            }
        });
        
        // FUNGSI NOTIFIKASI YANG DIPERBAIKI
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
            }, 5000);
        }
        
        function hideNotification() {
            const notification = document.getElementById('notification');
            notification.classList.remove('show');
        }
        
        // Contoh penggunaan:
        // showNotification('Pendaftaran berhasil!', 'success');
        // showNotification('Terjadi kesalahan pada server.', 'error');
        // showNotification('Informasi penting untuk Anda.', 'info');
    </script>
</body>
</html>