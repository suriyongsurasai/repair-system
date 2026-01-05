<?php
require_once 'includes/functions.php';
require_once 'db.php';
session_start();

$error = "";

// ตรวจสอบ POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // ตรวจสอบการ prepare statement
    $stmt = $conn->prepare('SELECT id, password, firstname, lastname, department, role FROM users WHERE username = ?');
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($uid, $hash, $firstname, $lastname, $department, $role);
        $stmt->fetch();
        $fullname = $firstname . ' ' . $lastname;

        if ($hash && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$uid;
            $_SESSION['fullname'] = $fullname;
            $_SESSION['department'] = $department;
            $_SESSION['role'] = $role;
            header('Location: repair_form.php');
            exit;
        } else {
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $error = "ไม่พบผู้ใช้งานนี้";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="text-center mt-5">
    <h1 class="mb-3">ยินดีต้อนรับสู่ระบบแจ้งซ่อมออนไลน์</h1>
    <p class="lead">สำนักงานสาธารณสุขจังหวัดบึงกาฬ โดยกลุ่มงานสุขภาพดิจิทัล</p>
    <img src="uploads/bg.png">
</div>

<?php include 'includes/footer.php'; ?>
