<?php
/**
 * Helper Functions
 */

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function formatDate($date, $format = 'F j, Y') {
    return date($format, strtotime($date));
}

function getRoleDisplay($role) {
    $roles = [
        'admin' => 'Administrator',
        'teacher' => 'Teacher',
        'student' => 'Student'
    ];
    return $roles[$role] ?? $role;
}

function generateUsername($name) {
    $username = strtolower(str_replace(' ', '.', $name));
    $username = preg_replace('/[^a-z0-9.]/', '', $username);
    return $username . rand(100, 999);
}

function generatePassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}
?>