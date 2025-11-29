<?php
// Assume $driver_nama and $driver_status are defined elsewhere
$driver_nama = isset($driver_nama) ? $driver_nama : "Driver"; // Fallback for testing
$driver_status = isset($driver_status) ? $driver_status : "Aktif"; // Fallback for testing

// Determine status class for styling
$status_class = ($driver_status === "Aktif") ? "status-aktif" : "";
?>

<style>
.orders-container.welcome-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap; /* Allows wrapping if content overflows on small screens */
}

.welcome-title {
    font-size: 24px;
    font-weight: 700;
    color: #2d3748;
    text-align: left;
}

.welcome-subtitle {
    font-size: 16px;
    color: #4a5568;
    font-weight: 500;
    text-align: left;
}

.welcome-subtitle.status-aktif {
    color: #38a169; /* Green color for "Aktif" status */
}

@media (max-width: 768px) {
    .orders-container.welcome-section {
        padding: 16px;
        margin-bottom: 16px;
        gap: 10px;
    }

    .welcome-title {
        font-size: 20px;
    }

    .welcome-subtitle {
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .orders-container.welcome-section {
        padding: 12px;
        flex-direction: column; /* Stack vertically on very small screens */
        align-items: flex-start;
    }

    .welcome-title {
        font-size: 18px;
    }

    .welcome-subtitle {
        font-size: 13px;
    }
}
</style>

<div class="orders-container welcome-section">
    <div class="welcome-title">Hi <?php echo htmlspecialchars($driver_nama); ?>,</div>
    <div class="welcome-subtitle <?php echo $status_class; ?>">Status: <?php echo htmlspecialchars($driver_status); ?></div>
</div><style>


.orders-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
    border-left: 4px solid #3182ce;
    transition: all 0.3s ease;
    position: relative;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f0f0f0;
}

.order-id {
    font-weight: 700;
    color: #2d3748;
    font-size: 16px;
    letter-spacing: 0.5px;
}

.pickup-datetime {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.pickup-date, .pickup-time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #4a5568;
    font-size: 14px;
    background-color: #f7fafc;
    padding: 8px 12px;
    border-radius: 6px;
}

.pickup-date i, .pickup-time i {
    color: #4a6cf7;
}

.order-info-compact {
    margin-bottom: 15px;
}

.info-row {
    display: flex;
    margin-bottom: 12px;
    align-items: flex-start;
}

.info-label {
    width: 140px;
    color: #4a5568;
    font-size: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}

.info-label i {
    width: 16px;
    color: #4a6cf7;
}

.info-value {
    flex: 1;
    color: #2d3748;
    font-size: 14px;
    word-break: break-word;
}

.order-price {
    font-weight: 700;
    color: #2d3748;
    font-size: 16px;
    margin: 15px 0;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 0;
    border-top: 1px dashed #e2e8f0;
    border-bottom: 1px dashed #e2e8f0;
}

.order-price i {
    color: #38a169;
}

.special-notes {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px;
    margin: 15px 0;
    border-left: 3px solid #d69e2e;
}

.notes-label {
    font-weight: 600;
    color: #4a5568;
    font-size: 14px;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.notes-label:before {
    content: "•";
    color: #d69e2e;
    font-size: 18px;
}

.notes-value {
    color: #2d3748;
    font-size: 14px;
    line-height: 1.5;
    padding-left: 12px;
}

.status-and-action {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
}

.order-status {
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.order-status i {
    font-size: 14px;
}

.status-pending {
    background-color: #fffaf0;
    color: #d69e2e;
    border: 1px solid #faf089;
}

.status-confirmed {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

.status-in-progress {
    background-color: #ebf8ff;
    color: #3182ce;
    border: 1px solid #90cdf4;
}

.status-completed {
    background-color: #e6fffa;
    color: #319795;
    border: 1px solid #81e6d9;
}

.status-cancelled {
    background-color: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fc8181;
}

.status-unknown {
    background-color: #f7fafc;
    color: #a0aec0;
    border: 1px solid #cbd5e0;
}

.accept-form {
    margin: 0;
}

.accept-button {
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #38a169;
    color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.accept-button:hover {
    background-color: #2f855a;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.order-location {
    padding: 30px 0;
    text-align: center;
}

.location-value {
    color: #a0aec0;
    font-size: 16px;
    font-style: italic;
}

.empty-state-icon {
    font-size: 48px;
    color: #e2e8f0;
    margin-bottom: 10px;
}

.badge-primary, .badge-success {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-primary {
    background-color: #ebf4ff;
    color: #4a6cf7;
    border: 1px solid #c3dafe;
}

.badge-success {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

@media (max-width: 768px) {
    .content {
        padding: 15px;
    }
    
    .orders-container {
        padding: 15px;
    }
    
    .order-card {
        padding: 15px;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .pickup-datetime {
        flex-direction: column;
        gap: 8px;
    }
    
    .info-row {
        flex-direction: column;
        gap: 4px;
    }
    
    .info-label {
        width: 100%;
    }
    
    .status-and-action {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .order-status {
        align-self: flex-start;
        text-align: center;
    }
    
    .accept-button {
        width: 100%;
        justify-content: center;
    }
}
</style>


           <?php


// Ambil kode_driver dari session atau parameter


// Query untuk menghitung total pendapatan
$query = "SELECT SUM(harga_driver) as total_pendapatan 
          FROM ajorders 
          WHERE kode_driver = '$driver_kode' AND status_order = 'Selesai'";
          
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
$total_pendapatan = $data['total_pendapatan'] ? number_format($data['total_pendapatan'], 0, ',', '.') : 0;
?>

<div class="earnings-card">
    <h4>Total Penghasilan</h4>
    <p>Rp <?php echo $total_pendapatan; ?></p>
</div>


    


