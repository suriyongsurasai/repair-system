<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Unauthorized");
}

include 'includes/db.php';

if (isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);

    // ห้ามลบตัวเอง
    if ($_SESSION['user_id'] != $user_id) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    }
}

header("Location: manage_users.php");
exit();
