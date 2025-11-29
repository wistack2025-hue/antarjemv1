<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antarjemput.id - Solusi Transportasi Hotel Terintegrasi</title>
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

        .logo img {
            height: 40px;
            width: auto;
            margin-right: 10px;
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

        .hamburger {
            display: none;
            background: none;
            border: none;
            font-size: 28px;
            color: var(--primary);
            cursor: pointer;
            padding: 12px;
            transition: color 0.3s ease, transform 0.3s ease;
            z-index: 1100;
            line-height: 1;
        }

        .hamburger:hover, .hamburger:focus {
            color: var(--primary-dark);
            transform: scale(1.1);
            outline: none;
        }

        .hamburger.active i::before {
            content: '\f00d';
        }

        .nav-container {
            display: flex;
            align-items: center;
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

        .auth-buttons {
            display: flex;
            align-items: center;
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
            margin-right: 15px;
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

        @media (max-width: 768px) {
            .hamburger {
                display: block;
            }

            .nav-container {
                display: none;
                position: fixed;
                top: 0;
                right: -100%;
                width: 80%;
                max-width: 300px;
                height: 100vh;
                background-color: var(--secondary);
                flex-direction: column;
                padding: 60px 20px 20px;
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
                transition: right 0.3s ease-in-out;
                z-index: 1000;
            }

            .nav-container.active {
                display: flex;
                right: 0;
            }

            nav ul {
                flex-direction: column;
                align-items: flex-start;
                width: 100%;
                margin-bottom: 20px;
            }

            nav ul li {
                margin: 10px 0;
                width: 100%;
            }

            nav ul li a {
                display: block;
                padding: 12px 15px;
                font-size: 1.2rem;
                color: var(--dark);
                border-radius: 4px;
                transition: background-color 0.3s;
            }

            nav ul li a:hover {
                background-color: var(--secondary-light);
            }

            .auth-buttons {
                display: block;
                width: 100%;
            }

            .auth-buttons a {
                display: block;
                width: 100%;
                text-align: center;
                padding: 12px 15px;
                font-size: 1.2rem;
                margin: 10px 0;
                border-radius: 4px;
            }

            .auth-buttons a.login {
                margin-right: 0;
            }
        }

        @media (max-width: 576px) {
            .hamburger {
                font-size: 24px;
                padding: 10px;
            }

            .nav-container {
                width: 90%;
                padding: 50px 15px 15px;
            }

            nav ul li a {
                font-size: 1.1rem;
            }

            .auth-buttons a {
                font-size: 1.1rem;
            }
        }

        .hero {
            padding: 100px 0 60px;
            background: linear-gradient(to right, var(--secondary) 60%, var(--secondary-dark) 40%);
            position: relative;
            overflow: hidden;
            z-index: 1;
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
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s, opacity 0.6s ease-out, transform 0.6s ease-out;
            opacity: 0;
            transform: translateY(30px);
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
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
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            transition: transform 0.3s;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .feature-icon i {
            color: var(--primary);
            font-size: 24px;
        }

        .feature-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .feature-card p {
            color: var(--gray);
            font-size: 0.95rem;
        }

        @media (max-width: 992px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 576px) {
            .features-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .feature-card {
                padding: 15px;
                min-height: 180px;
            }

            .feature-icon {
                width: 50px;
                height: 50px;
            }

            .feature-icon i {
                font-size: 20px;
            }

            .feature-card h3 {
                font-size: 1.1rem;
            }

            .feature-card p {
                font-size: 0.9rem;
            }

            .features {
                padding: 60px 0 80px;
            }

            .section-title h2 {
                font-size: 1.8rem;
            }

            .section-title p {
                font-size: 0.95rem;
            }
        }

        @media (hover: none) {
            .feature-card:hover {
                transform: none;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }

            .feature-icon:hover {
                transform: none;
            }
        }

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
            gap: 15px; /* Dikurangi dari 20px */
        }

        .solution-card {
            background-color: var(--secondary);
            padding: 15px; /* Dikurangi dari 20px */
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 250px; /* Dikurangi dari 300px */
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
            font-size: 1.4rem; /* Dikurangi dari 1.5rem */
            color: var(--primary);
            margin-bottom: 8px; /* Dikurangi dari 10px */
        }

        .solution-card p {
            color: var(--gray);
            margin-bottom: 10px; /* Dikurangi dari 15px */
            flex-grow: 1;
        }

        .solution-list {
            list-style: none;
            margin-bottom: 10px; /* Dikurangi dari 15px */
        }

        .solution-list li {
            margin-bottom: 5px; /* Dikurangi dari 8px */
            display: flex;
            align-items: center;
        }

        .solution-list li i {
            color: var(--primary);
            margin-right: 8px; /* Dikurangi dari 10px */
        }

        .solution-card a.btn {
            margin-top: 8px; /* Dikurangi dari 10px */
        }

        .solution-image {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px; /* Dikurangi dari 15px */
            margin-bottom: 10px; /* Dikurangi dari 20px */
        }

        .solution-image a {
            display: block;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .solution-image a:hover {
            transform: scale(1.03);
        }

        .solution-image img {
            width: 100%;
            max-width: 100%;
            height: auto;
            max-height: 120px; /* Dikurangi dari 150px */
            object-fit: contain;
            border-radius: 8px;
            display: block;
        }

        @media (max-width: 992px) {
            .solutions-grid {
                grid-template-columns: 1fr;
                gap: 10px; /* Dikurangi dari 15px */
            }

            .solution-image img {
                max-height: 100px; /* Dikurangi dari 120px */
            }
        }

        @media (max-width: 768px) {
            .solution-image img {
                max-height: 80px; /* Dikurangi dari 100px */
            }

            .solution-image {
                gap: 8px; /* Dikurangi dari 10px */
            }
        }

        @media (max-width: 576px) {
            .solution-card {
                padding: 12px; /* Dikurangi dari 15px */
                min-height: 220px; /* Dikurangi dari 250px */
            }

            .solution-card h3 {
                font-size: 1.2rem; /* Dikurangi dari 1.3rem */
                margin-bottom: 6px; /* Dikurangi dari 8px */
            }

            .solution-card p {
                font-size: 0.85rem; /* Dikurangi dari 0.9rem */
                margin-bottom: 8px; /* Dikurangi dari 10px */
            }

            .solution-list {
                margin-bottom: 8px; /* Dikurangi dari 10px */
            }

            .solution-list li {
                margin-bottom: 4px; /* Dikurangi dari 6px */
            }

            .solution-image img {
                max-height: 70px; /* Dikurangi dari 80px */
            }
        }

        @media (max-width: 400px) {
            .solution-image img {
                max-height: 60px; /* Dikurangi dari 70px */
            }
        }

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

        .footer-info .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .footer-info img {
            height: 32px;
            width: auto;
            margin-right: 10px;
            vertical-align: middle;
        }

        .footer-info h3 {
            color: var(--primary);
            font-size: 1.8rem;
            margin: 0;
            line-height: 1.2;
        }

        .footer-info h3 span {
            color: var(--dark);
        }

        .footer-info p {
            color: var(--gray);
            max-width: 350px;
            margin-bottom: 20px;
        }

        @media (max-width: 992px) {
            .footer-content {
                grid-template-columns: 1fr;
            }

            .footer-info img {
                height: 28px;
            }

            .footer-info h3 {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 576px) {
            .footer-info img {
                height: 24px;
            }

            .footer-info h3 {
                font-size: 1.4rem;
            }

            .footer-info p {
                font-size: 0.9rem;
            }

            .footer-info .logo-container {
                margin-bottom: 10px;
            }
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
            
            .footer-content {
                grid-template-columns: 1fr;
            }
            
            .contact-details {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 576px) {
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
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="logoaj1.png" alt="Logo Antarjemput.id">
                    <a href="" style="text-decoration: none;"><h1>antar<span>jemput</span>.id</h1></a>
                </div>
                <button class="hamburger" aria-label="Toggle menu" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="nav-container">
                    <nav>
                        <ul>
                            <li><a href="#hero">Beranda</a></li>
                            <li><a href="#layanankami">Untuk Hotel</a></li>
                            <li><a href="#layanankami">Jadi Driver</a></li>
                            <li><a href="#tentangkami">Tentang Kami</a>&nbsp;&nbsp;</li>
                        </ul>
                    </nav>
                    <div class="auth-buttons">
                        <a href="https://antarjemput.id/hotel/login" class="login">Hotel Masuk</a>
                        <a href="https://antarjemput.id/driver/login" class="register">Driver Masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="hero" id="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h2>Perjalanan Nyaman, Lebih Mudah Dari Sebelumnya</h2>
                    <p>Solusi antar jemput berstandar hotel terintegrasi untuk bisnis Anda</p>
                    <div class="hero-buttons">
                        <a href="https://antarjemput.id/hotel/daftar" class="btn btn-primary">Daftar sebagai Hotel</a>
                        <a href="https://antarjemput.id/driver/daftar" class="btn btn-outline">Gabung sebagai Driver</a>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="hero-slide slide-1 active">
                        <img src="img/aj001.jpg" alt="Antarjemput Transportation">
                    </div>
                    <div class="hero-slide slide-2">
                        <img src="img/aj003.jpg" alt="Antarjemput Transportation">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Keunggulan</h2>
                <p>Mengapa memilih layanan antar jemput kami</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Efisiensi Maksimal</h3>
                    <p>Pemesanan cepat, penjemputan tepat waktu, dan pengelolaan yang terintegrasi</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Mitra Terpercaya</h3>
                    <p>Jaringan driver profesional dan hotel terpercaya di seluruh Indonesia</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Layanan Fleksibel</h3>
                    <p>Antar jemput bandara, check in/out hotel, sesuai kebutuhan Anda</p>
                </div>
            </div>
        </div>
    </section>

    <section class="solutions" id="layanankami">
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
                    <a href="https://antarjemput.id/hotel/daftar" class="btn btn-primary">Daftar Segera sebagai Hotel</a>
                </div>
                <div class="solution-card">
                    <h3>Promosi Bisnis Anda</h3>
                    <p>Tingkatkan visibilitas bisnis Anda dengan beriklan bersama kami.</p>
                    <div class="solution-image">
                        <a href="https://rise-revolt.com" target="_blank">
                            <img src="rr4.jpg" alt="Rise Revolt promotional banner">
                        </a>
                        <a href="https://rancangrinakit.com" target="_blank">
                            <img src="rr3.jpg" alt="Rancang Rinakit promotional banner">
                        </a>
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
                    <a href="https://antarjemput.id/driver/daftar" class="btn btn-primary">Daftar Segera sebagai Driver</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-col footer-info">
                    <div class="logo-container">
                        <img src="logoaj1.png" alt="Logo Antarjemput.id">
                        <h3>antar<span>jemput</span>.id</h3>
                    </div>
                    <p>Solusi transportasi terintegrasi untuk hotel dan penyedia jasa antar jemput profesional.</p>
                </div>
                <div class="footer-col">
                    <h3 class="footer-title">Lokasi Kami</h3>
                    <p class="map-address">Grand Srikandi Mansion, Jl. Cemp. Blk. III No. 88, Buduk, Kec. Mengwi, Kabupaten Badung, Bali 80351</p>
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d250!2d115.1663774!3d-8.6102766!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2397441601a8d%3A0xa61aa29cfda7e8d4!2sRise%20x%20Revolt!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
                <div class="footer-col testimonial-section" id="tentangkami">
                    <h3 class="testimonial-title">Apa Kata Mitra Kami</h3>
                    <div class="testimonial-slider">
                        <div class="testimonial active">
                            <p>"Layanan antarjemput.id sangat membantu operasional hotel kami. Tamu merasa lebih nyaman dengan layanan transportasi yang terintegrasi."</p>
                            <p class="author">- Manager Hotel</p>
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
                <p class="copyright">© 2025 Antarjemput.id. Hak Cipta Dilindungi.</p>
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
        let heroSlideIndex = 0;
        const heroSlides = document.querySelectorAll('.hero-slide');

        function showHeroSlides() {
            heroSlides.forEach(slide => slide.classList.remove('active'));
            heroSlideIndex = (heroSlideIndex + 1) % heroSlides.length;
            heroSlides[heroSlideIndex].classList.add('active');
            setTimeout(showHeroSlides, 4000);
        }

        let testimonialIndex = 0;
        const testimonials = document.querySelectorAll('.testimonial');

        function showTestimonials() {
            testimonials.forEach(testimonial => testimonial.classList.remove('active'));
            testimonialIndex = (testimonialIndex + 1) % testimonials.length;
            testimonials[testimonialIndex].classList.add('active');
            setTimeout(showTestimonials, 5000);
        }

        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            header.classList.toggle('scrolled', window.scrollY > 50);
        });

        const hamburger = document.querySelector('.hamburger');
        const navContainer = document.querySelector('.nav-container');

        if (hamburger && navContainer) {
            hamburger.addEventListener('click', toggleMenu);
            hamburger.addEventListener('touchstart', (e) => {
                e.preventDefault();
                toggleMenu();
            });
            hamburger.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleMenu();
                }
            });

            function toggleMenu() {
                const isActive = navContainer.classList.toggle('active');
                hamburger.setAttribute('aria-expanded', isActive);
                hamburger.querySelector('i').className = isActive ? 'fas fa-times' : 'fas fa-bars';
            }

            document.addEventListener('click', (e) => {
                if (!navContainer.contains(e.target) && !hamburger.contains(e.target)) {
                    navContainer.classList.remove('active');
                    hamburger.setAttribute('aria-expanded', 'false');
                    hamburger.querySelector('i').className = 'fas fa-bars';
                }
            });

            document.querySelectorAll('nav ul li a, .auth-buttons a').forEach(link => {
                link.addEventListener('click', () => {
                    navContainer.classList.remove('active');
                    hamburger.setAttribute('aria-expanded', 'false');
                    hamburger.querySelector('i').className = 'fas fa-bars';
                });
            });
        }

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
                        document.querySelectorAll('.feature-card').forEach(card => card.classList.add('visible'));
                    }
                    if (section.classList.contains('solutions')) {
                        document.querySelector('.solutions .section-title').classList.add('visible');
                        document.querySelectorAll('.solution-card').forEach(card => card.classList.add('visible'));
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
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