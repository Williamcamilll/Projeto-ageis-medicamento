<?php

define('APP_NAME', 'saude+ farmacia');
define('APP_MARK', 'S+');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'saude_plus');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('ASSETS_URL', 'assets');
define('DEFAULT_ADMIN_PASSWORD', getenv('SAUDE_ADMIN_PASSWORD') ?: 'Admin@Saude2026!');
define('DEFAULT_FARMACIA_PASSWORD', getenv('SAUDE_FARMACIA_PASSWORD') ?: 'Farmacia@Saude2026!');
