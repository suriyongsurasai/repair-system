<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $status = $_POST['status'] ?? '';
    $details = $_POST['repair_details'] ?? '';

    if ($id) {
        // อัปเดตสถานะและรายละเอียดการซ่อม
        $stmt = $conn->prepare("UPDATE repairs SET status=?, repair_details=? WHERE id=?");
        $stmt->bind_param("ssi", $status, $details, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Missing ID']);
    }
}
?>
