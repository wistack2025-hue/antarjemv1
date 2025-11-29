<?php
include 'config.php';
ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Tambahkan header untuk mencegah caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['driver_id'])) {
    header("Location: https://antarjemput.id/driver/login.php?error=not_logged_in");
    exit();
}

// Ambil data dari session
$driver_id = $_SESSION['driver_id'];
$driver_uuid = $_SESSION['driver_uuid'];
$driver_kode = $_SESSION['driver_kode'];
$driver_status = $_SESSION['driver_status'];
$driver_nama = $_SESSION['driver_nama'];
$nomor_unit = $_SESSION['nomor_unit'];

// Ambil akun_verifikasi dari tabel ajdrivers berdasarkan kode_driver
$stmt = $conn->prepare("SELECT akun_verifikasi FROM ajdrivers WHERE kode_driver = ?");
$stmt->bind_param("s", $driver_kode);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['akun_verifikasi'] = $row['akun_verifikasi']; // Simpan ke session
    $akun_verifikasi = $row['akun_verifikasi']; // Assign ke variabel
} else {
    // Log error jika data tidak ditemukan
    error_log("[" . date('Y-m-d H:i:s') . "] Gagal mengambil akun_verifikasi untuk kode_driver: $driver_kode\n", 3, "debug.log");
    $akun_verifikasi = null; // Default value jika tidak ditemukan
}
$stmt->close();

// Ambil data profil
$profil = null;
$stmt = $conn->prepare("SELECT * FROM ajprofil WHERE kode_driver = ?");
$stmt->bind_param("s", $driver_kode);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $profil = $result->fetch_assoc();
} else {
    // Log error jika profil tidak ditemukan
    error_log("[" . date('Y-m-d H:i:s') . "] Gagal mengambil profil untuk kode_driver: $driver_kode\n", 3, "debug.log");
}
$stmt->close();

// Ambil jumlah semua order dengan status 'Menunggu'
$pending_count = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as pending_count FROM ajorders WHERE status_order = 'Menunggu'");
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $pending_count = $row['pending_count'];
} else {
    // Log error jika query gagal
    error_log("[" . date('Y-m-d H:i:s') . "] Gagal mengambil pending_count untuk semua order Menunggu\n", 3, "debug.log");
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#ff0000">
    <meta name="description" content="Dashboard Driver Antarjemput.id">
       <title>Antarjemput.id</title>
        <link rel="icon" href="logoaj1.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="icon-192x192.png">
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
            overflow-x: hidden;
            -webkit-text-size-adjust: 100%;
            padding-bottom: 70px;
        }

        .app-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: relative;
        }

        .sidebar {
            width: 280px;
            background: var(--secondary);
            color: var(--dark);
            position: fixed;
            height: 100%;
            z-index: 1000;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            top: 0;
            left: 0;
            box-shadow: 2px 0 15px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            position: relative;
        }

        .close-sidebar {
            background: none;
            border: none;
            color: var(--dark);
            font-size: 20px;
            position: absolute;
            right: 15px;
            top: 15px;
            display: none;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo-icon {
            font-size: 28px;
            color: var(--primary);
            margin-right: 10px;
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

        .logo-text small {
            font-size: 12px;
            color: var(--gray);
            opacity: 0.8;
        }

        .nav-menu {
            list-style: none;
            padding: 15px 0;
            margin: 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-menu li a {
            display: flex;
            align-items: center;
            color: var(--dark);
            text-decoration: none;
            padding: 14px 25px;
            transition: all 0.3s;
        }

        .nav-menu li a:hover,
        .nav-menu li a.active {
            background-color: rgba(0,0,0,0.05);
            border-left: 4px solid var(--primary);
            color: var(--primary);
        }

        .nav-menu li a i {
            margin-right: 12px;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .driver-profile {
            padding: 20px;
            text-align: center;
            border-top: 1px solid rgba(0,0,0,0.1);
            background-color: rgba(0,0,0,0.1);
            flex-shrink: 0;
        }

        .driver-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            border: 3px solid var(--primary);
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .driver-name {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 16px;
            color: var(--dark);
        }

        .driver-vehicle {
            font-size: 12px;
            color: var(--gray);
            opacity: 0.8;
        }

        .main-content {
            flex: 1;
            width: 100%;
        }

        .top-bar {
            background: var(--secondary);
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .menu-toggle {
            background: none;
            border: none;
            color: var(--primary);
            font-size: 20px;
            margin-right: 10px;
        }

        .search-bar {
            position: relative;
            flex: 1;
            max-width: 200px;
        }

        .search-bar input {
            width: 100%;
            padding: 8px 15px 8px 35px;
            border: 1px solid var(--light-gray);
            border-radius: 20px;
            font-size: 14px;
            transition: all 0.3s;
            background-color: var(--secondary-light);
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--primary);
            background-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(255, 0, 0, 0.2);
        }

        .search-bar i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 14px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            margin-left: 10px;
        }

        .notification-icon {
            position: relative;
            margin-right: 15px;
            font-size: 18px;
            color: var(--dark);
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger);
            color: var(--secondary);
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .notification-badge.hidden {
            display: none;
        }

        .user-avatar-container {
            position: relative;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
            cursor: pointer;
        }

        .user-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--secondary);
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            min-width: 160px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: opacity 0.2s ease, visibility 0.2s ease, transform 0.2s ease;
        }

        .user-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: var(--dark);
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }

        .dropdown-item i {
            margin-right: 10px;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background-color: var(--secondary-light);
        }

        .promo-slider {
            position: relative;
            width: 100%;
            max-width: calc(100% - 20px);
            margin: 20px auto;
            height: 0;
            padding-bottom: 30%;
            overflow: hidden;
            border-radius: 10px;
            touch-action: pan-y;
        }

        .promo-slides {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            transition: transform 0.5s ease;
        }

        .promo-slide {
            flex: 0 0 100%;
            position: relative;
            height: 100%;
        }

        .promo-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .promo-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.1);
            z-index: 1;
        }

        .earnings-card {
            background: var(--secondary);
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin: 0 auto 20px;
            width: 100%;
            max-width: calc(100% - 20px);
            text-align: center;
            border: 1px solid var(--light-gray);
            border-left: 4px solid var(--primary);
        }

        .earnings-card h4 {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .earnings-card p {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
        }

        .orders-container {
            background: var(--secondary);
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin: 0 auto 20px;
            width: 100%;
            max-width: calc(100% - 20px);
            border: 1px solid var(--light-gray);
        }

        .section-header {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .order-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 20px;
            border-left: 4px solid #4a6cf7;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 0, 0, 0.2);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            align-items: center;
        }

        .order-id {
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
        }

        .order-time {
            font-size: 12px;
            color: var(--gray);
        }

        .order-location {
            padding-bottom: 8px;
            margin-bottom: 8px;
            border-bottom: 1px dashed var(--light-gray);
        }

        .order-location:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .location-label {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 3px;
        }

        .location-value {
            font-size: 14px;
            font-weight: 500;
        }

        .guest-name {
            padding-bottom: 8px;
            margin-bottom: 8px;
            border-bottom: 1px dashed var(--light-gray);
        }

        .guest-label {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 3px;
        }

        .guest-value {
            font-size: 14px;
            font-weight: 500;
            color: var(--dark);
        }

        .order-price {
            padding: 8px 0;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: var(--success);
            display: flex;
            align-items: center;
        }

        .order-price i {
            margin-right: 6px;
            font-size: 14px;
        }

        .order-status {
            margin: 10px 0;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.15);
            color: #ffa000;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-accepted {
            background-color: rgba(46, 204, 113, 0.15);
            color: #27ae60;
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .status-completed {
            background-color: rgba(255, 0, 0, 0.15);
            color: var(--primary-dark);
            border: 1px solid rgba(255, 0, 0, 0.3);
        }

        .order-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        .action-btn {
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            flex: 1;
            justify-content: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .action-btn i {
            margin-right: 5px;
            font-size: 12px;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }

        .btn-accept {
            background-color: var(--success);
            color: var(--secondary);
        }

        .btn-reject {
            background-color: var(--danger);
            color: var(--secondary);
        }

        .btn-details {
            background-color: var(--primary);
            color: var(--secondary);
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--secondary);
            display: flex;
            justify-content: space-around;
            padding: 8px 0 10px;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 900;
            height: 60px;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--gray);
            font-size: 10px;
            padding: 5px 10px;
            flex: 1;
            max-width: 25%;
            transition: all 0.2s;
            position: relative;
        }

        .nav-item i {
            font-size: 20px;
            margin-bottom: 3px;
            transition: all 0.2s;
        }

        .nav-item span {
            font-size: 11px;
            font-weight: 500;
        }

        .nav-item.active {
            color: var(--primary);
            transform: translateY(-5px);
        }

        .nav-item.active i {
            transform: scale(1.1);
        }

        .nav-item.active::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 5px;
            height: 5px;
            background-color: var(--primary);
            border-radius: 50%;
        }

        .nav-item:active {
            transform: scale(0.95);
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }

        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .form-container {
            background: var(--secondary);
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin: 0 auto 20px;
            width: 100%;
            max-width: calc(100% - 20px);
        }

        .form-container#ubah-profil,
        .form-container:has(.section-title:where(:nth-child(1))) {
            border: 1px solid var(--light-gray);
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

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--light-gray);
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: var(--primary);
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

        .form-group input:not(#telepon) {
            padding: 12px 15px;
        }

        .error {
            display: none;
            font-size: 0.9rem;
            color: var(--danger);
            margin-top: 8px;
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

        @media (min-width: 480px) {
            .search-bar {
                max-width: 250px;
            }
        }

        @media (min-width: 768px) {
            .app-container {
                flex-direction: row;
            }

            .sidebar {
                transform: translateX(0);
                position: relative;
            }

            .content {
                padding: 15px;
            }

            .close-sidebar {
                display: none;
            }

            .menu-toggle {
                display: none;
            }

            .sidebar-overlay {
                display: none;
            }

            .bottom-nav {
                display: none;
            }

            .promo-slider {
                margin-top: 0;
                margin-bottom: 15px;
                padding-bottom: 20%;
            }

            .earnings-card {
                padding: 15px;
            }

            .user-dropdown {
                right: 10px;
            }

            .top-bar {
                padding: 0 15px;
            }

            body {
                padding-bottom: 0;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 250px;
            }

            .promo-slider {
                padding-bottom: 40%;
            }

            .earnings-card h4 {
                font-size: 14px;
            }

            .earnings-card p {
                font-size: 16px;
            }

            .section-title {
                font-size: 14px;
            }

            .order-card {
                padding: 12px;
            }

            .bottom-nav {
                height: 50px;
            }

            .nav-item {
                font-size: 9px;
            }

            .nav-item i {
                font-size: 18px;
            }
        }

        /* Pull-to-Refresh Styles */
        .refresh-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px 0;
            z-index: 1000;
            pointer-events: none;
            opacity: 0;
            transform: translateY(-100%);
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .refresh-container.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .refresh-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--secondary);
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            color: var(--primary);
            transition: transform 0.3s ease;
        }

        .refresh-icon.rotating {
            animation: rotate 1s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Taruh di bagian atas body -->
    <div class="refresh-container" id="refreshContainer">
        <div class="refresh-icon" id="refreshIcon">
            <i class="fas fa-sync-alt"></i>
        </div>
    </div>

    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="logo-text">
                        <h2>antar<span>jemput</span>.id</h2>
                        <small><?php echo htmlspecialchars($driver_kode); ?></small><br>
                        <?php if ($akun_verifikasi === 'Terverifikasi'): ?>
                            <span style="
                                display: inline-block;
                                padding: 0.25em 0.5em;
                                font-size: 0.75rem;
                                font-weight: 600;
                                border-radius: 0.25rem;
                                background-color: #d4edda;  /* Soft green */
                                color: #155724;             /* Dark green text */
                            ">
                                ✅ Terverifikasi
                            </span>
                        <?php else: ?>
                            <span style="
                                display: inline-block;
                                padding: 0.25em 0.5em;
                                font-size: 0.75rem;
                                font-weight: 600;
                                border-radius: 0.25rem;
                                background-color: #e2e3e5;  /* Light grey */
                                color: #383d41;             /* Darker grey text */
                            ">
                                ❌ Belum Terverifikasi
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <button class="close-sidebar" id="closeSidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <ul class="nav-menu">
                <li><a href="dashboard" class="active"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="orders"><i class="fas fa-clipboard-list"></i> Order Proses</a></li>
                <li><a href="riwayat"><i class="fas fa-check-circle"></i> Order Sukses</a></li>
                <li><a href="verifikasi"><i class="fas fa-user-check"></i> Verifikasi Akun</a></li>
                <li><a href="penarikan"><i class="fas fa-wallet"></i> Penarikan Komisi</a></li>
            <li>
  <a href="logout" onclick="return confirm('Apakah Anda yakin mau keluar?')">
    <i class="fas fa-sign-out-alt"></i> Keluar
  </a>
</li>

            </ul>

            <div class="driver-profile">
                <?php if (!empty($profil['img'])): ?>
                    <img src="https://antarjemput.id/driver/uploads/profil/<?php echo htmlspecialchars($profil['img']); ?>" alt="Driver" class="driver-avatar">
                <?php else: ?>
                    <img src="https://antarjemput.id/driver/uploads/profil/default-avatar.jpg" alt="Default Avatar" class="driver-avatar">
                <?php endif; ?>
                <div class="driver-name"><?php echo htmlspecialchars($driver_nama); ?></div>
                <div class="driver-vehicle"><?php echo htmlspecialchars($nomor_unit); ?></div>
            </div>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-bar">
                    <!-- <input type="text" placeholder="Cari order...">
                    <i class="fas fa-search"></i> -->
                </div>
                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge <?php echo ($pending_count == 0) ? 'hidden' : ''; ?>"><?php echo htmlspecialchars($pending_count); ?></span>
                    </div>
                    <div class="user-avatar-container">
                        <?php if (!empty($profil['img'])): ?>
                            <img src="https://antarjemput.id/driver/uploads/profil/<?php echo htmlspecialchars($profil['img']); ?>" alt="User Profile" class="user-avatar" id="userAvatar">
                        <?php else: ?>
                            <img src="https://antarjemput.id/driver/uploads/profil/default-avatar.jpg" alt="Default Avatar" class="user-avatar" id="userAvatar">
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>

            <div class="content">
                <?php include 'content.php'; ?>
            </div>
        </div>

        <div class="bottom-nav">
            <a href="https://antarjemput.id/driver/profil" class="nav-item active">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </a>
            <a href="https://antarjemput.id/driver/referral" class="nav-item">
                <i class="fas fa-users"></i> 
                <span>Referral</span>
            </a>
            <a href="https://antarjemput.id/driver/bantuan" class="nav-item">
                <i class="fas fa-question-circle"></i>
                <span>Bantuan</span>
            </a>
            <a href="#" class="nav-item" id="bottomLogout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
        </div>
    </div>

    <script>
        // Register Service Worker
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('service-worker.js')
                    .then(registration => {
                        console.log('ServiceWorker registration successful');
                    })
                    .catch(err => {
                        console.log('ServiceWorker registration failed: ', err);
                    });
            });
        }

        // Toggle Sidebar for Mobile
        const menuToggle = document.getElementById('menuToggle');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (menuToggle && sidebar && sidebarOverlay) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.add('active');
                sidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            if (closeSidebar) {
                closeSidebar.addEventListener('click', () => {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                });
            }

            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }

        // Toggle User Dropdown
        const userAvatar = document.getElementById('userAvatar');
        const userDropdown = document.getElementById('userDropdown');

        if (userAvatar && userDropdown) {
            userAvatar.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('active');
            });

            document.addEventListener('click', (e) => {
                if (!userAvatar.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.remove('active');
                }
            });

            document.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    const href = item.getAttribute('href');
                    if (href === 'logout.php') {
                        if (confirm('Apakah Anda yakin ingin logout?')) {
                            window.location.href = 'https://antarjemput.id/driver/logout';
                        }
                    } else if (href === '#ubah-profil') {
                        document.querySelector('#ubah-profil').scrollIntoView({ behavior: 'smooth' });
                    } else if (href === '#password') {
                        alert('Membuka halaman ubah password');
                    }
                    userDropdown.classList.remove('active');
                });
            });
        }

        // Bottom Nav Active State
        const navItems = document.querySelectorAll('.bottom-nav .nav-item');
        if (navItems.length > 0) {
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    
                    if (href === 'logout') {
                        e.preventDefault();
                        if (confirm('Apakah Anda yakin ingin logout?')) {
                            window.location.href = 'https://antarjemput.id/driver/logout';
                        }
                    } else {
                        navItems.forEach(navItem => {
                            navItem.classList.remove('active');
                        });
                        this.classList.add('active');
                    }
                });
            });
        }

        const bottomLogout = document.getElementById('bottomLogout');
        if (bottomLogout) {
            bottomLogout.addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm('Apakah Anda yakin ingin logout?')) {
                    window.location.href = 'https://antarjemput.id/driver/logout';
                }
            });
        }

        // Promo Banner Slider
        const promoSlides = document.getElementById('promoSlides');
        if (promoSlides) {
            const promoSlidesItems = document.querySelectorAll('.promo-slide');
            const promoSlidesCount = promoSlidesItems.length;
            let currentPromoSlide = 0;
            let promoInterval;
            let isDragging = false;
            let startPos = 0;
            let currentTranslate = 0;
            let prevTranslate = 0;
            let animationID = 0;

            function goToPromoSlide(index) {
                if (index < 0) index = 0;
                if (index >= promoSlidesCount) index = promoSlidesCount - 1;
                currentPromoSlide = index;
                currentTranslate = -index * 100;
                prevTranslate = currentTranslate;
                promoSlides.style.transform = `translateX(${currentTranslate}%)`;
            }

            function startPromoInterval() {
                clearInterval(promoInterval);
                promoInterval = setInterval(() => {
                    currentPromoSlide = (currentPromoSlide + 1) % promoSlidesCount;
                    goToPromoSlide(currentPromoSlide);
                }, 5000);
            }

            document.addEventListener('DOMContentLoaded', () => {
                if (promoSlidesCount > 0) {
                    goToPromoSlide(0);
                    startPromoInterval();
                }
            });

            promoSlides.addEventListener('touchstart', touchStart, { passive: true });
            promoSlides.addEventListener('touchend', touchEnd);
            promoSlides.addEventListener('touchmove', touchMove, { passive: false });
            promoSlides.addEventListener('mousedown', touchStart);
            promoSlides.addEventListener('mouseup', touchEnd);
            promoSlides.addEventListener('mouseleave', touchEnd);
            promoSlides.addEventListener('mousemove', touchMove);
            promoSlides.addEventListener('dragstart', (e) => {
                e.preventDefault();
            });

            function touchStart(e) {
                if (e.type === 'touchstart') {
                    startPos = e.touches[0].clientX;
                } else {
                    startPos = e.clientX;
                    e.preventDefault();
                }
                isDragging = true;
                clearInterval(promoInterval);
                animationID = requestAnimationFrame(animation);
                promoSlides.style.transition = 'none';
            }

            function touchMove(e) {
                if (!isDragging) return;
                let currentPosition;
                if (e.type === 'touchmove') {
                    currentPosition = e.touches[0].clientX;
                } else {
                    currentPosition = e.clientX;
                }
                currentTranslate = prevTranslate + (currentPosition - startPos) / promoSlides.clientWidth * 100;
                const maxTranslate = 0;
                const minTranslate = -(promoSlidesCount - 1) * 100;
                if (currentTranslate > maxTranslate) currentTranslate = maxTranslate;
                if (currentTranslate < minTranslate) currentTranslate = minTranslate;
            }

            function touchEnd() {
                if (!isDragging) return;
                isDragging = false;
                cancelAnimationFrame(animationID);
                const movedBy = currentTranslate - prevTranslate;
                if (movedBy < -50 && currentPromoSlide < promoSlidesCount - 1) {
                    currentPromoSlide += 1;
                }
                if (movedBy > 50 && currentPromoSlide > 0) {
                    currentPromoSlide -= 1;
                }
                goToPromoSlide(currentPromoSlide);
                promoSlides.style.transition = 'transform 0.5s ease';
                startPromoInterval();
            }

            function animation() {
                promoSlides.style.transform = `translateX(${currentTranslate}%)`;
                if (isDragging) {
                    requestAnimationFrame(animation);
                }
            }

            promoSlides.addEventListener('mouseenter', () => {
                clearInterval(promoInterval);
            });

            promoSlides.addEventListener('mouseleave', () => {
                startPromoInterval();
            });
        }

        // Form Validation for Ubah Profil
        const profileForm = document.getElementById('profileForm');
        if (profileForm) {
            profileForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;

                const nama = document.getElementById('nama').value.trim();
                const namaError = document.getElementById('namaError');
                if (nama === '') {
                    namaError.style.display = 'block';
                    isValid = false;
                } else {
                    namaError.style.display = 'none';
                }

                const telepon = document.getElementById('telepon').value.replace(/\D/g, '');
                const teleponError = document.getElementById('teleponError');
                if (!/^(\d{10,15})$/.test(telepon) || (!telepon.startsWith('08') && !telepon.startsWith('628'))) {
                    teleponError.style.display = 'block';
                    isValid = false;
                } else {
                    teleponError.style.display = 'none';
                }

                if (isValid) {
                    let formattedPhone = telepon;
                    if (telepon.startsWith('0')) {
                        formattedPhone = '62' + telepon.substring(1);
                    } else if (!telepon.startsWith('62')) {
                        formattedPhone = '62' + telepon;
                    }
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'telepon';
                    hiddenInput.value = formattedPhone;
                    this.appendChild(hiddenInput);
                    setTimeout(() => {
                        alert('Profil berhasil diperbarui!');
                        this.submit();
                    }, 1500);
                }
            });

            // Real-time input validation
            const inputs = document.querySelectorAll('#profileForm input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const errorElement = document.getElementById(`${this.id}Error`);
                    if (errorElement) {
                        errorElement.style.display = 'none';
                    }
                    if (this.id === 'telepon') {
                        this.value = this.value.replace(/\D/g, '');
                    }
                });
            });
        }

        // Pull-to-Refresh Functionality
        const refreshContainer = document.getElementById('refreshContainer');
        const refreshIcon = document.getElementById('refreshIcon');

        if (refreshContainer && refreshIcon) {
            let startY = 0;
            let currentY = 0;
            let isDragging = false;
            let isRefreshing = false;
            const pullThreshold = 100; // Jarak tarikan minimum untuk memicu refresh (disesuaikan)

            // Event listeners untuk pull-to-refresh
            window.addEventListener('touchstart', handleTouchStart, { passive: true });
            window.addEventListener('touchmove', handleTouchMove, { passive: false });
            window.addEventListener('touchend', handleTouchEnd);

            function handleTouchStart(e) {
                if (isRefreshing || window.scrollY > 0) return; // Hanya aktifkan jika di atas halaman dan tidak sedang refresh
                startY = e.touches[0].clientY;
                isDragging = true;
                refreshContainer.style.transition = 'none'; // Nonaktifkan transisi selama dragging
            }

            function handleTouchMove(e) {
                if (!isDragging || isRefreshing) return;

                currentY = e.touches[0].clientY;
                const pullDistance = currentY - startY;

                // Hanya aktifkan jika menarik ke bawah
                if (pullDistance > 0) {
                    e.preventDefault(); // Cegah scroll default
                    const pullPercentage = Math.min(pullDistance / pullThreshold, 1);
                    
                    // Update posisi dan opasitas container
                    refreshContainer.style.transform = `translateY(${pullDistance - 60}px)`; // Offset agar ikon tidak terlalu tinggi
                    refreshContainer.style.opacity = pullPercentage;

                    // Tampilkan container jika ditarik cukup jauh
                    if (pullDistance > pullThreshold * 0.6) {
                        refreshContainer.classList.add('visible');
                    } else {
                        refreshContainer.classList.remove('visible');
                    }
                }
            }

            function handleTouchEnd() {
                if (!isDragging || isRefreshing) return;

                isDragging = false;
                const pullDistance = currentY - startY;

                // Jika ditarik cukup jauh, lakukan refresh
                if (pullDistance > pullThreshold) {
                    isRefreshing = true;
                    refreshContainer.classList.add('visible');
                    refreshIcon.classList.add('rotating');
                    refreshContainer.style.transform = `translateY(20px)`; // Posisi tetap saat refresh
                    refreshContainer.style.opacity = '1';
                    refreshContainer.style.transition = 'transform 0.3s ease, opacity 0.3s ease';

                    refreshData();
                } else {
                    // Reset ke posisi awal
                    resetRefreshContainer();
                }
            }

            function resetRefreshContainer() {
                refreshContainer.style.transform = 'translateY(-100%)';
                refreshContainer.style.opacity = '0';
                refreshContainer.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
                refreshContainer.classList.remove('visible');
                refreshIcon.classList.remove('rotating');
                isRefreshing = false;
            }

            function refreshData() {
                // Simulasi pengambilan data dari server (ganti dengan AJAX jika diperlukan)
                setTimeout(() => {
                    console.log('Data diperbarui');
                    showNotification('Data diperbarui');
                    resetRefreshContainer();
                }, 1500); // Simulasi delay 1.5 detik
            }

            function showNotification(message) {
                // Implementasi notifikasi (bisa diganti dengan toast notification)
                const notification = document.createElement('div');
                notification.style.position = 'fixed';
                notification.style.top = '20px';
                notification.style.left = '50%';
                notification.style.transform = 'translateX(-50%)';
                notification.style.background = 'var(--success)';
                notification.style.color = 'var(--secondary)';
                notification.style.padding = '10px 20px';
                notification.style.borderRadius = '5px';
                notification.style.zIndex = '2000';
                notification.textContent = message;
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.remove();
                }, 2000);
            }
        }
    </script>
</body>
</html>
<?php
ob_end_flush();
?>