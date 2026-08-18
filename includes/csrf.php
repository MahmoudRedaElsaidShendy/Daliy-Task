<?php
function csrf_token() {
    return $_SESSION['csrf_token'] ?? '';
}
function verify_csrf_token($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', (string)$token);
}
