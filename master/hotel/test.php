<?php
// test_api_key.php
echo "<h2>🔧 Test API Key & Akun SaungWA</h2>";

$api_key = '0413c593-bcdc-4cd9-aceb-ad480c15efc3';
$test_numbers = [
    "6285715593330",  // Kingkin
    "6281234567890"   // Test number
];

foreach ($test_numbers as $phone) {
    echo "<h3>🔧 Testing API Key untuk: $phone</h3>";
    
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://app.saungwa.com/api/create-message',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'appkey' => $api_key,
            'authkey' => 's7HfEDAzPRIKMsuR5dHO2Gl7ijoXAERDjQlA10HjYBzBcsayGW',
            'to' => $phone,
            'message' => 'Test API Key - ' . date('H:i:s'),
            'sandbox' => 'false'
        ]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/x-www-form-urlencoded',
        ],
    ]);

    $response = curl_exec($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    echo "📱 Phone: $phone<br>";
    echo "🔑 API Key: " . substr($api_key, 0, 8) . "..." . "<br>";
    echo "🌐 HTTP Code: $http_code<br>";
    echo "📨 Response: " . htmlspecialchars($response) . "<br>";
    
    // Parse JSON response
    $response_data = json_decode($response, true);
    if ($response_data) {
        echo "📋 Response JSON:<br>";
        echo "Status: " . ($response_data['status'] ?? 'N/A') . "<br>";
        echo "Message: " . ($response_data['message'] ?? 'N/A') . "<br>";
        echo "Error: " . ($response_data['error'] ?? 'N/A') . "<br>";
    }
    
    echo "<hr>";
}

echo "<h3>💡 Kemungkinan Masalah:</h3>";
echo "1. ❌ API Key expired/tidak valid<br>";
echo "2. ❌ Saldo habis<br>";
echo "3. ❌ Device tidak connected<br>";
echo "4. ❌ Nomor tidak terdaftar<br>";
echo "5. ❌ Akun tidak aktif<br>";
?>