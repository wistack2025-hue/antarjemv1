<?php
// whatsapp_notification.php

function getWhatsAppCredentials($conn) {
    $sql = "SELECT apiwa FROM ajapi_wa WHERE status = 'aktif' LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc()['apiwa'];
    }
    
    return false;
}

function sendWhatsAppToAllDrivers($conn, $order_data) {
    $apiKey = getWhatsAppCredentials($conn);
    
    if (!$apiKey) {
        return ['success' => 0, 'error' => 1, 'message' => 'API key tidak ditemukan'];
    }
    
    // Get active drivers
    $sql = "SELECT telepon, nama FROM ajdrivers WHERE status_akun = 'Aktif'";
    $result = $conn->query($sql);
    
    if (!$result || $result->num_rows === 0) {
        return ['success' => 0, 'error' => 1, 'message' => 'Tidak ada driver aktif'];
    }
    
    $success_count = 0;
    $error_count = 0;
    
    // Get zona info
    $zona_asal_info = getZonaInfo($conn, $order_data['kode_zona_asal']);
    $zona_tujuan_info = getZonaInfo($conn, $order_data['kode_zona_tujuan']);
    
    while ($driver = $result->fetch_assoc()) {
        $telepon = preg_replace('/[^0-9]/', '', $driver['telepon']);
        $nama_driver = $driver['nama'];
        
        if (!preg_match('/^(0|62)[0-9]{8,13}$/', $telepon)) {
            $error_count++;
            continue;
        }
        
        // Format message - SESUAI DENGAN STRUKTUR ORDER_DATA ANDA
        $message = "📱 *ORDER BARU ANTARJEMPUT.ID*\n\n";
        $message .= "Hai $nama_driver,\n\n";
        $message .= "📋 *Detail Order:*\n";
        $message .= "• Kode: *{$order_data['kode_booking']}*\n";
        $message .= "• Nama: {$order_data['nama_customer']}\n";
        $message .= "• Tanggal: " . date('d/m/Y', strtotime($order_data['tanggal_pickup'])) . "\n";
        $message .= "• Jam: {$order_data['waktu_pickup']}\n";
        $message .= "• Penumpang: {$order_data['jumlah_penumpang']} orang\n\n";
        
        $message .= "📍 *Penjemputan:*\n";
        $message .= "{$order_data['lokasi_asal']}\n";
        $message .= "{$order_data['alamat_asal']}\n";
        $message .= "Zona: {$zona_asal_info}\n\n";
        
        $message .= "🎯 *Tujuan:*\n";
        $message .= "{$order_data['lokasi_tujuan']}\n";
        $message .= "{$order_data['alamat_tujuan']}\n";
        $message .= "Zona: {$zona_tujuan_info}\n\n";
        
        if (!empty($order_data['catatan_khusus'])) {
            $message .= "📝 Catatan: {$order_data['catatan_khusus']}\n\n";
        }
        
        $message .= "💰 Harga Driver: Rp " . number_format($order_data['harga_driver'], 0, ',', '.') . "\n\n";
        $message .= "🚀 Segera login untuk mengambil order!\n";
        $message .= "https://antarjemput.id/driver";
        
        // Send WhatsApp
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://app.saungwa.com/api/create-message',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'appkey' => $apiKey,
                'authkey' => 's7HfEDAzPRIKMsuR5dHO2Gl7ijoXAERDjQlA10HjYBzBcsayGW',
                'to' => $telepon,
                'message' => $message
            ],
        ]);
        
        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        if ($http_code === 200) {
            $success_count++;
        } else {
            $error_count++;
        }
    }
    
    return [
        'success' => $success_count, 
        'error' => $error_count, 
        'message' => "Terkirim: $success_count, Gagal: $error_count"
    ];
}

function getZonaInfo($conn, $kode_zona) {
    $sql = "SELECT kabupaten, kecamatan FROM ajzonas WHERE kode_zona = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $kode_zona);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            return $data['kabupaten'] . ' - ' . $data['kecamatan'];
        }
        $stmt->close();
    }
    
    return 'Unknown';
}
?>