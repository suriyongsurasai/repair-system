<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Unauthorized");
}

include 'includes/db.php';

if (isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);

    // ป้องกันไม่ให้แอดมินรีเซ็ตรหัสตัวเองแบบไม่ตั้งใจ
    if ($user_id == $_SESSION['user_id']) {
        echo "<script>alert('ไม่สามารถรีเซ็ตรหัสผ่านของตัวเองได้'); history.back();</script>";
        exit();
    }

    // รหัสผ่านใหม่ 123456
    $newPasswordHash = password_hash("123456", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $newPasswordHash, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('รีเซ็ตรหัสผ่านสำเร็จ! รหัสใหม่คือ 123456'); window.location='manage_users.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: {$stmt->error}'); history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
