<?php
// Example configuration file
// You can use this file or set these variables in your web server environment.
// For example, in Apache, you can use SetEnv in your VirtualHost configuration.
// In Nginx, you can use fastcgi_param.

// To use this file during local development (if not using server environment variables),
// you could add this block to the very top of index.php:
// if (file_exists(__DIR__ . '/config.php')) {
//     require_once __DIR__ . '/config.php';
// }

putenv("DB_HOST=localhost");
putenv("DB_USER=root");
putenv("DB_PASS=123");
putenv("DB_NAME=wedding_db");
