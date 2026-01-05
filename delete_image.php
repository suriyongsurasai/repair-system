<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$image_id = $_GET['id'] ?? 0;
$repair_id = $_GET['repair_id'] ?? 0;

// ดึงไฟล์จาก DB
$sql = "SELECT * FROM repair_images WHERE id=? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $image_id);
$stmt->execute();
$image = $stmt->get_result()->fetch_assoc();

if ($image) {
    // ลบไฟล์จริง
    unlink("uploads/" . $image['file_name']);

    // ลบจาก DB
    $sql = "DELETE FROM repair_images WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $image_id);
    $stmt->execute();
}

header("Location: update_repair.php?id=" . $repair_id);
exit();
