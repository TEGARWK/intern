<?php
require 'vendor/autoload.php';

$apiKey = getenv('GEMINI_API_KEY') ?: 'AIzaSyBACtB2o9WeLDsyr3ygUPMjZB5yy3080RM';
$client = \Gemini::client($apiKey);
try {
    $models = $client->models()->list();
    foreach ($models->models as $model) {
        echo $model->name . "\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
