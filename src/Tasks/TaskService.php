<?php
// Task business logic helpers

function generate_task_number(PDO $pdo) {
    $year = date('Y');
    $name = 'task_seq_' . $year;
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT last_value FROM counters WHERE name = :n FOR UPDATE');
    $stmt->execute([':n'=>$name]);
    $row = $stmt->fetch();
    if (!$row) {
        $stmt2 = $pdo->prepare('INSERT INTO counters (name, last_value) VALUES (:n, 1)');
        $stmt2->execute([':n'=>$name]);
        $seq = 1;
    } else {
        $seq = $row['last_value'] + 1;
        $stmt2 = $pdo->prepare('UPDATE counters SET last_value = :v WHERE name = :n');
        $stmt2->execute([':v'=>$seq, ':n'=>$name]);
    }
    $pdo->commit();
    return sprintf('TASK-%s-%06d', $year, $seq);
}

function calculate_duration_minutes($task_date, $start_time, $end_time, $cross_day = false) {
    if (empty($start_time) || empty($end_time)) return null;
    $start = strtotime($task_date . ' ' . $start_time);
    $end = strtotime($task_date . ' ' . $end_time);
    if ($end < $start && $cross_day) $end += 24*3600;
    if ($end < $start) return null;
    return (int)(($end - $start) / 60);
}
