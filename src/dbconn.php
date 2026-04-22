<?php
require_once __DIR__ . '/config.php';

$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_error) {
    http_response_code(500);
    die('Database connection failed.');
}
$db->set_charset('utf8mb4');

function setting(mysqli $db, string $key, string $fallback = ''): string {
    $s = $db->prepare("SELECT `value` FROM site_settings WHERE `key` = ? LIMIT 1");
    $s->bind_param('s', $key);
    $s->execute();
    $s->bind_result($val);
    $s->fetch();
    $s->close();
    return $val ?? $fallback;
}
