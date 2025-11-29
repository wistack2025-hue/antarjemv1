<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antarjemput.id - Solusi Transportasi Hotel Terintegrasi</title>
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
            background-color: var(--secondary);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Header Styles */
        header {
            background-color: var(--secondary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.4s ease;
        }

        header.scrolled {
            padding: 10px 0;
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo h1 {
            color: var(--primary);
            font-size: 24px;
            font-weight: 700;
        }

        .logo span {
            color: var(--dark);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        nav ul li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }

        nav ul li a:hover:after {
            width: 100%;
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        .auth-buttons a {
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .auth-buttons a.login {
            color: var(--primary);
            margin-right: 10px;
            border: 2px solid var(--primary);
        }

        .auth-buttons a.login:hover {
            background-color: var(--primary);
            color: var(--secondary);
        }

        .auth-buttons a.register {
            background-color: var(--primary);
            color: var(--secondary);
        }

        .auth-buttons a.register:hover {
            background-color: var(--primary-dark);
        }

        /* Hero Section */
        .hero {
            padding: 100px 0 60px;
            background: linear-gradient(to right, var(--secondary) 60%, var(--secondary-dark) 40%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255, 0, 0, 0.05);
            z-index: 0;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -150px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(255, 0, 0, 0.03);
            z-index: 0;
        }

        .hero-content {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-text {
            flex: 1;
            padding-right: 50px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        .hero-text.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-text h2 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--dark);
            line-height: 1.2;
        }

        .hero-text p {
            font-size: 1.1rem;
            color: var(--gray);
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .btn:after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: -100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn:hover:after {
            left: 100%;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--secondary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 0, 0, 0.2);
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 0, 0, 0.2);
        }

        .hero-image {
            flex: 1;
            height: 400px;
            max-height: 400px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            opacity: 0;
            transform: translateX(30px) rotate(2deg);
            transition: opacity 1s ease-out 0.3s, transform 1s ease-out 0.3s;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .hero-image.visible {
            opacity: 1;
            transform: translateX(0) rotate(0);
        }

        .hero-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            border-radius: 10px;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        /* Features Section */
        .features {
            padding: 80px 0 100px;
            background-color: var(--secondary-light);
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .section-title.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .section-title h2 {
            font-size: 2.2rem;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 20px;
        }

        .feature-card {
            background-color: var(--secondary);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s, opacity 0.6s ease-out, transform 0.6s ease-out;
            opacity: 0;
            transform: translateY(30px);
        }

        .feature-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .feature-card:nth-child(1) {
            transition-delay: 0.1s;
        }

        .feature-card:nth-child(2) {
            transition-delay: 0.2s;
        }

        .feature-card:nth-child(3) {
            transition-delay: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            background-color: rgba(255, 0, 0, 0.1);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: transform 0.3s;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .feature-icon i {
            color: var(--primary);
            font-size: 28px;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .feature-card p {
            color: var(--gray);
        }

        /* Solutions Section */
        .solutions {
            padding: 80px 0;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .solutions.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .solutions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 30px;
        }

        .solution-card {
            background-color: var(--secondary);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .solution-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .solution-card:nth-child(1) {
            transition-delay: 0.1s;
        }

        .solution-card:nth-child(2) {
            transition-delay: 0.2s;
        }

        .solution-card:nth-child(3) {
            transition-delay: 0.3s;
        }

        .solution-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .solution-card h3 {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .solution-card p {
            color: var(--gray);
            margin-bottom: 20px;
        }

        .solution-list {
            list-style: none;
            margin-bottom: 25px;
        }

        .solution-list li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .solution-list li i {
            color: var(--primary);
            margin-right: 10px;
        }

        .solution-image {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 20px;
        }

        .solution-image img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s;
        }

        .solution-card:hover .solution-image img {
            transform: scale(1.03);
        }

        /* Footer */
        footer {
            background-color: var(--secondary-dark);
            padding: 80px 0 30px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        footer.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 40px;
        }

        .footer-col {
            display: flex;
            flex-direction: column;
        }

        .footer-info {
            opacity: 0;
            transform: translateX(-30px);
            transition: opacity 0.8s ease-out 0.2s, transform 0.8s ease-out 0.2s;
        }

        footer.visible .footer-info {
            opacity: 1;
            transform: translateX(0);
        }

        .footer-info h3 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .footer-info h3 span {
            color: var(--dark);
        }

        .footer-info p {
            color: var(--gray);
            max-width: 350px;
            margin-bottom: 20px;
        }

        .footer-title {
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .map-container {
            height: 300px;
            border-radius: 10px;
            overflow: hidden;
            background-color: var(--light-gray);
            border: 2px solid var(--light-gray);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        .map-address {
            color: var(--gray);
            font-size: 1rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .copyright {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 20px;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out 0.4s, transform 0.8s ease-out 0.4s;
        }

        footer.visible .copyright {
            opacity: 1;
            transform: translateY(0);
        }

        .testimonial-section {
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateX(30px);
            transition: opacity 0.8s ease-out 0.3s, transform 0.8s ease-out 0.3s;
        }

        footer.visible .testimonial-section {
            opacity: 1;
            transform: translateX(0);
        }

        .testimonial-title {
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .testimonial-slider {
            background-color: var(--secondary);
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            position: relative;
            min-height: 180px;
            display: flex;
            align-items: center;
        }

        .testimonial {
            opacity: 0;
            position: absolute;
            transition: opacity 1s ease-in-out;
            width: calc(100% - 50px);
            text-align: center;
        }

        .testimonial.active {
            opacity: 1;
        }

        .testimonial p {
            font-style: italic;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .testimonial .author {
            font-weight: 600;
            color: var(--primary);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-top: 20px;
            border-top: 1px solid var(--light-gray);
        }

        .contact-social-container {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out 0.5s, transform 0.8s ease-out 0.5s;
        }

        footer.visible .contact-social-container {
            opacity: 1;
            transform: translateY(0);
        }

        .contact-info h4 {
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 1rem;
            text-align: left;
            font-weight: 500;
        }

        .follow-text {
            color: var(--dark);
            font-size: 1rem;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .social-links {
            display: flex;
            gap: 10px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background-color: var(--primary);
            color: var(--secondary);
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 16px;
        }

        .social-links a:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
        }

        .contact-details {
            display: flex;
            align-items: center;
            color: var(--gray);
        }

        .contact-details i {
            margin-right: 10px;
            color: var(--primary);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero-content {
                flex-direction: column;
            }
            
            .hero-text {
                padding-right: 0;
                margin-bottom: 40px;
                text-align: center;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .hero-image {
                height: 300px;
                width: 100%;
                max-width: 500px;
                margin: 0 auto;
                aspect-ratio: 16 / 9;
            }
            
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .solutions-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
            
            .contact-details {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
            }
            
            nav ul {
                margin: 20px 0;
            }
            
            .hero {
                padding: 80px 0 40px;
            }
            
            .hero-text h2 {
                font-size: 2.2rem;
            }
            
            .features {
                padding: 60px 0 80px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                margin-top: 15px;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .footer-bottom {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .contact-social-container {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .contact-info h4 {
                text-align: center;
            }
            
            .contact-details {
                justify-content: center;
            }
            
            .map-address {
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            
            nav ul li {
                margin: 10px 0;
            }
            
            .auth-buttons {
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            
            .auth-buttons a.login {
                margin-right: 0;
                margin-bottom: 10px;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .hero-text h2 {
                font-size: 1.8rem;
            }
            
            .hero-image {
                height: 200px;
                max-width: 100%;
                margin: 0 auto;
            }
            
            .contact-details div {
                white-space: normal;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>antar<span>jemput</span>.id</h1>
                </div>
                <nav>
                    <ul>
                        <li><a href="#hero">Beranda</a></li>
                        <li><a href="#">Untuk Hotel</a></li>
                        <li><a href="#">Jadi Driver</a></li>
                        <li><a href="#">Tentang Kami</a></li>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    <a href="#" class="login">Masuk</a>
                    <a href="#" class="register">Daftar</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h2>Perjalanan Nyaman, Lebih Mudah Dari Sebelumnya</h2>
                    <p>Solusi antar jemput berstandar hotel terintegrasi untuk bisnis Anda</p>
                    <div class="hero-buttons">
                        <a href="#" class="btn btn-primary">Daftar sebagai Hotel</a>
                        <a href="#" class="btn btn-outline">Gabung sebagai Driver</a>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="hero-slide slide-1 active">
                        <img src="img/h1.jpg" alt="Hotel Transportation 1">
                    </div>
                    <div class="hero-slide slide-2">
                        <img src="img/h2.jpg" alt="Hotel Transportation 2">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Keunggulan</h2>
                <p>Mengapa memilih layanan antar jemput kami</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Efisiensi Maksimal</h3>
                    <p>Pemesanan cepat, penjemputan tepat waktu, dan pengelolaan yang terintegrasi</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Mitra Terpercaya</h3>
                    <p>Jaringan driver profesional dan hotel terpercaya di seluruh Indonesia</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Layanan Fleksibel</h3>
                    <p>Antar jemput bandara, check in/out hotel, sesuai kebutuhan Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Solutions Section -->
    <section class="solutions">
        <div class="container">
            <div class="section-title">
                <h2>Layanan Kami</h2>
                <p>Mengapa memilih layanan antar jemput kami</p>
            </div>
            <div class="solutions-grid">
                <div class="solution-card">
                    <h3>Solusi Transportasi Hotel Mudah</h3>
                    <p>Optimalkan Layanan Tamu via Sistem Transportasi Terpercaya</p>
                    <ul class="solution-list">
                        <li><i class="fas fa-check-circle"></i> Manajemen transportasi yang efisien</li>
                        <li><i class="fas fa-check-circle"></i> Laporan dan analisis lengkap</li>
                        <li><i class="fas fa-check-circle"></i> Integrasi dengan sistem hotel</li>
                    </ul>
                    <a href="#" class="btn btn-primary">Daftar Segera sebagai Hotel</a>
                </div>
                <div class="solution-card">
                    <p>Promosikan Bisnis Anda Di Sini</p>
                    <div class="solution-image">
                        <img src="https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Hotel & Driver 1">
                        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Hotel & Driver 2">
                    </div>
                </div>
                <div class="solution-card">
                    <h3>Penghasilan Ekstra untuk Driver Mitra</h3>
                    <p>Bergabunglah dengan jaringan driver profesional dan dapatkan penghasilan tambahan.</p>
                    <ul class="solution-list">
                        <li><i class="fas fa-check-circle"></i> Pendapatan transparan</li>
                        <li><i class="fas fa-check-circle"></i> Dukungan komunitas</li>
                        <li><i class="fas fa-check-circle"></i> Rute efisien</li>
                    </ul>
                    <a href="#" class="btn btn-primary">Daftar Segera sebagai Driver</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col footer-info">
                    <h3>antar<span>jemput</span>.id</h3>
                    <p>Solusi transportasi terintegrasi untuk hotel dan penyedia jasa antar jemput profesional.</p>
                </div>
     
                <div class="footer-col testimonial-section">
                    <h3 class="testimonial-title">Apa Kata Mitra Kami</h3>
                    <div class="testimonial-slider">
                        <div class="testimonial active">
                            <p>"Layanan antarjemput.id sangat membantu operasional hotel kami. Tamu merasa lebih nyaman dengan layanan transportasi yang terintegrasi."</p>
                            <p class="author">- Manager Hotel Grand Luxury</p>
                        </div>
                        <div class="testimonial">
                            <p>"Sebagai driver, saya sangat terbantu dengan aplikasi ini. Penghasilan lebih terjamin dan rute yang diberikan sangat efisien."</p>
                            <p class="author">- Budi, Mitra Driver</p>
                        </div>
                        <div class="testimonial">
                            <p>"Sistem yang mudah digunakan dan responsif. Customer service juga sangat membantu ketika ada kendala."</p>
                            <p class="author">- Director Hotel Santika</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="copyright">© 2023 antarjemput.id. All rights reserved.</p>
                <div class="contact-social-container">
                    <div class="contact-info">
                        <h4>Kontak Kami</h4>
                        <div class="contact-details">
                            <div><i class="fas fa-phone"></i> 62989809890</div>
                        </div>
                    </div>
                    <div class="social-container">
                        <h4 class="follow-text">Ikuti Kami</h4>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Hero Slider
        let heroSlideIndex = 0;
        const heroSlides = document.querySelectorAll('.hero-slide');
        
        function showHeroSlides() {
            for (let i = 0; i < heroSlides.length; i++) {
                heroSlides[i].classList.remove('active');
            }
            
            heroSlideIndex++;
            if (heroSlideIndex > heroSlides.length) { heroSlideIndex = 1 }
            
            heroSlides[heroSlideIndex - 1].classList.add('active');
            setTimeout(showHeroSlides, 4000);
        }

        // Testimonial Slider
        let testimonialIndex = 0;
        const testimonials = document.querySelectorAll('.testimonial');
        
        function showTestimonials() {
            for (let i = 0; i < testimonials.length; i++) {
                testimonials[i].classList.remove('active');
            }
            
            testimonialIndex++;
            if (testimonialIndex > testimonials.length) { testimonialIndex = 1 }
            
            testimonials[testimonialIndex - 1].classList.add('active');
            setTimeout(showTestimonials, 5000);
        }

        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Scroll Animation for All Sections
        function handleScrollAnimations() {
            const sections = document.querySelectorAll('section, footer');
            const triggerPoint = window.innerHeight * 0.8;

            sections.forEach(section => {
                const sectionTop = section.getBoundingClientRect().top;
                if (sectionTop < triggerPoint) {
                    section.classList.add('visible');
                    
                    if (section.classList.contains('hero')) {
                        document.querySelector('.hero-text').classList.add('visible');
                        document.querySelector('.hero-image').classList.add('visible');
                    }
                    
                    if (section.classList.contains('features')) {
                        document.querySelector('.features .section-title').classList.add('visible');
                        const featureCards = document.querySelectorAll('.feature-card');
                        featureCards.forEach(card => {
                            card.classList.add('visible');
                        });
                    }
                    
                    if (section.classList.contains('solutions')) {
                        document.querySelector('.solutions .section-title').classList.add('visible');
                        const solutionCards = document.querySelectorAll('.solution-card');
                        solutionCards.forEach(card => {
                            card.classList.add('visible');
                        });
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            showHeroSlides();
            showTestimonials();
            
            document.querySelector('.hero-text').classList.add('visible');
            document.querySelector('.hero-image').classList.add('visible');
            
            window.addEventListener('scroll', handleScrollAnimations);
            setTimeout(handleScrollAnimations, 500);
        });
    </script>
</body>
</html>