<?php include 'includes/header.php'; ?>
<?php
// อนุญาตเฉพาะแอดมิน
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include 'includes/db.php';

// ดึงข้อมูลผู้ใช้ทั้งหมด
$sql = "SELECT id, username, firstname, lastname, department, role, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="container mt-4">
    <h3 class="mb-3">จัดการผู้ใช้งาน</h3>
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>ID</th>
                <th>ชื่อผู้ใช้</th>
                <th>ชื่อ-นามสกุล</th>
                <th>กลุ่มงาน/หน่วยงาน</th>
                <th>สิทธิ์</th>
                <th>วันที่สมัคร</th>
                <th>การจัดการ</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']); ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></td>
                    <td><?= htmlspecialchars($row['department']); ?></td>
                    <td class="text-center">
                        <form action="update_user_role.php" method="POST" class="d-inline">
                            <input type="hidden" name="user_id" value="<?= $row['id']; ?>">
                            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="user" <?= $row['role'] === 'user' ? 'selected' : ''; ?>>ผู้ใช้</option>
                                <option value="admin" <?= $row['role'] === 'admin' ? 'selected' : ''; ?>>แอดมิน</option>
                            </select>
                        </form>
                    </td>
                    <td><?= $row['created_at']; ?></td>
                    <td class="text-center">
    
    <!-- ปุ่มรีเซ็ตรหัสผ่าน -->
    <form action="reset_password.php" method="POST" 
          onsubmit="return confirm('ยืนยันการรีเซ็ตรหัสผ่านเป็น 123456 ?');" 
          class="d-inline">
        <input type="hidden" name="user_id" value="<?= $row['id']; ?>">
        <button type="submit" class="btn btn-warning btn-sm">รีเซ็ตรหัส</button>
    </form>

    <!-- ปุ่มลบผู้ใช้ -->
    <?php if($_SESSION['user_id'] != $row['id']): ?>
        <form action="delete_user.php" method="POST"
              onsubmit="return confirm('ต้องการลบผู้ใช้นี้ใช่หรือไม่?');"
              class="d-inline">
            <input type="hidden" name="user_id" value="<?= $row['id']; ?>">
            <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
        </form>
    <?php else: ?>
        <span class="text-muted">-</span>
    <?php endif; ?>

</td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" class="text-center">ไม่มีข้อมูลผู้ใช้</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
