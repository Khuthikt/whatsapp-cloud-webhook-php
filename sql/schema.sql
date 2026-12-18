CREATE TABLE IF NOT EXISTS messages (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  wa_message_id VARCHAR(128) NOT NULL UNIQUE,
  direction     ENUM('in','out') NOT NULL,
  phone         VARCHAR(32) NOT NULL,
  body          TEXT,
  type          VARCHAR(32) NOT NULL DEFAULT 'text',
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (phone)
);
