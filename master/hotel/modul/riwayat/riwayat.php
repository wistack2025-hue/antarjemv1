<?php
session_start();
include 'koneksi.php';

// Validasi session
if (!isset($_SESSION['hotel_id']) || !isset($_SESSION['hotel_name'])) {
    echo '<div class="alert alert-danger">Error: Silakan login terlebih dahulu</div>';
    exit;
}

$hotel_id = $_SESSION['hotel_id'];
$hotel_name = $_SESSION['hotel_name'];
$kode_hotel = $_SESSION['kode_hotel'] ?? '';

// Query untuk mengambil data statistik RIWAYAT (is_active = 0)
$query = "
    SELECT 
        COUNT(*) AS total_pemesanan,
        SUM(harga_hotel) AS total_pendapatan,
        SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) AS order_selesai
    FROM ajorders 
    WHERE idhotel = $hotel_id AND is_active = 0
";

$result = $conn->query($query);
$stats = $result->fetch_assoc();

// Hitung komisi hotel (10% dari total pendapatan)
$komisi_hotel = $stats['total_pendapatan'] * 0.1;
?>

    



  
        <!-- Order Table -->
        <div class="order-management">
            <div class="section-header">
                <h2><i class="fas fa-history me-2"></i> Riwayat Order Sukses</h2>
            </div>
           
            <table id="ordersTable" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>Customer</th>
                        <th>Tanggal Pickup</th>
                        <th>Penjemputan</th>
                        <th>Pengantaran</th>
                        <th>Penumpang</th>
                        <th>Harga Hotel</th>
                        <th>Komisi Hotel</th>
                        <th>Status</th>

                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
    
            $sql = "SELECT 
                        o.*,
                        za.kabupaten AS kabupaten_asal,
                        za.kecamatan AS kecamatan_asal, 
                        za.desa AS desa_asal,
                        zt.kabupaten AS kabupaten_tujuan,
                        zt.kecamatan AS kecamatan_tujuan,
                        zt.desa AS desa_tujuan
                    FROM ajorders o
                    LEFT JOIN ajzonas za ON o.kode_zona_asal = za.kode_zona
                    LEFT JOIN ajzonas zt ON o.kode_zona_tujuan = zt.kode_zona
                    WHERE o.idhotel = ? AND o.is_active = 0
                    ORDER BY o.created_at DESC 
                    LIMIT 50";

                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $hotel_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        $counter = 1;
                        while ($row = $result->fetch_assoc()) {
                            $total_harga = $row['harga_hotel'];
                            $komisi_per_order = $total_harga * 0.1; // Calculate 10% commission per order
                            
                             $zona_asal_text = $row['kode_zona_asal'];
                    if (!empty($row['kabupaten_asal'])) $zona_asal_text .= " → " . $row['kabupaten_asal'];
                    if (!empty($row['kecamatan_asal'])) $zona_asal_text .= " → " . $row['kecamatan_asal'];
                    if (!empty($row['desa_asal'])) $zona_asal_text .= " → " . $row['desa_asal'];
                    
                    // Format zona tujuan
                    $zona_tujuan_text = $row['kode_zona_tujuan'];
                    if (!empty($row['kabupaten_tujuan'])) $zona_tujuan_text .= " → " . $row['kabupaten_tujuan'];
                    if (!empty($row['kecamatan_tujuan'])) $zona_tujuan_text .= " → " . $row['kecamatan_tujuan'];
                    if (!empty($row['desa_tujuan'])) $zona_tujuan_text .= " → " . $row['desa_tujuan'];
                    ?>
                            <tr>
                                <td data-label="No"><?php echo $counter; ?></td>
                                <td data-label="Kode Booking">
                                    <strong><?php echo htmlspecialchars($row['kode_booking']); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></small>
                                </td>
                                <td data-label="Nama Customer">
                                    <?php echo htmlspecialchars($row['nama_customer']); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['telepon_customer']); ?></small>
                                </td>
                                <td data-label="Tanggal Pickup">
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_pickup'])); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['waktu_pickup']); ?></small>
                                </td>
                          <td data-label="Penjemputan">
    <div class="rute-asal">
        <strong>🟢 PENJEMPUTAN</strong><br>
        <strong>Zona:</strong> <?php echo htmlspecialchars($zona_asal_text); ?><br>
        <strong>Lokasi:</strong> <?php echo htmlspecialchars($row['lokasi_asal']); ?><br>
        <strong>Alamat:</strong> <?php echo htmlspecialchars($row['alamat_asal']); ?>
    </div>
</td>

<td data-label="Pengantaran">
    <div class="rute-tujuan">
        <strong>🔴 PENGANTARAN</strong><br>
        <strong>Zona:</strong> <?php echo htmlspecialchars($zona_tujuan_text); ?><br>
        <strong>Lokasi:</strong> <?php echo htmlspecialchars($row['lokasi_tujuan']); ?><br>
        <strong>Alamat:</strong> <?php echo htmlspecialchars($row['alamat_tujuan']); ?>
    </div>
</td>
                                <td data-label="Penumpang">
                                    <?php echo htmlspecialchars($row['jumlah_penumpang']); ?> orang
                                </td>
                                <td data-label="Harga Hotel">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></td>
                                <td data-label="Komisi Hotel" class="komisi-hotel">Rp <?php echo number_format($komisi_per_order, 0, ',', '.'); ?></td>
                               <td data-label="Status">
    <div style="margin-bottom: 8px;">
        <strong>Order:</strong> 
        <?php
        $status_class = '';
        switch ($row['status_order']) {
            case 'Menunggu': $status_class = 'badge status-pending'; break;
            case 'Diterima': $status_class = 'badge status-accept'; break;
            case 'Dalam Perjalanan': $status_class = 'badge status-processing'; break;
            case 'Selesai': $status_class = 'badge status-completed'; break;
            case 'Dibatalkan': $status_class = 'badge status-cancelled'; break;
            default: $status_class = 'badge bg-secondary';
        }
        ?>
        <span class="<?php echo $status_class; ?>">
            <?php echo htmlspecialchars($row['status_order']); ?>
        </span>
    </div>
    
    <div>
        <strong>Bayar:</strong> 
        <?php
        $payment_class = '';
        switch ($row['status_pembayaran']) {
            case 'Pending': $payment_class = 'badge status-pending'; break;
            case 'Lunas': $payment_class = 'badge status-completed'; break;
            case 'Dibatalkan': $payment_class = 'badge status-cancelled'; break;
            default: $payment_class = 'badge bg-secondary';
        }
        ?>
        <span class="<?php echo $payment_class; ?>">
            <?php echo htmlspecialchars($row['status_pembayaran']); ?>
        </span>
    </div>
</td>
                
                                <td data-label="Perjalanan">
                                    <a href="riwayat-laporan?kode_booking=<?php echo $row['kode_booking']; ?>" class="action-btn btn-view" title="View">
                                        <i class="fas fa-eye"></i> Laporan
                                    </a>
                                </td>
                            </tr>
                    <?php
                            $counter++;
                        }
                    } else {
                        echo '<tr><td colspan="11" class="text-center">Belum ada riwayat order sukses</td></tr>';
                    }
                    
                    $stmt->close();
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>


    <!-- JavaScript Libraries -->


    <script>
    $(document).ready(function() {
        $('#ordersTable').DataTable({
            "pageLength": 10,
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "zeroRecords": "Tidak ada data yang cocok",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            },
            "order": [[0, 'asc']] // Urutkan berdasarkan nomor
        });
    });
    </script>
