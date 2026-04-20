<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$settings = \App\Models\SystemSetting::pluck('value', 'key')->toArray();
$apiKey = !empty($settings['gemini_api_key']) ? $settings['gemini_api_key'] : env('GEMINI_API_KEY');
$modelName = !empty($settings['gemini_model']) ? $settings['gemini_model'] : env('GEMINI_MODEL', 'gemini-2.5-flash');

echo "Using API Key: " . substr($apiKey, 0, 10) . "...\n";
echo "Using Model: " . $modelName . "\n";

try {
    $client = \Gemini::factory()->withApiKey($apiKey)->make();
    $chat = $client->generativeModel(model: $modelName)->startChat();
    $response = $chat->sendMessage('Halo DagangAI, apakah sistem operasi normal? Jawab singkat saja.');
    echo "Response: " . $response->text() . "\n";
    echo "\n[BERHASIL] API Key sudah terpasang dan model bekerja.\n";
} catch (\Exception $e) {
    echo "\n[GAGAL] Error API Gemini: " . $e->getMessage() . "\n";
}
