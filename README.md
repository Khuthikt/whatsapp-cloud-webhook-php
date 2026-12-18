# WhatsApp Cloud API Webhook (PHP)

A lightweight, framework-free PHP webhook for the **Meta WhatsApp Cloud API**. It verifies the webhook, validates Meta's request signature, replies with a keyword menu bot and logs every conversation to MySQL.

Built from patterns I use in production WhatsApp automation for South African businesses.

## Features
- ✅ Webhook verification handshake (`hub.challenge`)
- 🔒 `X-Hub-Signature-256` HMAC validation — rejects requests not sent by Meta
- 🔁 Duplicate protection — Meta retries are ignored using a unique message-id index
- 🤖 Keyword menu bot (easy to swap for your own flows)
- 🗄️ Inbound and outbound messages logged to MySQL
- 📦 No framework, no Composer — runs on any shared host with PHP 8.1+ and cURL

## How it works
```
WhatsApp user ──► Meta Cloud API ──► public/webhook.php
                                        ├─ verify signature
                                        ├─ log inbound (MySQL)
                                        ├─ Bot::reply()
                                        └─ WhatsAppClient::sendText() ──► Meta ──► user
```

## Setup
1. Create a Meta app with the WhatsApp product and note the **Phone number ID**, **App secret** and an **access token**.
2. Copy `.env.example` to `.env` and fill it in.
3. Create the table: `mysql -u root -p whatsapp_bot < sql/schema.sql`
4. Upload to a host with HTTPS and point the domain's web root at `public/`.
5. In Meta → WhatsApp → Configuration, set the callback URL to `https://your-domain/webhook.php`, use your `WA_VERIFY_TOKEN`, and subscribe to **messages**.
6. Send "hi" to your WhatsApp number.

Local testing: run `php -S localhost:8000 -t public` and expose it with a tunnel such as ngrok.

## Project structure
```
public/webhook.php     entry point Meta calls
src/Bot.php            reply logic
src/WhatsAppClient.php Graph API sender
src/Database.php       PDO + message log
src/Env.php            .env loader
sql/schema.sql         MySQL table
```

## Tech
PHP 8.1 · MySQL · cURL · Meta WhatsApp Cloud API

## Author
**Khuthadzo Netshiswinzhe** — Lead Software Engineer · [GitHub](https://github.com/Khuthikt)
