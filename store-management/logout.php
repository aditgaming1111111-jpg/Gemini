<?php
/**
 * Logout Handler
 */
require_once __DIR__ . '/config/config.php';
$pdo = require __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/auth.php';

logout_user();
header("Location: " . APP_URL . "/login.php");
exit();
