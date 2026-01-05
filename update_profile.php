<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

$user_id = $_SESSION['user_id'];
$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$department = trim($_POST['department']);
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

// ตรวจสอบรหัสผ่านใหม่
if (!empty($new_password)) {
    if ($new_password !== $confirm_password) {
        echo "<script>alert('รหัสผ่านใหม่ไม่ตรงกัน'); history.back();</script>";
        exit();
    }
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, department=?, password=? WHERE id=?");
    $stmt->bind_param("ssssi", $firstname, $lastname, $department, $hashed, $user_id);
} else {
    $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, department=? WHERE id=?");
    $stmt->bind_param("sssi", $firstname, $lastname, $department, $user_id);
}

if ($stmt->execute()) {
    // อัปเดตข้อมูล session
    $_SESSION['fullname'] = $firstname . " " . $lastname;
    $_SESSION['department'] = $department;

    echo "<script>alert('อัปเดตข้อมูลเรียบร้อยแล้ว'); window.location='profile.php';</script>";
} else {
    echo "<script>alert('เกิดข้อผิดพลาดในการอัปเดตข้อมูล'); history.back();</script>";
}

$stmt->close();
$conn->close();
