<?php
require_once '../config/database.php';
$pdo    = getDB();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // อัปเดตสถานะเกินกำหนดอัตโนมัติ
    $pdo->exec("UPDATE borrows SET status='overdue'
                WHERE status='borrowed' AND due_date < CURDATE()");

    $status = $_GET['status'] ?? null;
    $sql    = "SELECT b.*, i.name AS item_name
               FROM borrows b
               JOIN items i ON b.item_id = i.id
               WHERE 1=1";
    $params = [];
    if ($status) { $sql .= " AND b.status = ?"; $params[] = $status; }
    $sql .= " ORDER BY b.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $pdo->beginTransaction();
    try {
        // ตรวจสอบจำนวนคงเหลือ
        $stmt = $pdo->prepare(
            "SELECT available_quantity FROM items WHERE id = ? FOR UPDATE"
        );
        $stmt->execute([$data['item_id']]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) throw new Exception('ไม่พบสิ่งของนี้');
        if ($item['available_quantity'] < $data['quantity']) {
            throw new Exception('จำนวนสิ่งของไม่เพียงพอ');
        }

        // บันทึกการยืม
        $stmt = $pdo->prepare(
            "INSERT INTO borrows
             (item_id, borrower_name, borrower_phone, quantity, borrow_date, due_date, purpose)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['item_id'],    $data['borrower_name'],
            $data['borrower_phone'] ?? '', $data['quantity'],
            $data['borrow_date'], $data['due_date'],
            $data['purpose'] ?? ''
        ]);
        $newId = $pdo->lastInsertId();

        // ลดจำนวนคงเหลือ
        $pdo->prepare(
            "UPDATE items SET available_quantity = available_quantity - ? WHERE id = ?"
        )->execute([$data['quantity'], $data['item_id']]);

        $pdo->commit();
        echo json_encode(['message' => 'บันทึกการยืมสำเร็จ', 'borrow_id' => $newId]);

    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
    }
}