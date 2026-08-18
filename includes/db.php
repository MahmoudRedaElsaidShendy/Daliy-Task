<?php
// Simple PDO wrapper helper
function db_prepare($sql) {
    return $GLOBALS['pdo']->prepare($sql);
}
function db_query($sql, $params = []) {
    $stmt = $GLOBALS['pdo']->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
