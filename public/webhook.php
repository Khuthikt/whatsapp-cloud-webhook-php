<?php
declare(strict_types=1);

require __DIR__ . '/../src/Env.php';
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/WhatsAppClient.php';
require __DIR__ . '/../src/Bot.php';

Env::load(__DIR__ . '/../.env');

// 1. Verification handshake (Meta calls this once when you save the webhook URL)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (($_GET['hub_mode'] ?? '') === 'subscribe' && hash_equals(Env::get('WA_VERIFY_TOKEN'), $_GET['hub_verify_token'] ?? '')) {
        echo $_GET['hub_challenge'] ?? '';
        exit;
    }
    http_response_code(403);
    exit('Verification failed');
}

// 2. Check the request really comes from Meta
$raw       = file_get_contents('php://input') ?: '';
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
$expected  = 'sha256=' . hash_hmac('sha256', $raw, Env::get('WA_APP_SECRET'));
if (!hash_equals($expected, $signature)) {
    http_response_code(401);
    exit('Invalid signature');
}

// 3. Acknowledge fast, then process
http_response_code(200);
$data = json_decode($raw, true) ?? [];

$client = new WhatsAppClient();
$bot    = new Bot();

foreach ($data['entry'] ?? [] as $entry) {
    foreach ($entry['changes'] ?? [] as $change) {
        foreach ($change['value']['messages'] ?? [] as $msg) {
            $from = $msg['from'];
            $type = $msg['type'] ?? 'text';
            $body = $type === 'text' ? ($msg['text']['body'] ?? '') : "[$type]";

            // Skip duplicates (Meta may deliver the same message more than once)
            if (!Database::logMessage($msg['id'], 'in', $from, $body, $type)) {
                continue;
            }

            $answer = $bot->reply($body);
            $outId  = $client->sendText($from, $answer);
            if ($outId !== null) {
                Database::logMessage($outId, 'out', $from, $answer);
            }
        }
    }
}
