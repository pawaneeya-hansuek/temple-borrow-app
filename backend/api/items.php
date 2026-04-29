<?php
require_once '../config/database.php';
$pdo    = getDB();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $search   = $_GET['search']   ?? null;
    $category = $_GET['category'] ?? null;
    $sql    = "SELECT * FROM items WHERE 1=1";
    $params = [];
    if ($search)   { $sql .= " AND name LIKE ?";     $params[] = "%$search%"; }
    if ($category) { $sql .= " AND category = ?";    $params[] = $category; }
    $sql .= " ORDER BY name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare(
        "INSERT INTO items (name, category, total_quantity, available_quantity, description)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $data['name'],
        $data['category'] ?? '',
        $data['total_quantity'],
        $data['total_quantity'],
        $data['description'] ?? ''
    ]);
    echo json_encode(['id' => $pdo->lastInsertId(), 'message' => 'เพิ่มสิ่งของสำเร็จ']);

} elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare(
        "UPDATE items SET name=?, category=?, total_quantity=?, description=? WHERE id=?"
    );
    $stmt->execute([
        $data['name'], $data['category'],
        $data['total_quantity'], $data['description'], $data['id']
    ]);
    echo json_encode(['message' => 'แก้ไขสำเร็จ']);

} elseif ($method === 'DELETE') {
    $id   = $_GET['id'] ?? null;
    $stmt = $pdo->prepare("DELETE FROM items WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode(['message' => 'ลบสำเร็จ']);
}