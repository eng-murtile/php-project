<?php
/**
 * Common Header File for Online Exam System
 * Starts session and loads all required classes
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define root path
define('ROOT_PATH', dirname(__DIR__));

// Include configuration
require_once ROOT_PATH . '/config/database.php';

// Include required classes
require_once ROOT_PATH . '/includes/Database.php';
require_once ROOT_PATH . '/includes/Session.php';
require_once ROOT_PATH . '/includes/Auth.php';
require_once ROOT_PATH . '/includes/Functions.php';

// Initialize Auth
$auth = new Auth();
?>