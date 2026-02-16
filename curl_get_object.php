<?php


$object_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;




$curl = curl_init();




curl_setopt($curl, CURLOPT_URL, "https://api.restful-api.dev/objects/" . $object_id);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_TIMEOUT, 10);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);




$response = curl_exec($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);




if (curl_errno($curl)) {
    echo "cURL Error: " . curl_error($curl);
    curl_close($curl);
    exit;
}


curl_close($curl);




echo "<h1>GET Single Object by ID</h1>";
echo "<p><strong>Request URL:</strong> https://api.restful-api.dev/objects/" . htmlspecialchars($object_id) . "</p>";
echo "<p><strong>HTTP Status Code:</strong> " . htmlspecialchars($http_code) . "</p>";
echo "<hr>";
echo "<h2>Response:</h2>";


if ($http_code === 200) {
    $data = json_decode($response, true);
    echo "<pre>" . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "</pre>";
} else {
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
}
?>
