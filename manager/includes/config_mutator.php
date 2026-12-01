<?php
// Runtime overrides for Docker deployment

if (($v = getenv('DB_HOST')) !== false && $v !== '') {
    $database_server = $v;
}
if (($v = getenv('DB_NAME')) !== false && $v !== '') {
    $dbase = '`' . trim($v, '`') . '`';
}
if (($v = getenv('DB_USER')) !== false && $v !== '') {
    $database_user = $v;
}
if (($v = getenv('DB_PASSWORD')) !== false && $v !== '') {
    $database_password = $v;
}

if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = 443;
}

if (!defined('MODX_SITE_HOSTNAMES')) {
    $hostnames = getenv('MODX_SITE_HOSTNAMES');
    define('MODX_SITE_HOSTNAMES', $hostnames !== false ? $hostnames : '');
}
