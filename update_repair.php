<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$repair_id = $_GET['id'] ?? 0;

// ดึงข้อมูลรายการซ่อม
$sql = "SELECT * FROM repairs WHERE id=? AND user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $repair_id, $_SESSION['user_id']);
$stmt->execute();
$repair = $stmt->get_result()->fetch_assoc();

if (!$repair) {
    echo "ไม่พบข้อมูล";
    exit();
}

// อัปเดตข้อมูล
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $issue = $_POST['issue'];

    // อัปเดตอาการเสีย
    $sql = "UPDATE repairs SET issue=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $issue, $repair_id);
    $stmt->execute();

    // ถ้ามีไฟล์ใหม่
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['images']['error'][$key] == 0) {
                $file_name = time() . "_" . basename($_FILES['images']['name'][$key]);
                move_uploaded_file($tmp_name, "uploads/" . $file_name);

                $sql_img = "INSERT INTO repair_images (repair_id, file_name) VALUES (?, ?)";
                $stmt_img = $conn->prepare($sql_img);
                $stmt_img->bind_param("is", $repair_id, $file_name);
                $stmt_img->execute();
            }
        }
    }

    header("Location: status.php");
    exit();
}
?>

<?php include("includes/header.php"); ?>

<h2>✏️ แก้ไขการแจ้งซ่อม</h2>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>อาการเสีย</label>
        <textarea name="issue" class="form-control"><?= htmlspecialchars($repair['issue']); ?></textarea>
    </div>

    <div class="mb-3">
        <label>รูปภาพที่แนบแล้ว</label><br>
        <?php
        $sql_img = "SELECT * FROM repair_images WHERE repair_id=?";
        $stmt_img = $conn->prepare($sql_img);
        $stmt_img->bind_param("i", $repair_id);
        $stmt_img->execute();
        $images = $stmt_img->get_result();
        while($img = $images->fetch_assoc()): ?>
            <div style="display:inline-block; text-align:center;">
                <img src="uploads/<?= $img['file_name']; ?>" width="80"><br>
                <a href="delete_image.php?id=<?= $img['id']; ?>&repair_id=<?= $repair_id; ?>" class="btn btn-sm btn-danger mt-1">ลบ</a>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="mb-3">
        <label>อัปโหลดรูปภาพใหม่ (สูงสุด 5)</label>
        <input type="file" name="images[]" class="form-control" multiple accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">บันทึกการแก้ไข</button>
    <a href="status.php" class="btn btn-secondary">ยกเลิก</a>
</form>

<?php include("includes/footer.php"); ?>
