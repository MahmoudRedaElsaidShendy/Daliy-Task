<?php
function create_password_reset_token($user_id, $pdo, $ttl = 3600) {
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', time() + $ttl);
    $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (:u,:t,:e)');
    $stmt->execute([':u'=>$user_id, ':t'=>$token, ':e'=>$expires]);
    return $token;
}

function find_password_reset($token, $pdo) {
    $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE token = :t LIMIT 1');
    $stmt->execute([':t'=>$token]);
    $row = $stmt->fetch();
    if (!$row) return null;
    if ($row['used']) return null;
    if (strtotime($row['expires_at']) < time()) return null;
    return $row;
}

function mark_password_reset_used($id, $pdo) {
    $stmt = $pdo->prepare('UPDATE password_resets SET used = 1 WHERE id = :id');
    $stmt->execute([':id'=>$id]);
}
