<?php

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function flash_set($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
    return $_SESSION['flash'];
}

function flash_get($key) {
    if (!isset($_SESSION['flash'][$key])) return null;
    $m = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $m;
}
