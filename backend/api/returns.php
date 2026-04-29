<?php
require_once '../config/database.php';
$pdo  = getDB();
$data = json_decode(file_get_contents('php://input'), true);

$pdo->beginTransaction();
try {
    // ดึงข้อมูลการยืม
    $stmt = $pdo->prepare("SELECT item_id, quantity FROM borrows WHERE id = ?");
    $stmt->execute([$data['borrow_id']]);
    $borrow = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$borrow) throw new Exception('ไม่พบรายการยืมนี้');

    // อัปเดตสถานะเป็นคืนแล้ว
    $pdo->prepare(
        "UPDATE borrows SET status='returned', return_date=CURDATE() WHERE id=?"
    )->execute([$data['borrow_id']]);

    // คืนจำนวนสิ่งของ
    $pdo->prepare(
        "UPDATE items SET available_quantity = available_quantity + ? WHERE id = ?"
    )->execute([$borrow['quantity'], $borrow['item_id']]);

    $pdo->commit();
    echo json_encode(['message' => 'บันทึกการคืนสำเร็จ']);

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}