<?php
require_once '../config/database.php';
$pdo = getDB();

$pdo->exec("UPDATE borrows SET status='overdue'
            WHERE status='borrowed' AND due_date < CURDATE()");

$stats = [];

$stats['total_items'] = $pdo->query(
    "SELECT COUNT(*) FROM items"
)->fetchColumn();

$stats['available_items'] = $pdo->query(
    "SELECT COUNT(*) FROM items WHERE available_quantity > 0"
)->fetchColumn();

$stats['active_borrows'] = $pdo->query(
    "SELECT COUNT(*) FROM borrows WHERE status = 'borrowed'"
)->fetchColumn();

$stats['overdue_borrows'] = $pdo->query(
    "SELECT COUNT(*) FROM borrows WHERE status = 'overdue'"
)->fetchColumn();

echo json_encode($stats);