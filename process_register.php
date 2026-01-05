<?php
require_once 'includes/functions.php';
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname  = trim($_POST['firstname']);
    $lastname   = trim($_POST['lastname']);
    $position   = trim($_POST['position']);
    $department = trim($_POST['department']);
    $username   = trim($_POST['username']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ตรวจสอบ username ซ้ำ
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0){
        $_SESSION['error'] = "Username นี้มีอยู่แล้ว";
        header("Location: register.php");
        exit;
    }

    // เพิ่มผู้ใช้งาน
    $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, position, department, username, password, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
    $stmt->bind_param("ssssss", $firstname, $lastname, $position, $department, $username, $password);

    if($stmt->execute()){
        $_SESSION['success'] = "ลงทะเบียนสำเร็จ! Username: $username";
        header("Location: login.php");
        exit;
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด กรุณาลองใหม่";
        header("Location: register.php");
        exit;
    }
}

