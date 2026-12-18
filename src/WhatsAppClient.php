<?php
declare(strict_types=1);

final class WhatsAppClient
{
    public function sendText(string $to, string $text): ?string
    {
        $url = sprintf('https://graph.facebook.com/%s/%s/messages', Env::get('WA_GRAPH_VERSION', 'v21.0'), Env::get('WA_PHONE_NUMBER_ID'));
        $payload = [
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'text',
            'text'              => ['body' => $text],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . Env::get('WA_ACCESS_TOKEN'),
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 15,
        ]);
        $response = curl_exec($ch);
        $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status !== 200 || !is_string($response)) {
            error_log("WhatsApp send failed ($status): $response");
            return null;
        }
        return json_decode($response, true)['messages'][0]['id'] ?? null;
    }
}
