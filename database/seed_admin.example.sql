-- ============================================================================
-- Initial admin account — example only
--
-- 1. Generate a hash LOCALLY (never in production, never commit the result):
--      php -r "echo password_hash('THE_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
--
-- 2. Replace the placeholders below:
--      ADMIN_NAME      display name, e.g. 'Administrador'
--      ADMIN_USERNAME  login username, e.g. 'admin'
--      GENERATED_HASH  full output of the command above ($2y$10$...)
--
-- 3. Run this file in phpMyAdmin or the local MySQL client.
-- ============================================================================

INSERT INTO users (name, username, password_hash, role, active)
VALUES (
    'ADMIN_NAME',º
    'ADMIN_USERNAME',
    'GENERATED_HASH',
    'admin',
    1
);
