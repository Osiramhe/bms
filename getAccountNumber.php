<?php
// process.php

if (isset($_POST['data'])) {
    // Process the received data
    $receivedData = $_POST['data'];
    include 'crypto-js.js'; // Include CryptoJS library

    $burl = 'https://api.binance.com';
    $endPoint = '/sapi/v1/c2c/orderMatch/getUserOrderDetail';
    $dataQueryString = 'recvWindow=20000&timestamp=' . time();
    
    $keys = [
        'akey' => 'YOUR_BINANCE_API_KEY',
        'skey' => 'YOUR_BINANCE_SECRET_KEY'
    ];
    
    $adOrderNo = ''.$receivedData; // Replace with the actual adOrderNo value
    
    $signature = hash_hmac('sha256', $dataQueryString, $keys['skey']);
    
    $ch = curl_init();
    
    $headers = [
        'X-MBX-APIKEY: 'YOUR_KUDA_API_KEY'akey'],
        'clientType: Personal',
        'x-user-id: YOUR_BINANCE_USER_ID',
        'Content-Type: application/json'
    ];
    
    $data = json_encode([
        'adOrderNo' => $adOrderNo
    ]);
    
    curl_setopt($ch, CURLOPT_URL, $burl . $endPoint . '?' . $dataQueryString . '&signature=' . $signature);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    
    if ($response === false) {
        echo 'cURL Error: ' . curl_error($ch);
    } else {
        echo $response;
    }
    
    curl_close($ch);

} else {
    // Data was not received
    echo json_encode(['success' => false]);
}
?>
