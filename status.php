<?php
session_start();
include("config/db.php");

// ตรวจสอบว่าล็อกอินหรือยัง
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM repairs WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<?php include("includes/header.php"); ?>

<h2 class="mb-4">📋 สถานะการแจ้งซ่อมของคุณ</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ชื่อผู้แจ้ง</th>
            <th>กลุ่มงาน</th>
            <th>อาการเสีย</th>
            <th>รูปภาพ</th>
            <th>สถานะ</th>
            <th>การจัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['department']); ?></td>
            <td><?= htmlspecialchars($row['issue']); ?></td>
            <td>
                <?php
                $sql_img = "SELECT * FROM repair_images WHERE repair_id=?";
                $stmt_img = $conn->prepare($sql_img);
                $stmt_img->bind_param("i", $row['id']);
                $stmt_img->execute();
                $images = $stmt_img->get_result();
                while($img = $images->fetch_assoc()): ?>
                    <img src="uploads/<?= htmlspecialchars($img['file_name']); ?>" width="60" class="m-1">
                <?php endwhile; ?>
            </td>
            <td>
                <?php
                $status_list = ["รอซ่อม", "กำลังซ่อม", "ซ่อมเสร็จ", "ไม่สามารถซ่อมได้"];
                echo $status_list[$row['status']];
                ?>
            </td>
            <td>
                <a href="update_repair.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">แก้ไข</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include("includes/footer.php"); ?>
