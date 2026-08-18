<?php
// Minimal user helper functions

function find_user_by_username_or_email($pdo, $u) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u OR email = :u LIMIT 1');
    $stmt->execute([':u'=>$u]);
    return $stmt->fetch();
}
