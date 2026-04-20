<?php
try {
    echo "Testing gemini-2.0-flash...\n";
    $chat = app('gemini')->generativeModel('gemini-2.0-flash')->startChat();
    $response = $chat->sendMessage('Hello');
    echo "Response: " . $response->text() . "\n";
} catch (\Exception $e) {
    echo "Error 2.0: " . $e->getMessage() . "\n";
}

try {
    echo "Testing gemini-1.5-flash...\n";
    $chat = app('gemini')->generativeModel('gemini-1.5-flash')->startChat();
    $response = $chat->sendMessage('Hello');
    echo "Response: " . $response->text() . "\n";
} catch (\Exception $e) {
    echo "Error 1.5: " . $e->getMessage() . "\n";
}
