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

<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header text-center bg-primary text-white">
                <h4>เข้าสู่ระบบ</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= h($error) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </form>

                <div class="text-center my-3">
                    <span>หรือ</span>
                </div>


                <div class="text-center">
                    <a href="register.php">สมัครใช้งาน</a> |
                    <a href="#" onclick="alert('โปรดติดต่อผู้ดูแลระบบเพื่อรีเซ็ตรหัสผ่าน');return false;">ลืมรหัสผ่าน?</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
