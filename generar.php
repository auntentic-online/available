<?php

$url = $_GET['url'] ?? '';
if ($url === '') {
    echo 'Falta ?url=';
    exit;
}

$k   = random_bytes(32);
$iv  = random_bytes(12);
$tag = '';
$ct  = openssl_encrypt($url, 'aes-256-gcm', $k, OPENSSL_RAW_DATA, $iv, $tag);

$raw = $iv . $tag . random_bytes(16) . $ct;
$d   = base64_encode($raw);

echo "<pre>";
echo "d = " . htmlspecialchars($d) . "\n";
echo "k = " . base64_encode($k) . "\n";
echo "</pre>";