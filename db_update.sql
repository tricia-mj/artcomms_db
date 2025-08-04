-- Backup your current users table before making changes
CREATE TABLE users_backup AS SELECT * FROM users;

-- Rename columns to standard names
ALTER TABLE users
  CHANGE COLUMN User_ID user_id INT AUTO_INCREMENT PRIMARY KEY,
  CHANGE COLUMN User_Name username VARCHAR(50) NOT NULL UNIQUE,
  CHANGE COLUMN Email email VARCHAR(100),
  CHANGE COLUMN Password password VARCHAR(255) NOT NULL,
  CHANGE COLUMN Role role ENUM('admin', 'client') NOT NULL DEFAULT 'client';

-- Adjust data types and constraints if needed (already done above)
