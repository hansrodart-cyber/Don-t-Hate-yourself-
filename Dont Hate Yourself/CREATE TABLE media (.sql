CREATE TABLE media (
  id INT AUTO_INCREMENT PRIMARY KEY,
  chat_id INT NOT NULL,
  sender_id INT NULL,
  guest_id VARCHAR(64) NULL,
  file_path VARCHAR(255) NOT NULL,
  media_type VARCHAR(20) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NOT NULL
);
