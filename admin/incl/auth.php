<?php
require_once __DIR__ . '/../../src/dbconn.php';

session_start();

if (empty($_SESSION[ADMIN_SESSION])) {
    header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/admin') . '/admin/login.php');
    exit;
}

$admin_id       = (int)$_SESSION[ADMIN_SESSION]['id'];
$admin_username = $_SESSION[ADMIN_SESSION]['username'];

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function verify_csrf(string $token): bool {
    return hash_equals($_SESSION['csrf'] ?? '', $token);
}
