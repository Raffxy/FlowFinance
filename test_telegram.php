<?php
require_once __DIR__ . '/config/telegram.php';

$config = require __DIR__ . '/config/telegram.php';
$url = $config['api_base'] . $config['bot_token'] . '/sendMessage';
$data = [
    'chat_id' => '0', // Invalid ID just to test connection
    'text' => 'test'
];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($data),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => 0,
]);
$response = curl_exec($ch);

if ($response === false) {
    echo "cURL Error: " . curl_error($ch);
} else {
    echo "Response: " . $response;
}
curl_close($ch);
