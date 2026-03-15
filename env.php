<?php
define('APP_NAME', 'BuisJajan');
define('APP_URL',  'http://localhost/buisjajan_v2');
define('SECRET_KEY', 'buisjajan_v2_secret_2024');
define('UPLOAD_PATH_PRODUK',  __DIR__ . '/public/uploads/images/');
define('UPLOAD_PATH_BUKTI',   __DIR__ . '/public/uploads/bukti-transfer/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024);
define('ALLOWED_EXT', ['jpg', 'jpeg', 'png', 'webp']);

define('DB_HOST',     'localhost');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_NAME',     'buisjajan_db'); // Ganti dengan nama database kamu
define('DB_CHARSET',  'utf8mb4');
?>