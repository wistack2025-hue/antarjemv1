<?php
include'config.php';
ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Tambahkan header untuk prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['hotel_id'])) {
    header("Location: login?error=not_logged_in");
    exit();
} else {
    // Ambil data dari session
    $hotel_id = $_SESSION['hotel_id'];
    $hotel_uuid = $_SESSION['hotel_uuid'];
    $hotel_username = $_SESSION['hotel_username'];
    $hotel_name = $_SESSION['hotel_name'];
     $alamat = $_SESSION['hotel_alamat'];
     $kode_hotel = $_SESSION['kode_hotel']
    ?>
  
    
  <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antarjemput.id</title>
        <link rel="icon" href="logoaj1.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
   <?php
   include'nav.php';
   ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h1>Dashboard</h1>
                   
                </div>
                <div class="user-menu">
             
 <div class="user-profile">
<?php
// Ambil kode_hotel dari parameter (contoh dari URL)


// Query untuk mengambil data hotel
$sql = "SELECT img FROM ajhotels WHERE kode_hotel = '$kode_hotel'";
$result = mysqli_query($conn, $sql);

// Base URL untuk gambar
$base_url = "https://antarjemput.id/hotel/uploads/";
$default_image = "https://antarjemput.id/hotel/uploads/dafault-hotel.jpg"; // Ganti dengan path gambar default Anda

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $gambar = $row['img'];
    
    // Jika ada gambar, tampilkan gambar
    if (!empty($gambar)) {
        echo '<img src="' . $base_url . $gambar . '" alt="Hotel" class="user-avatar">';
    } else {
        // Jika tidak ada gambar, tampilkan gambar default
        echo '<img src="' . $default_image . '" alt="Default Hotel" class="user-avatar">';
    }
} else {
    // Jika hotel tidak ditemukan, tampilkan gambar default
    echo '<img src="' . $default_image . '" alt="Default Hotel" class="user-avatar">';
}
?>

                        <div class="user-details">
                            <div class="name"><?=  $hotel_username ?></div>
                            <div class="role">Username</div>
                        </div>
                        <div class="user-dropdown">
                            <ul>
                                <li><a href="profil"><i class="fas fa-user-edit"></i> Edit Profil</a></li>
                                <li><a href="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">

                <!-- Header Section -->
              <?php
              include'content.php';
              ?>
            </div>
        </div>
        
        <!-- Mobile Toggle Button -->
        <div class="mobile-toggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable with enhanced pagination
            $('#ordersTable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 20, -1], [5, 10, 20, 'Semua']],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    },
                    emptyTable: "Tidak ada data yang tersedia",
                    zeroRecords: "Tidak ada data yang cocok dengan pencarian"
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
            });
            
            // Initialize Select2
            $('.room-type-select').select2({
                placeholder: "Pilih tipe kamar",
                allowClear: true,
                width: '100%'
            });
            
            $('.facilities-select').select2({
                placeholder: "Pilih fasilitas tambahan",
                allowClear: true,
                width: '100%'
            });
            
            // Toggle sidebar with icon rotation
            $('.toggle-sidebar, .mobile-toggle').click(function() {
                $('.sidebar').toggleClass('sidebar-collapsed');
                $('.main-content').toggleClass('main-content-expanded');
                
                // Update mobile toggle icon
                if ($('.sidebar').hasClass('sidebar-collapsed')) {
                    $('.mobile-toggle i').removeClass('fa-bars').addClass('fa-times');
                } else {
                    $('.mobile-toggle i').removeClass('fa-times').addClass('fa-bars');
                }
            });
            
            // Toggle user dropdown
            $('.user-profile').click(function(e) {
                e.stopPropagation();
                $('.user-dropdown').toggleClass('active');
            });
            
            // Close dropdown when clicking outside
            $(document).click(function(e) {
                if (!$(e.target).closest('.user-profile').length) {
                    $('.user-dropdown').removeClass('active');
                }
            });
            
            // Form submission
            $('#reservationForm').on('submit', function(e) {
                e.preventDefault();
                alert('Reservasi berhasil disimpan!');
            });
        });
    </script>
</body>
</html>
    <?php
    ob_end_flush();
}
?>