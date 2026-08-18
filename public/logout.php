<?php
require_once __DIR__ . '/../config/bootstrap.php';
if (!empty($_SESSION['user_id'])) {
    $a = $pdo->prepare('INSERT INTO audit_logs (user_id, action, object_type, object_id, ip_address) VALUES (:u,:a,NULL,NULL,:ip)');
    $a->execute([':u'=>$_SESSION['user_id'], ':a'=>'logout', ':ip'=>$_SERVER['REMOTE_ADDR'] ?? '']);
}
session_unset();
session_destroy();
header('Location: login.php');
exit;
