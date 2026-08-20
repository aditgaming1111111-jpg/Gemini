<?php
/**
 * Main Entry Point
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/permissions.php';

if (is_authenticated()) {
    redirect_by_role($_SESSION['role']);
} else {
    header("Location: " . APP_URL . "/login.php");
    exit();
}
