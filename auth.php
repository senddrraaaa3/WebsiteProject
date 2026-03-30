<?php

session_start();

require_once 'db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'] ?? 'home.php';
        header("Location: login.php");
        exit();
    }
}

function currentUsername() {
    return $_SESSION['username'] ?? '';
}

function currentRole() {
    if (!empty($_SESSION['username']) && $_SESSION['username'] === 'admin') {
        return 'admin';
    }
    return $_SESSION['role'] ?? 'user';
}

function requireAdmin() {
    if (!isLoggedIn() || currentRole() !== 'admin') {
        header("Location: home.php");
        exit();
    }
}
