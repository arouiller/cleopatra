<?php
echo "<h2>Test GET Request</h2>";
$ch = curl_init('https://ghostwhite-caterpillar-454149.hostingersite.com/api/cleopatra/versiones');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);
echo "<pre>HEADERS:\n" . htmlspecialchars($headers) . "</pre>";
echo "<p>X-Handler: " . (preg_match('/X-Handler: (.+)/i', $headers, $m) ? $m[1] : 'NOT FOUND') . "</p>";
curl_close($ch);

echo "<hr><h2>Test POST Request</h2>";
$ch = curl_init('https://ghostwhite-caterpillar-454149.hostingersite.com/api/cleopatra/versiones');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, '');
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);
echo "<pre>HEADERS:\n" . htmlspecialchars($headers) . "</pre>";
echo "<p>X-Handler: " . (preg_match('/X-Handler: (.+)/i', $headers, $m) ? $m[1] : 'NOT FOUND') . "</p>";
curl_close($ch);
?>
