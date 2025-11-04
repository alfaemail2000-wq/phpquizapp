<?php
// src/app/session.php

//if (session_status() === PHP_SESSION_NONE) {
//    session_start();
//}


session_start();
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/config.php'; // Für BASE_URL

function is_logged_in() {
    echo "<pre>";
    var_dump($_SESSION);
    echo "</pre>";
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return  $_SESSION['role'] === 'admin';
}

/**
 * Redirect kompatibel mit PHP 7+ (ohne str_starts_with)
 * Nutzt BASE_URL aus config.php
 */
function redirect($path) {
    // Wenn Pfad absolut beginnt (zB "/login.php")
    if (substr($path, 0, 1) === '/') {
        $url = BASE_URL . $path;
    } else {
        // Relativer Pfad → sicher zusammenbauen
        $url = BASE_URL . '/' . ltrim($path, '/');
    }

    header("Location: $url");
    exit;
}

function require_login() {
    if (!is_logged_in()) {
        flash_set('info', 'Bitte zuerst einloggen.');
        redirect('/login.php');
    }
}

function require_admin() {
    if (!is_admin()) {
        flash_set('error', 'Nur Admins dürfen diese Seite sehen.');
        redirect('/login.php');
    }
}
