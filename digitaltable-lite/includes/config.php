<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'digitaltable_lite');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/digitaltable-lite');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('QR_DIR', __DIR__ . '/../assets/qr/');

define('SESSION_NAME', 'dtl_admin');

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
