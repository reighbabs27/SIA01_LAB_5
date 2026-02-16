<?php
$id = "ff8081819c5368bb019c663109a019d0";
$url = "https://api.restful-api.dev/objects/" . $id;


// Initialize cURL
$ch = curl_init($url);


// Set options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// Specify the DELETE method
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");


// Execute the request
$response = curl_exec($ch);


// Check for errors
if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    // The API usually returns a confirmation message
    echo $response;
}


// Close the session
curl_close($ch);
?>
