<?php
$ch = curl_init("https://accept.paymob.com/api/auth/tokens");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);

if(curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
} else {
    echo "Response OK\n";
    echo $response;
}
curl_close($ch);
