<?php include 'includes/header.php'; ?>
<?php
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM repairs WHERE user_id='$user_id' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-10">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">ตรวจสอบสถานะการซ่อม</h5>
            </div>
            <div class="card-body">
                <?php if ($result->num_rows > 0): ?>
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>วันที่แจ้งซ่อม</th>
                                <th>อาการเสีย</th>
                                <th>รูปภาพ</th>
                                <th>สถานะ</th>
                                <th>รายละเอียดการซ่อม</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                
                                <tr>
                                    <td><?= $row['created_at']; ?></td>
                                    <td><?= nl2br(htmlspecialchars($row['issue'])); ?></td>
                                    <td>
                                        <?php
                                        if (!empty($row['images'])) {
                                            $images = json_decode($row['images'], true);
                                            if (is_array($images)) {
                                                foreach ($images as $img) {
                                                    echo "<a href='{$img}' target='_blank'>
                                                            <img src='{$img}' width='80' class='me-1 mb-1 rounded border'>
                                                          </a>";
                                                }
                                            }
                                        } else {
                                            echo "-";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            $status = $row['status'];
                                            $badgeClass = match($status) {
                                                'รอซ่อม' => 'bg-warning',
                                                'กำลังซ่อม' => 'bg-info text-dark',
                                                'ซ่อมเสร็จแล้ว' => 'bg-success',
                                                'ไม่สามารถซ่อมได้' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        ?>
                                        <span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($status); ?></span>
                                    </td>
                                    <td><?= !empty($row['repair_details']) ? nl2br(htmlspecialchars($row['repair_details'])) : '-'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center">ยังไม่มีการแจ้งซ่อม</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
