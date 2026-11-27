<?php

declare(strict_types=1);

define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_PORT', (int) (getenv('DB_PORT') ?: 5432));
define('DB_NAME', getenv('DB_NAME') ?: 'wdpai');
define('DB_USERNAME', getenv('DB_USER') ?: 'wdpai');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'wdpai_password');
