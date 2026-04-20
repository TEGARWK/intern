<?php
$apiKey = getenv('GEMINI_API_KEY') ?: 'AIzaSyBACtB2o9WeLDsyr3ygUPMjZB5yy3080RM';
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $apiKey;

$options = [
    "http" => [
        "method" => "GET",
        "header" => "Content-type: application/json\r\n"
    ]
];
$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);
if ($response === false) {
    echo "Failed to fetch models: " . print_r(error_get_last(), true);
} else {
    $data = json_decode($response, true);
    if (isset($data['models'])) {
        foreach ($data['models'] as $m) {
            echo $m['name'] . "\n";
        }
    } else {
        echo "No models found: " . print_r($data, true);
    }
}
