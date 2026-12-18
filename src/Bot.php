<?php
declare(strict_types=1);

/** Simple keyword menu. Replace with your own flows. */
final class Bot
{
    public function reply(string $text): string
    {
        $t = strtolower(trim($text));

        return match (true) {
            in_array($t, ['hi', 'hello', 'menu', 'start'], true) =>
                "Welcome! 👋 Reply with a number:\n1. Opening hours\n2. Our services\n3. Speak to a person",
            $t === '1' => 'We are open Monday to Friday, 08:00–17:00.',
            $t === '2' => 'We offer web development, CRM systems and WhatsApp automation.',
            $t === '3' => 'Thanks! A team member will reply to you shortly.',
            default    => "Sorry, I didn't understand that. Reply *menu* to see the options.",
        };
    }
}
