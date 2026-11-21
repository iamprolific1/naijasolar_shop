<?php
declare(strict_types=1);

return [
    'name' => 'NaijaSolarShop',
    'environment' => getenv('APP_ENV') ?: 'local',
    'debug' => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOL),
    'url' => rtrim(getenv('APP_URL') ?: '', '/'),
    'session_secure' => filter_var(getenv('SESSION_SECURE') ?: 'false', FILTER_VALIDATE_BOOL),
];


// (Oe9#t4}A9l,^]*k

// User: naijasol_naija_user

// Database: naijasol_naijasolarshop