-- MySQL initialization script for TCG Game
-- This runs when the database container is first created

-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `tcg` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Grant privileges to the application user
GRANT ALL PRIVILEGES ON `tcg`.* TO 'tcg_user'@'%';
FLUSH PRIVILEGES;

-- Optional: Create a test database for PHPUnit
CREATE DATABASE IF NOT EXISTS `tcg_test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON `tcg_test`.* TO 'tcg_user'@'%';
FLUSH PRIVILEGES;

