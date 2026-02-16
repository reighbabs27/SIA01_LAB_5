<?php




$url = "https://api.restful-api.dev/objects/99999999";


$ch = curl_init($url);


curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($ch);


// Get the HTTP status code
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);


if (curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
} else {
    echo "HTTP Status Code: " . $http_code . "\n";
    echo "Response Body: " . $response;
}
