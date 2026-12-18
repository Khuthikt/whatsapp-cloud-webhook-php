<?php
declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', Env::get('DB_HOST'), Env::get('DB_NAME'));
            self::$pdo = new PDO($dsn, Env::get('DB_USER'), Env::get('DB_PASS'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        }
        return self::$pdo;
    }

    /** Returns false if this WhatsApp message id was already stored (Meta retries webhooks). */
    public static function logMessage(string $waId, string $direction, string $phone, ?string $body, string $type = 'text'): bool
    {
        $stmt = self::pdo()->prepare(
            'INSERT IGNORE INTO messages (wa_message_id, direction, phone, body, type) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$waId, $direction, $phone, $body, $type]);
        return $stmt->rowCount() === 1;
    }
}
